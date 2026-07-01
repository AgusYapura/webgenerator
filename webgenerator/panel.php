<?php
session_start();
$con = mysqli_connect("localhost", "adm_webgenerator", "webgenerator2024", "webgenerator");

if (!isset($_SESSION["idUsuario"])) {
    header("Location: login.php");
    exit;
}

$idUsuario = $_SESSION["idUsuario"];
$email = $_SESSION["email"];

if (isset($_POST["crear"])) {
    $nombre = $_POST["nombre"];
    $dominio = $nombre . $idUsuario;

    $sql = "SELECT * FROM webs WHERE dominio = '$dominio'";
    $res = mysqli_query($con, $sql);

    if (mysqli_num_rows($res) == 0) {
        $sql = "INSERT INTO webs (idUsuario, dominio) VALUES ('$idUsuario', '$dominio')";
        mysqli_query($con, $sql);

        shell_exec("cd " . __DIR__ . "/webs && bash ../../wix.sh " . escapeshellcmd($dominio));
    }
}

if (isset($_GET["eliminar"])) {
    $dominio = $_GET["eliminar"];

    shell_exec("rm -rf " . escapeshellcmd(__DIR__ . "/webs/" . $dominio));

    $sql = "DELETE FROM webs WHERE dominio = '$dominio' AND idUsuario = '$idUsuario'";
    mysqli_query($con, $sql);
}

if (isset($_GET["descargar"])) {
    $dominio = $_GET["descargar"];

    shell_exec("cd " . __DIR__ . "/webs && zip -r " . escapeshellcmd($dominio) . ".zip " . escapeshellcmd($dominio));

    header("Location: webs/" . $dominio . ".zip");
    exit;
}

if ($email == "admin@server.com") {
    $sql = "SELECT * FROM webs";
} else {
    $sql = "SELECT * FROM webs WHERE idUsuario = '$idUsuario'";
}
$webs = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bienvenido a tu panel</title>
</head>
<body>
    <h1>Bienvenido a tu panel</h1>

    <a href="logout.php">Cerrar sesión de <?php echo $idUsuario; ?></a>

    <h2>Generar Web de:</h2>
    <form method="POST" action="panel.php">
        <input type="text" name="nombre">
        <button type="submit" name="crear">Crear web</button>
    </form>

    <h2>Mis webs</h2>
    <?php while ($fila = mysqli_fetch_array($webs, MYSQLI_ASSOC)) { ?>
        <p>
            <a href="webs/<?php echo $fila["dominio"]; ?>/index.php"><?php echo $fila["dominio"]; ?></a>
            - <a href="panel.php?descargar=<?php echo $fila["dominio"]; ?>">descargar web</a>
            - <a href="panel.php?eliminar=<?php echo $fila["dominio"]; ?>">Eliminar</a>
        </p>
    <?php } ?>
</body>
</html>