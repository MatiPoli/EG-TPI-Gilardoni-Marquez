<?php

try {
    $env = parse_ini_file(__DIR__ . '/../.env');

    if ($env === false) {
        throw new RuntimeException('No se pudo leer la configuración.');
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $conexion = new mysqli(
        $env['DB_HOST'],
        $env['DB_USER'],
        $env['DB_PASS'],
        $env['DB_NAME']
    );

    $conexion->set_charset('utf8mb4');
} catch (Throwable $e) {
    header('Location: /tpi/includes/error.php');
    exit();
}