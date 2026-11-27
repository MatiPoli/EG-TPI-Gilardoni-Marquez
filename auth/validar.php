<?php
require '../includes/sesiones.php';
require '../includes/conexion.php';
require '../includes/header.php';

$message = "Enlace no válido.";
$message_type = "danger";

if (isset($_GET['token']) && is_string($_GET['token']) && $_GET['token'] !== '') {
    $activation_token = $_GET['token'];
    $stmt_update = $conexion->prepare(
        "UPDATE USUARIOS SET estadoUsuario = 'activo', tokenActivacion = NULL, tokenActivacionExpira = NULL
         WHERE tokenActivacion = ? AND tokenActivacionExpira > NOW() AND estadoUsuario = 'pendiente' AND tipoUsuario = 'usuario'"
    );
    $stmt_update->bind_param("s", $activation_token);

    if (!$stmt_update->execute()) {
        $message = "Ocurrió un error al activar tu cuenta.";
        $message_type = "danger";
    } elseif ($stmt_update->affected_rows === 1) {
        $message = "Cuenta validada exitosamente.";
        $message_type = "success";
    } else {
        $message = "El enlace de activación es inválido, venció o ya fue usado.";
        $message_type = "danger";
    }
}
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body p-5 text-center">
                <h1 class="h4 mb-4">Validación de cuenta</h1>
                <div class="alert alert-<?= htmlspecialchars($message_type, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" role="alert" aria-live="assertive"><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
                <a href="/tpi/auth/login.php" class="btn btn-primary mt-3">Ir al Login</a>
            </div>
        </div>
    </div>
</div>

<?php require '../includes/footer.php'; ?>