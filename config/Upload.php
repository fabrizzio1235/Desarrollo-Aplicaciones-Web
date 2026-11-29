<?php
declare(strict_types=1);

/**
 * Validación y almacenamiento seguro de imágenes subidas al servidor.
 * Verifica código de error, is_uploaded_file, tamaño, MIME real (finfo) y getimagesize.
 */
final class Upload
{
    /** @var array<string, string> */
    public const MIMES_IMAGEN = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Normaliza $_FILES['fotos'] (múltiple o individual) a una lista plana.
     * @param array<string, mixed> $campo
     * @return array<int, array<string, mixed>>
     */
    public static function normalizarMultiples(array $campo): array
    {
        if (!isset($campo['name'])) {
            return [];
        }

        if (!is_array($campo['name'])) {
            $err = (int) ($campo['error'] ?? UPLOAD_ERR_NO_FILE);
            return $err === UPLOAD_ERR_NO_FILE ? [] : [$campo];
        }

        $lista = [];
        $total = count($campo['name']);

        for ($i = 0; $i < $total; $i++) {
            $err = (int) ($campo['error'][$i] ?? UPLOAD_ERR_NO_FILE);

            if ($err === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            $lista[] = [
                'name' => (string) ($campo['name'][$i] ?? ''),
                'type' => (string) ($campo['type'][$i] ?? ''),
                'tmp_name' => (string) ($campo['tmp_name'][$i] ?? ''),
                'error' => $err,
                'size' => (int) ($campo['size'][$i] ?? 0),
            ];
        }

        return $lista;
    }

    /**
     * Valida y guarda una imagen en uploads/<subcarpeta>/<hash>.<ext>.
     * @param array<string, mixed> $archivo
     * @return array{ruta: string, mime: string, tamano: int}
     */
    public static function guardarImagen(
        array $archivo,
        string $subcarpeta,
        int $maxBytes
    ): array {
        if (preg_match('/^[a-z0-9_-]+$/', $subcarpeta) !== 1) {
            throw new RuntimeException('Subcarpeta de carga inválida.');
        }

        $error = (int) ($archivo['error'] ?? UPLOAD_ERR_NO_FILE);

        if ($error !== UPLOAD_ERR_OK) {
            throw new DomainException(
                self::mensajeErrorSubida($error, $maxBytes)
            );
        }

        $tmp = (string) ($archivo['tmp_name'] ?? '');
        $tamano = (int) ($archivo['size'] ?? 0);

        if ($tmp === '' || !is_uploaded_file($tmp)) {
            throw new DomainException(
                'El archivo recibido no es una carga HTTP válida.'
            );
        }

        if ($tamano <= 0 || $tamano > $maxBytes) {
            $mb = round($maxBytes / (1024 * 1024), 1);
            throw new DomainException(
                "La imagen supera el tamaño máximo permitido ({$mb} MB)."
            );
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($tmp);

        if (!isset(self::MIMES_IMAGEN[$mime])) {
            throw new DomainException(
                'Solo se admiten imágenes JPG, PNG o WEBP.'
            );
        }

        if (@getimagesize($tmp) === false) {
            throw new DomainException(
                'El archivo no corresponde a una imagen válida.'
            );
        }

        $dirDestino = BASE_PATH
            . DIRECTORY_SEPARATOR . 'uploads'
            . DIRECTORY_SEPARATOR . $subcarpeta;

        if (
            !is_dir($dirDestino)
            && !@mkdir($dirDestino, 0775, true)
            && !is_dir($dirDestino)
        ) {
            throw new RuntimeException(
                'No se pudo preparar la carpeta de carga en el servidor.'
            );
        }

        if (!is_writable($dirDestino)) {
            throw new RuntimeException(
                'La carpeta de carga no tiene permisos de escritura.'
            );
        }

        $extension = self::MIMES_IMAGEN[$mime];
        $nombreSeguro = bin2hex(random_bytes(16)) . '.' . $extension;
        $rutaAbsoluta = $dirDestino . DIRECTORY_SEPARATOR . $nombreSeguro;

        if (!move_uploaded_file($tmp, $rutaAbsoluta)) {
            throw new RuntimeException(
                'No fue posible guardar la imagen en el servidor.'
            );
        }

        return [
            'ruta' => 'uploads/' . $subcarpeta . '/' . $nombreSeguro,
            'mime' => $mime,
            'tamano' => $tamano,
        ];
    }

    /**
     * Elimina un archivo local SOLO si reside dentro de uploads/.
     * Nunca borra archivos de assets/.
     */
    public static function eliminarSiEsLocal(?string $rutaRelativa): void
    {
        $limpia = ltrim(
            str_replace('\\', '/', trim((string) $rutaRelativa)),
            '/'
        );

        if (
            $limpia === ''
            || !str_starts_with($limpia, 'uploads/')
            || str_contains($limpia, '..')
        ) {
            return;
        }

        $baseUploads = realpath(BASE_PATH . '/uploads');
        $rutaReal = realpath(BASE_PATH . '/' . $limpia);

        if (
            $baseUploads !== false
            && $rutaReal !== false
            && str_starts_with(
                $rutaReal,
                $baseUploads . DIRECTORY_SEPARATOR
            )
            && is_file($rutaReal)
        ) {
            @unlink($rutaReal);
        }
    }

    private static function mensajeErrorSubida(
        int $codigo,
        int $maxBytes
    ): string {
        $mb = round($maxBytes / (1024 * 1024), 1);

        return match ($codigo) {
            UPLOAD_ERR_INI_SIZE,
            UPLOAD_ERR_FORM_SIZE =>
                "El archivo excede el límite permitido ({$mb} MB).",

            UPLOAD_ERR_PARTIAL =>
                'La imagen se subió de forma incompleta. Inténtalo de nuevo.',

            UPLOAD_ERR_NO_FILE =>
                'No se recibió ningún archivo.',

            default =>
                'Error al procesar el archivo en el servidor.',
        };
    }
}