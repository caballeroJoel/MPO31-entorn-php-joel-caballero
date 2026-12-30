<?php

    require_once __DIR__ . "/db/config.php";
    include_once __DIR__ . "/funcions.php";

    session_start();
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $idUsuario = $_SESSION["usuario"]["id"] ?? null;

    if($_SERVER["REQUEST_METHOD"]=="POST" && $id && $idUsuario) {
        try {
            $pdo = db();
        } catch (PDOException $e){
            die("Error de conexion - ". $e->getMessage());
        }

        // El AND IdUsuario hace que solo se borre si el producto es suyo
        $stmt = $pdo->prepare("DELETE FROM Productos WHERE IdProducto = :id AND IdUsuario = :usuario;");
        $stmt->execute(['id' => $id, 'usuario' => $idUsuario]);
    }

    header("Location: ./../filtrado_productos.php");
    exit;