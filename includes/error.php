<?php
require __DIR__ . '/sesiones.php';

$title = 'Error Base de Datos | ViajAir';
require __DIR__ . '/header.php';
?>

<div class="container text-center py-5">
    <h1 class="display-1 fw-bold text-primary">ERROR</h1>
    <h2 class="h3 mb-3">Error en la base de datos</h2>
    <p class="lead mb-4">
        Ha ocurrido un error al intentar acceder a la base de datos.
        Intenta nuevamente más tarde. Si el problema persiste, contacta al administrador del sistema.
    </p>
</div>

<?php require __DIR__ . '/footer.php'; ?>