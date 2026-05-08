<?php

session_start();
require_once __DIR__ . '/../controller/AuthController.php';
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nombre = trim($_POST['txtUser'] ?? '');
  $clave = trim($_POST['txtPass'] ?? '');
  if ($nombre === '' || $clave === '') {
    $mensaje = 'Complete todos los campos';
  } else {
    $auth = new AuthController();
    if ($auth->login($nombre, $clave)) {
      header('Location: home.php');
      exit;
    }

    $mensaje = 'Correo o clave incorrectos';
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../imagenes/icono.ico">
<link rel="stylesheet" href="../assetes/css/style_login.css">
    <title>PASTELERIA</title>
</head>
<body>
           <header>
</header>

<main class="caja">
                    <form action="" method="post" id="frmLogin">
                <img src="../imagenes/logo.png" class="logo">
                <h1>USER LOGIN</h1>

                <div class="input-group">
                    <label for="user">Usuario:</label>
                    <input id="textUser" name="txtUser" type="text" placeholder="Username">
                </div>

                <div class="input-group">
                    <label for="pass">Contraseña:</label>
                    <input id="txtPass" name="txtPass" type="txtPassword" placeholder="Password">
                </div>

                  <div class="opciones">
                    <div class="chb">
                        <input id="mantener" type="checkbox">
                        <label for="mantener"> Remember</label>
                    </div>
                    <div class="forgot">
                <a href="#">Forgot password?</a>
            </div>
        </div>
                    
                <div class="botones">
                    <button id="btnPrimary" type="submit">LOGIN</button>
                    <button id="btnSecondary" type="button">Create Account</button>
                </div>
            </form>
</main>
</body>
</html>
                



