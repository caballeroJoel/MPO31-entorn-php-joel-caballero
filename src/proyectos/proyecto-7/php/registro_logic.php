<?php
    require_once __DIR__ . '/db/config.php';

    function volver($error) {
        header("Location: ../registro.php?error=$error");
        exit;
    }

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("Location: ../registro.php");
        exit;
    }

    // trim + null si viene vacío (los opcionales se guardan como NULL)
    $campos = ["nombre", "apellido", "email", "passwd", "passwd2", "fecha_nacimiento", "telefono", "ciudad", "codigo_postal"];
    $d = [];
    foreach ($campos as $c) {
        $v = trim($_POST[$c] ?? "");
        $d[$c] = $v === "" ? null : $v;
    }

    // Validación en servidor: el required/minlength del HTML se puede saltar
    if (!$d["nombre"] || !$d["apellido"] || !$d["email"] || !$d["passwd"] || !$d["fecha_nacimiento"]) volver("campos");
    if (!filter_var($d["email"], FILTER_VALIDATE_EMAIL)) volver("email");
    if (strlen($d["passwd"]) < 8) volver("passwd");
    if ($d["passwd"] !== $d["passwd2"]) volver("coinciden");
    $fecha = DateTime::createFromFormat("Y-m-d", $d["fecha_nacimiento"]);
    if (!$fecha || $fecha->format("Y-m-d") !== $d["fecha_nacimiento"] || $fecha > new DateTime()) volver("fecha");

    try {
        $stmt = db()->prepare(
            "INSERT INTO Usuarios (Nombre, Apellido, Email, Passwd, FechaNacimiento, Telefono, Ciudad, CodigoPostal)
             VALUES (:nombre, :apellido, :email, :passwd, :fecha, :telefono, :ciudad, :cp)"
        );
        $stmt->execute([
            "nombre"   => $d["nombre"],
            "apellido" => $d["apellido"],
            "email"    => $d["email"],
            "passwd"   => password_hash($d["passwd"], PASSWORD_DEFAULT),
            "fecha"    => $d["fecha_nacimiento"],
            "telefono" => $d["telefono"],
            "ciudad"   => $d["ciudad"],
            "cp"       => $d["codigo_postal"]
        ]);
    } catch (PDOException $e) {
        // 23000 = viola el UNIQUE de Email
        if ($e->getCode() === "23000") volver("existe");
        throw $e;
    }

    header("Location: ../login.php?registrado=1");
    exit;
