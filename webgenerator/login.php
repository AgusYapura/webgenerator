
<?php
session_start();
$con = mysqli_connect("localhost", "adm_webgenerator", "webgenerator2024", "webgenerator");

if (isset($_SESSION["idUsuario"])) {
    header("Location: panel.php");
    exit;
}

$error = "";

if (isset($_POST["ingresar"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM usuarios WHERE email = '$email' AND password = '$password'";
    $res = mysqli_query($con, $sql);

    if (mysqli_num_rows($res) > 0) {
        $fila = mysqli_fetch_array($res, MYSQLI_ASSOC);
        $_SESSION["idUsuario"] = $fila["idUsuario"];
        $_SESSION["email"] = $fila["email"];
        header("Location: panel.php");
        exit;
    } else {
        $error = "El email o la contraseña son incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>webgenerator Agustín Yapura</title>
</head>
<body>
    <h1>webgenerator Agustín Yapura</h1>

    <?php if ($error != "") { ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST" action="login.php">
        Email: <input type="text" name="email"><br>
        Contraseña: <input type="password" name="password"><br>
        <button type="submit" name="ingresar">Ingresar</button>
    </form>

    <a href="register.php">Registrarse</a>
</body>
</html>