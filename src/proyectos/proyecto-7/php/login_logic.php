<?php
    require_once __DIR__ . '/db/config.php';

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["email"], $_POST["passwd"])) {
        // $stmt = db()->prepare("SELECT IdUsuario, Nombre, Passwd, Rol, Avatar FROM Usuarios WHERE Email = :mail");
        $stmt = db()->prepare("SELECT * FROM Usuarios WHERE Email = :mail");
        $stmt->execute([
            "mail"=> $_POST["email"]
        ]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($_POST["passwd"], $usuario["Passwd"])) {
            session_start();

            $_SESSION["usuario"] = [
                "id"     => $usuario["IdUsuario"],
                "nombre" => $usuario["Nombre"],
                "apellido" => $usuario["Apellido"],
                "email" => $usuario["Email"],
                "rol"    => $usuario["Rol"],
                "avatar" => $usuario["Avatar"],
                "fecha_nacimiento" => $usuario["FechaNacimiento"],
                "telefono" => $usuario["Telefono"],
                "ciudad" => $usuario["Ciudad"],
                "codigo_postal" => $usuario["CodigoPostal"],
            ];
            header("Location: ../index.php");
        } else {
            header("Location: ../login.php?error=1");
        }
    } else {
        header("Location: ../login.php");
    }
    exit;
