<?php require 'config.php';
/*
---------------------------------------------
Universidad Libre - Cali
Programación Web - Corte 3
Autor: Andrés Felipe Martínez Veloza - Código: 2316613
---------------------------------------------
*/
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>GRID de estudiantes - Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f4f7fa; }
.login-box {
    max-width: 380px;
    margin:auto;
    margin-top: 100px;
    background:white;
    padding:28px;
    border-radius:12px;
    box-shadow:0 4px 18px rgba(0,0,0,0.15);
}
</style>
</head>

<body>

<div class="login-box">
<h4 class="text-center text-primary fw-bold">INICIO DE SESIÓN</h4>
<hr>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ident = $_POST['identifica'];
    $pass  = $_POST['contrasena'];

    $stmt = $pdo->prepare("SELECT codigo, nombre, contrasena FROM usuarios WHERE identifica = :ident LIMIT 1");
    $stmt->execute([':ident'=>$ident]);
    $u = $stmt->fetch();

    if ($u && hash('sha512', $pass) === $u['contrasena']) {
        $_SESSION['user_id'] = $u['codigo'];
        $_SESSION['user_name'] = $u['nombre'];
        header('Location: grid.php');
        exit;
    } else {
        echo '<div class="alert alert-danger p-2 text-center">❌ Credenciales inválidas</div>';
    }
}
?>

<form method="POST">
<div class="mb-3">
<label class="form-label">Usuario</label>
<input type="text" name="identifica" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Contraseña</label>
<input type="password" name="contrasena" class="form-control" required>
</div>

<button type="submit" class="btn btn-primary w-100 fw-bold">
🔐 Ingresar
</button>
</form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

<footer>
    <br>
    <center>Hecho por: Andrés Felipe Martínez Veloza - Código: 2316613</center>
</footer>

</html>
