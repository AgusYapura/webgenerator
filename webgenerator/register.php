<?php
session_start();
$con = mysqli_connect("localhost", "adm_webgenerator", "webgenerator2024", "webgenerator");

if (isset($_SESSION["idUsuario"])) {
    header("Location: panel.php");
    exit;
}

$error = "";
$exito = "";

if (isset($_POST["registrar"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];
    $repetir = $_POST["repetir"];

    if ($password != $repetir) {
        $error = "Las contraseñas no coinciden.";
    } else {
        $sql = "SELECT * FROM usuarios WHERE email = '$email'";
        $res = mysqli_query($con, $sql);

        if (mysqli_num_rows($res) > 0) {
            $error = "Ese email ya está registrado.";
        } else {
            $sql = "INSERT INTO usuarios (email, password) VALUES ('$email', '$password')";
            mysqli_query($con, $sql);
            $exito = "Registro exitoso. Ya podés iniciar sesión.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registrarte es simple.</title>
</head>
<body>
    <h1>Registrarte es simple.</h1>

    <?php if ($error != "") { ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php } ?>

    <?php if ($exito != "") { ?>
        <p style="color:green;"><?php echo $exito; ?></p>
        <a href="login.php">Ir a login</a>
    <?php } else { ?>
        <form method="POST" action="register.php">
            Email: <input type="text" name="email"><br>
            Contraseña: <input type="password" name="password"><br>
            Repetir contraseña: <input type="password" name="repetir"><br>
            <button type="submit" name="registrar">Registrarme</button>
        </form>
    <?php } ?>
</body>
</html>