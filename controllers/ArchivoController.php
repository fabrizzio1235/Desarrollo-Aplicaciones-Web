<?php
declare(strict_types=1);

/**
 * Descarga controlada de fotografías y exportación en formato XML.
 */
final class ArchivoController
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::obtener();
    }

    /**
     * Descarga una fotografía de producto verificando su ruta.
     */
    public function descargarImagenProducto(int $imagenId): void
    {
        if ($imagenId <= 0) {
            Http::fail(400, 'Identificador de imagen inválido.');
        }

        $st = $this->db->prepare(
            'SELECT id, producto_id, ruta, mime
             FROM producto_imagenes
             WHERE id = :id
             LIMIT 1'
        );

        $st->execute([':id' => $imagenId]);
        $fila = $st->fetch();

        if ($fila === false) {
            Http::fail(404, 'La fotografía solicitada no existe.');
        }

        $rutaRel = ltrim(
            str_replace('\\', '/', (string) $fila['ruta']),
            '/'
        );

        $rutaReal = realpath(BASE_PATH . '/' . $rutaRel);
        $baseUploads = realpath(BASE_PATH . '/uploads');
        $placeholderReal = realpath(
            BASE_PATH . '/assets/images/image-placeholder.jpg'
        );

        $permitido = $rutaReal !== false
            && is_file($rutaReal)
            && (
                (
                    $baseUploads !== false
                    && str_starts_with(
                        $rutaReal,
                        $baseUploads . DIRECTORY_SEPARATOR
                    )
                )
                || (
                    $placeholderReal !== false
                    && $rutaReal === $placeholderReal
                )
            );

        if (!$permitido) {
            Http::fail(
                404,
                'El archivo físico de la fotografía no está disponible.'
            );
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($rutaReal);

        $ext = Upload::MIMES_IMAGEN[$mime] ?? 'jpg';

        $nombreDescarga = sprintf(
            'jaguarzon-producto-%d-foto-%d.%s',
            (int) $fila['producto_id'],
            (int) $fila['id'],
            $ext
        );

        $this->limpiarBuffers();

        header('Content-Type: ' . $mime);
        header(
            'Content-Disposition: attachment; filename="' .
            $nombreDescarga . '"'
        );
        header('Content-Length: ' . (string) filesize($rutaReal));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: no-store');

        readfile($rutaReal);
        exit;
    }

    /**
     * Genera el comprobante XML de un pedido.
     * Solo permite descargarlo al comprador o vendedor.
     */
    public function descargarComprobantePedidoXml(
        int $pedidoId,
        int $usuarioId
    ): void {
        if ($pedidoId <= 0) {
            Http::fail(400, 'Identificador de pedido inválido.');
        }

        $sql = 'SELECT
                    ped.id,
                    ped.cantidad,
                    ped.total,
                    ped.punto_entrega,
                    ped.horario_entrega,
                    ped.estado,
                    ped.origen,
                    ped.creado_en,
                    ped.comprador_id,
                    ped.vendedor_id,
                    pr.id AS producto_id,
                    pr.titulo AS producto_titulo,
                    pr.modalidad,
                    pr.precio AS precio_unitario,
                    cat.nombre AS categoria_nombre,
                    comp.nombre AS comprador_nombre,
                    comp.correo AS comprador_correo,
                    vend.nombre AS vendedor_nombre,
                    vend.correo AS vendedor_correo
                FROM pedidos ped
                JOIN productos pr ON pr.id = ped.producto_id
                JOIN categorias cat ON cat.id = pr.categoria_id
                JOIN usuarios comp ON comp.id = ped.comprador_id
                JOIN usuarios vend ON vend.id = ped.vendedor_id
                WHERE ped.id = :id
                LIMIT 1';

        $st = $this->db->prepare($sql);
        $st->execute([':id' => $pedidoId]);

        $p = $st->fetch();

        if ($p === false) {
            Http::fail(404, 'No se encontró el pedido solicitado.');
        }

        if (
            (int) $p['comprador_id'] !== $usuarioId
            && (int) $p['vendedor_id'] !== $usuarioId
        ) {
            Http::fail(
                403,
                'No tienes permiso para descargar el comprobante de este pedido.'
            );
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;

        $raiz = $dom->createElement('comprobante_pedido');
        $raiz->setAttribute('plataforma', 'JaguarZon UADY');
        $raiz->setAttribute('generado_en', date('c'));
        $dom->appendChild($raiz);

        $nodoPedido = $dom->createElement('pedido');
        $nodoPedido->setAttribute('id', (string) $p['id']);

        $this->agregarNodo($dom, $nodoPedido, 'estado', (string) $p['estado']);
        $this->agregarNodo($dom, $nodoPedido, 'origen', (string) $p['origen']);
        $this->agregarNodo($dom, $nodoPedido, 'fecha_creacion', (string) $p['creado_en']);
        $this->agregarNodo($dom, $nodoPedido, 'cantidad', (string) $p['cantidad']);

        $nodoTotal = $this->agregarNodo(
            $dom,
            $nodoPedido,
            'total',
            number_format((float) $p['total'], 2, '.', '')
        );

        $nodoTotal->setAttribute('moneda', 'MXN');

        $this->agregarNodo(
            $dom,
            $nodoPedido,
            'punto_entrega',
            (string) $p['punto_entrega']
        );

        $this->agregarNodo(
            $dom,
            $nodoPedido,
            'horario_entrega',
            (string) $p['horario_entrega']
        );

        $raiz->appendChild($nodoPedido);

        $nodoProd = $dom->createElement('producto');
        $nodoProd->setAttribute('id', (string) $p['producto_id']);

        $this->agregarNodo($dom, $nodoProd, 'titulo', (string) $p['producto_titulo']);
        $this->agregarNodo($dom, $nodoProd, 'categoria', (string) $p['categoria_nombre']);
        $this->agregarNodo($dom, $nodoProd, 'modalidad', (string) $p['modalidad']);

        $nodoPrecio = $this->agregarNodo(
            $dom,
            $nodoProd,
            'precio_unitario',
            number_format((float) $p['precio_unitario'], 2, '.', '')
        );

        $nodoPrecio->setAttribute('moneda', 'MXN');
        $raiz->appendChild($nodoProd);

        $nodoPart = $dom->createElement('participantes');

        $nodoComp = $dom->createElement('comprador');
        $this->agregarNodo($dom, $nodoComp, 'nombre', (string) $p['comprador_nombre']);
        $this->agregarNodo($dom, $nodoComp, 'correo', (string) $p['comprador_correo']);

        $nodoVend = $dom->createElement('vendedor');
        $this->agregarNodo($dom, $nodoVend, 'nombre', (string) $p['vendedor_nombre']);
        $this->agregarNodo($dom, $nodoVend, 'correo', (string) $p['vendedor_correo']);

        $nodoPart->appendChild($nodoComp);
        $nodoPart->appendChild($nodoVend);

        $raiz->appendChild($nodoPart);

        $this->enviarXml(
            $dom,
            sprintf('comprobante-pedido-%d.xml', (int) $p['id'])
        );
    }

    /**
     * Exporta el catálogo activo o las publicaciones del vendedor.
     */
    public function exportarCatalogoXml(
        int $usuarioId,
        bool $soloMias
    ): void {
        $modelo = new ProductoModel($this->db);

        $productos = $modelo->listar([
            'vendedor_id' => $soloMias ? $usuarioId : null,
            'orden' => 'recientes',
        ]);

        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;

        $raiz = $dom->createElement('catalogo_jaguarzon');
        $raiz->setAttribute(
            'alcance',
            $soloMias ? 'mis_publicaciones' : 'catalogo_activo'
        );
        $raiz->setAttribute('total', (string) count($productos));
        $raiz->setAttribute('generado_en', date('c'));

        $dom->appendChild($raiz);

        foreach ($productos as $prod) {
            $nodo = $dom->createElement('producto');
            $nodo->setAttribute('id', (string) $prod['id']);

            $this->agregarNodo($dom, $nodo, 'titulo', (string) $prod['titulo']);
            $this->agregarNodo($dom, $nodo, 'categoria', (string) $prod['categoriaNombre']);
            $this->agregarNodo($dom, $nodo, 'modalidad', (string) $prod['modalidad']);

            $nodoPrecio = $this->agregarNodo(
                $dom,
                $nodo,
                'precio',
                number_format((float) $prod['precio'], 2, '.', '')
            );

            $nodoPrecio->setAttribute('moneda', 'MXN');

            $this->agregarNodo($dom, $nodo, 'stock', (string) $prod['stock']);
            $this->agregarNodo($dom, $nodo, 'estado', (string) $prod['estado']);
            $this->agregarNodo($dom, $nodo, 'entrega', (string) $prod['entregaTexto']);
            $this->agregarNodo($dom, $nodo, 'vendedor', (string) $prod['vendedorNombre']);
            $this->agregarNodo($dom, $nodo, 'fecha_publicacion', (string) $prod['fechaCreacion']);

            $raiz->appendChild($nodo);
        }

        $archivo = $soloMias
            ? 'mis-publicaciones-jaguarzon.xml'
            : 'catalogo-jaguarzon.xml';

        $this->enviarXml($dom, $archivo);
    }

    /**
     * Agrega un nodo XML utilizando createTextNode para escapar caracteres.
     */
    private function agregarNodo(
        DOMDocument $dom,
        DOMElement $padre,
        string $etiqueta,
        string $valor
    ): DOMElement {
        $nodo = $dom->createElement($etiqueta);
        $nodo->appendChild($dom->createTextNode($valor));
        $padre->appendChild($nodo);

        return $nodo;
    }

    /**
     * Envía el XML como archivo descargable.
     */
    private function enviarXml(
        DOMDocument $dom,
        string $nombreArchivo
    ): void {
        $xml = (string) $dom->saveXML();

        $this->limpiarBuffers();

        header('Content-Type: application/xml; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
        header('Content-Length: ' . (string) strlen($xml));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: no-store');

        echo $xml;
        exit;
    }

    /**
     * Limpia los buffers para evitar contaminar la descarga.
     */
    private function limpiarBuffers(): void
    {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
    }
}