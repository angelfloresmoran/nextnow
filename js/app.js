// js/app.js - Lógica del tablero
// Uso mixto de Vanilla JS (drag & drop, fetch) y jQuery (UI rápida).

const API = {
  list: 'backend/api.php?action=list',
  create: 'backend/api.php?action=create',
  update: (id) => `backend/api.php?action=update&id=${id}`,
  delete: (id) => `backend/api.php?action=delete&id=${id}`,
  news: 'backend/news.php'
};

// ===== Render de tareas =====
function el(tag, attrs={}, ...children) {
  const node = document.createElement(tag);
  Object.entries(attrs).forEach(([k,v]) => {
    if (k === 'class') node.className = v;
    else if (k.startsWith('data-')) node.setAttribute(k, v);
    else if (k === 'draggable') node.draggable = !!v;
    else node.setAttribute(k, v);
  });
  children.forEach(c => {
    if (typeof c === 'string') node.appendChild(document.createTextNode(c));
    else if (c) node.appendChild(c);
  });
  return node;
}

function taskCard(t) {
  const card = el('div', {class: 'task', draggable: true, 'data-id': t.id});
  card.addEventListener('dragstart', onDragStart);

  const title = el('div', {class: 'task-title'}, `${t.project} — ${t.description}`);
  const meta = el('div', {class: 'task-meta'},
    `Prioridad: ${t.priority} · Tipo: ${t.task_type}`
  );
  const people = el('div', {class: 'task-people'},
    `Asignado a: ${t.assigned_to || '-'} · Asignado por: ${t.assigned_by || '-'}`
  );
  const dates = el('div', {class: 'task-dates'},
    `Inicio: ${t.start_date || '-'} · Fin: ${t.end_date || '-'}`
  );

  const actions = el('div', {class: 'task-actions'});
  const btnEdit = el('button', {class: 'btn tiny'}, 'Editar');
  const btnDel = el('button', {class: 'btn tiny ghost'}, 'Eliminar');
  btnEdit.onclick = () => openModal(t);
  btnDel.onclick = async () => {
    if (confirm('¿Eliminar tarea?')) {
      await fetch(API.delete(t.id), {method: 'POST'});
      loadTasks();
    }
  };
  actions.append(btnEdit, btnDel);

  const comments = el('div', {class: 'task-comments'}, t.comments || '');

  card.append(title, meta, people, dates, comments, actions);
  return card;
}

async function loadTasks() {
  const res = await fetch(API.list);
  const data = await res.json();
  const cols = {
    'No iniciado': document.querySelector('#col-noiniciado'),
    'En progreso': document.querySelector('#col-enprogreso'),
    'Terminado': document.querySelector('#col-terminado'),
    'Pausado': document.querySelector('#col-pausado'),
    'Saltado': document.querySelector('#col-saltado')
  };
  Object.values(cols).forEach(c => c.innerHTML = '');
  data.forEach(t => {
    const col = cols[t.status] || cols['No iniciado'];
    col.appendChild(taskCard(t));
  });
}

// ===== Drag & Drop nativo =====
let draggedId = null;
function onDragStart(ev) {
  draggedId = ev.target.getAttribute('data-id');
  ev.dataTransfer.setData('text/plain', draggedId);
}

document.querySelectorAll('.task-list').forEach(list => {
  list.addEventListener('dragover', e => e.preventDefault());
  list.addEventListener('drop', async e => {
    e.preventDefault();
    const id = draggedId || e.dataTransfer.getData('text/plain');
    const status = list.closest('.column').getAttribute('data-status');
    const card = document.querySelector(`.task[data-id="${id}"]`);

    if (!card) return;

    // AÑADE ESTA LÍNEA PARA MOVER LA TARJETA AL DOM
    list.appendChild(card); 

    // Actualizar backend con el nuevo status
    await updateTaskFromCard(id, { status });
    // NO ES NECESARIO RECARGAR TODAS LAS TAREAS
    // await loadTasks();
  });
});

async function updateTaskFromCard(id, patch) {
  // Tomamos valores mínimos; para simplicidad, permitimos parches parciales:
  const body = JSON.stringify({
    project: cardField(id, 'project'),
    description: cardField(id, 'description'),
    status: patch.status || cardField(id, 'status'),
    priority: cardField(id, 'priority'),
    task_type: cardField(id, 'task_type'),
    comments: cardField(id, 'comments'),
    assigned_to: cardField(id, 'assigned_to'),
    assigned_by: cardField(id, 'assigned_by'),
    start_date: cardField(id, 'start_date'),
    end_date: cardField(id, 'end_date'),
  });
  await fetch(API.update(id), { method: 'POST', headers: {'Content-Type': 'application/json'}, body });
}

function cardField(id, field) {
  // Como no tenemos todos los campos en el DOM, el backend acepta parches completos;
  // aquí devolvemos vacío y dejamos que el modal gestione ediciones completas.
  return '';
}

// ===== Modal Nueva/Editar Tarea (jQuery para rapidez) =====
function openModal(task = null) {
  $('#task-form')[0].reset();
  $('#task-id').val(task ? task.id : '');
  $('#task-project').val(task ? task.project : '');
  $('#task-desc').val(task ? task.description : '');
  $('#task-status').val(task ? task.status : 'No iniciado');
  $('#task-priority').val(task ? task.priority : 'Media');
  $('#task-type').val(task ? task.task_type : 'Desarrollo');
  $('#task-comments').val(task ? task.comments : '');
  $('#task-assigned-to').val(task ? task.assigned_to : '');
  $('#task-assigned-by').val(task ? task.assigned_by : (window.USER_EMAIL || ''));
  $('#task-start').val(task ? task.start_date : '');
  $('#task-end').val(task ? task.end_date : '');
  $('#modal-title').text(task ? 'Editar tarea' : 'Nueva tarea');
  $('#task-modal').removeClass('hidden');
}

$('#cancel-modal').on('click', () => $('#task-modal').addClass('hidden'));
$('.add-task').on('click', function() { openModal({ status: $(this).data('status') }); });

$('#task-form').on('submit', async function(e) {
  e.preventDefault();
  const payload = {
    project: $('#task-project').val(),
    description: $('#task-desc').val(),
    status: $('#task-status').val(),
    priority: $('#task-priority').val(),
    task_type: $('#task-type').val(),
    comments: $('#task-comments').val(),
    assigned_to: $('#task-assigned-to').val(),
    assigned_by: $('#task-assigned-by').val(),
    start_date: $('#task-start').val(),
    end_date: $('#task-end').val()
  };
  const id = $('#task-id').val();
  const url = id ? API.update(id) : API.create;
  await fetch(url, { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(payload) });
  $('#task-modal').addClass('hidden');
  await loadTasks();
});

// ===== Noticias (server-side fetch a RSS, sin API key) =====
async function loadNews() {
  try {
    const res = await fetch(API.news);
    const items = await res.json();
    const container = document.getElementById('news-container');
    container.innerHTML = '';
    items.forEach(n => {
      const a = document.createElement('a');
      a.href = n.link;
      a.target = '_blank';
      a.rel = 'noopener noreferrer';
      a.textContent = '• ' + n.title;
      container.appendChild(a);
    });
  } catch (e) {
    document.getElementById('news-container').textContent = 'No se pudieron cargar noticias.';
  }
}

// Init
document.addEventListener('DOMContentLoaded', () => {
  loadTasks();
  loadNews();
});
