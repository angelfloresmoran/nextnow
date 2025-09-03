<?php //-------------- Endpoints simples para CRUD de tareas --------------//
header("Content-Type: application/json; charset=utf-8");
session_start();
require_once __DIR__ . "/../db/connect.php";

$method = $_SERVER["REQUEST_METHOD"];
$action = $_GET["action"] ?? "";

function json_input() {
  $raw = file_get_contents("php://input");
  return json_decode($raw, true) ?: [];
}

if (!isset($_SESSION["user"])) {
  http_response_code(401);
  echo json_encode(["error" => "No autorizado"]);
  exit();
}

switch ($action) {
  case "list":
    $res = $conn->query("SELECT * FROM tasks ORDER BY created_at DESC");
    $tasks = [];
    while ($row = $res->fetch_assoc()) { $tasks[] = $row; }
    echo json_encode($tasks);
    break;

  case "create":
    $data = json_input();
    $stmt = $conn->prepare("INSERT INTO tasks (project, description, status, priority, task_type, comments, assigned_to, assigned_by, start_date, end_date) VALUES (?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param(
      "ssssssssss",
      $data["project"],
      $data["description"],
      $data["status"],
      $data["priority"],
      $data["task_type"],
      $data["comments"],
      $data["assigned_to"],
      $data["assigned_by"],
      $data["start_date"],
      $data["end_date"]
    );
    $ok = $stmt->execute();
    echo json_encode(["ok" => $ok, "id" => $conn->insert_id]);
    break;

  case "update":
    $id = intval($_GET["id"] ?? 0);
    $data = json_input();
    $stmt = $conn->prepare("UPDATE tasks SET project=?, description=?, status=?, priority=?, task_type=?, comments=?, assigned_to=?, assigned_by=?, start_date=?, end_date=? WHERE id=?");
    $stmt->bind_param(
      "ssssssssssi",
      $data["project"],
      $data["description"],
      $data["status"],
      $data["priority"],
      $data["task_type"],
      $data["comments"],
      $data["assigned_to"],
      $data["assigned_by"],
      $data["start_date"],
      $data["end_date"],
      $id
    );
    $ok = $stmt->execute();
    echo json_encode(["ok" => $ok]);
    break;

  case "delete":
    $id = intval($_GET["id"] ?? 0);
    $stmt = $conn->prepare("DELETE FROM tasks WHERE id=?");
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    echo json_encode(["ok" => $ok]);
    break;

  default:
    http_response_code(400);
    echo json_encode(["error" => "Acción no válida"]);
}
?>
