<?php
declare(strict_types=1);

require __DIR__ . '/../_api.php';

Http::metodo('POST');

$usuario = Sesion::requerir();
Csrf::exigir();

if (!isset($_FILES['foto']) || !is_array($_FILES['foto'])) {
    Http::fail(400, 'No se recibió ninguna fotografía.');
}

(new PerfilController())->subirFoto(
    (int) $usuario['id'],
    $_FILES['foto']
);