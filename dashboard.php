<?php
// dashboard.php - Tablero principal
session_start();
if (!isset($_SESSION["user"])) { header("Location: index.php"); exit(); }
$user = $_SESSION["user"];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>NewNow - Ti siguiente tarea</title>
  <link rel="stylesheet" href="assets/css/style.css"/>
</head>
<body>
  <header class="topbar">
    <div class="brand">Next Now</div>
    <div class="spacer"></div>
    <div class="user">👋 <?php echo htmlspecialchars($user["name"]); ?> (<?php echo htmlspecialchars($user["email"]); ?>)</div>
    <a class="btn small" href="logout.php">Salir</a>
  </header>

  <section  class="news">
    <p class="enDev">En desarrollo banner de tecnologías relevantes emergentes que puedan apoyar al equipo.</p>
      <!-- <h3>📰 Tech News</h3>
      <div id="news-container">Cargando noticias...</div> -->
  </section>
  <main class="container">
    <section class="board">
      <div class="column" data-status="No iniciado">
        <h3>No iniciado</h3>
        <div class="task-list" id="col-noiniciado"></div>
        <button class="btn outline add-task" data-status="No iniciado">+ Nueva tarea</button>
      </div>
      <div class="column" data-status="En progreso">
        <h3>En progreso</h3>
        <div class="task-list" id="col-enprogreso"></div>
        <button class="btn outline add-task" data-status="En progreso">+ Nueva tarea</button>
      </div>
      <div class="column" data-status="Terminado">
        <h3>Terminado</h3>
        <div class="task-list" id="col-terminado"></div>
        <button class="btn outline add-task" data-status="Terminado">+ Nueva tarea</button>
      </div>
      <div class="column" data-status="Pausado">
        <h3>Pausado</h3>
        <div class="task-list" id="col-pausado"></div>
        <button class="btn outline add-task" data-status="Pausado">+ Nueva tarea</button>
      </div>
      <div class="column" data-status="Saltado">
        <h3>Saltado</h3>
        <div class="task-list" id="col-saltado"></div>
        <button class="btn outline add-task" data-status="Saltado">+ Nueva tarea</button>
      </div>
    </section>
  </main>

  <!-- Modal Nueva/Editar Tarea -->
  <div id="task-modal" class="modal hidden">
    <div class="modal-content card">
      <h3 id="modal-title">Nueva tarea</h3>
      <form id="task-form">
        <input type="hidden" id="task-id" />
        <label>Proyecto</label>
        <input type="text" id="task-project" required />
        <label>Descripción</label>
        <textarea id="task-desc" rows="3" required></textarea>

        <div class="grid-2">
          <div>
            <label>Status</label>
            <select id="task-status">
              <option>No iniciado</option>
              <option>En progreso</option>
              <option>Terminado</option>
              <option>Pausado</option>
              <option>Saltado</option>
            </select>
          </div>
          <div>
            <label>Prioridad</label>
            <select id="task-priority">
              <option>Alta</option>
              <option selected>Media</option>
              <option>Baja</option>
            </select>
          </div>
        </div>

        <label>Tipo de tarea</label>
        <select id="task-type">
          <option>Soporte</option>
          <option>Análisis requerimientos</option>
          <option>Desarrollo</option>
          <option>QA</option>
          <option>Capacitación</option>
          <option>Integración</option>
        </select>

        <label>Comentarios / Observaciones / Solución</label>
        <textarea id="task-comments" rows="2"></textarea>

        <div class="grid-2">
          <div>
            <label>Asignado a</label>
            <input type="text" id="task-assigned-to" />
          </div>
          <div>
            <label>Asignado por</label>
            <input type="text" id="task-assigned-by" />
          </div>
        </div>

        <div class="grid-2">
          <div>
            <label>Fecha inicio</label>
            <input type="date" id="task-start" />
          </div>
          <div>
            <label>Fecha final</label>
            <input type="date" id="task-end" />
          </div>
        </div>

        <div class="actions">
          <button type="button" class="btn ghost" id="cancel-modal">Cancelar</button>
          <button type="submit" class="btn" id="save-task">Guardar</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>window.USER_EMAIL = "<?php echo htmlspecialchars($user["email"]); ?>";</script>
  <script src="js/app.js"></script>
</body>
</html>
