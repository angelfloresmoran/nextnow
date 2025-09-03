<?php
session_start();
require_once __DIR__ . "/db/connect.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = md5($_POST["password"] ?? "");

    $stmt = $conn->prepare("SELECT id, email, name FROM users WHERE email=? AND password=? LIMIT 1");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $_SESSION["user"] = [
            "id" => $row["id"],
            "email" => $row["email"],
            "name" => $row["name"] ?: $row["email"]
        ];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - Mini Tablero</title>
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body class="bg">
  <div class="login-container card">
    <h2>Iniciar sesión</h2>
    <?php if (!empty($error)): ?>
      <div class="alert"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="POST" class="form">
      <label>Correo</label>
      <input type="email" name="email" placeholder="correo@dominio.com" required />
      <label>Contraseña</label>
      <input type="password" name="password" placeholder="********" required />
      <button type="submit" class="btn">Entrar</button>
    </form>
    <p class="muted">Usuario demo: <b>test@correo.com</b> / Contraseña: <b>12345</b></p>
  </div>
</body>
</html>
