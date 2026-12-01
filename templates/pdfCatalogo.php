<?php
/**
 * templates/pdfCatalogo.php — Catálogo visual para distribuidores.
 *
 * Una sección por negocio activo, en tabloide vertical (11 × 17 in). El
 * catálogo es una pieza de exhibición: la foto manda y el producto sólo se
 * identifica con su código y su nombre. No lleva costo, precio ni IVA.
 *
 * La cuadrícula es de 2 columnas × 3 filas por página (6 productos), con
 * imágenes a tamaño completo para que se vean nítidas al imprimir. Cada
 * negocio empieza en una página nueva con su portada; las páginas siguientes
 * repiten una cabecera compacta. El pie lleva el número de página.
 *
 * dompdf sólo entiende un subconjunto de CSS: por eso se usan tablas para
 * maquetar y las imágenes se insertan en base64 (nunca sale a Internet).
 *
 * Variables esperadas:
 *   $secciones — salida de Productos::paraPdf()
 *   $fecha     — fecha de exportación en formato legible (dd/mm/aaaa)
 */

/** Ruta absoluta de una imagen, o '' si no existe. */
$archivoAbsoluto = static function (?string $archivo): string {
    $archivo = trim((string) $archivo);
    if ($archivo === '' || strpos($archivo, '..') !== false) {
        return '';
    }

    $ruta = dirname(__DIR__) . '/public/image/' . $archivo;
    return is_file($ruta) ? $ruta : '';
};

/** Imagen completa en base64 (alta resolución para impresión). */
$imagenBase64 = static function (?string $archivo) use ($archivoAbsoluto): string {
    $ruta = $archivoAbsoluto($archivo);
    if ($ruta === '') {
        return '';
    }

    $datos = file_get_contents($ruta);
    if ($datos === false) {
        return '';
    }

    $tipo = function_exists('mime_content_type') ? mime_content_type($ruta) : false;
    if (!is_string($tipo) || strpos($tipo, 'image/') !== 0) {
        $tipo = 'image/jpeg';
    }

    return 'data:' . $tipo . ';base64,' . base64_encode($datos);
};

/** Datos de contacto del negocio en líneas cortas. */
$contactoNegocio = static function (object $negocio): array {
    $lineas = [];

    if (trim((string) ($negocio->rfc ?? '')) !== '') {
        $lineas[] = 'RFC ' . trim((string) $negocio->rfc);
    }
    if (trim((string) ($negocio->telefono ?? '')) !== '') {
        $lineas[] = 'Tel. ' . trim((string) $negocio->telefono);
    }
    if (trim((string) ($negocio->email ?? '')) !== '') {
        $lineas[] = trim((string) $negocio->email);
    }

    $direccion = array_filter([
        trim((string) ($negocio->direccion ?? '')),
        trim((string) ($negocio->ciudad ?? '')),
        trim((string) ($negocio->estado ?? '')),
        trim((string) ($negocio->cp ?? '')),
    ]);
    if ($direccion) {
        $lineas[] = implode(', ', $direccion);
    }

    return $lineas;
};
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Catálogo de productos</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 0;
            font-family: Helvetica, Arial, sans-serif;
            font-size: 11px;
            line-height: 1.35;
            color: #3f3f46;
        }

        p { margin: 0; }

        /* Portada de cada negocio: una franja azul a todo lo ancho. */
        table.portada {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0.24in;
            background-color: #4679a6;
        }
        table.portada td {
            vertical-align: middle;
            padding: 0.3in 0.28in;
        }
        .portada__logo { width: 2.55in; }
        .portada__logo-caja {
            display: inline-block;
            padding: 0.12in 0.16in;
            background-color: #ffffff;
            border-radius: 5px;
        }
        .portada__logo-caja img { display: block; }
        .portada__etiqueta {
            font-size: 9px;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #d8e8f5;
        }
        .portada__titulo {
            margin: 0.04in 0 0.08in;
            font-size: 34px;
            line-height: 1;
            font-weight: 700;
            color: #ffffff;
        }
        .portada__negocio {
            font-size: 17px;
            font-weight: 700;
            color: #ffffff;
        }
        .portada__contacto {
            margin-top: 0.06in;
            font-size: 8.5px;
            line-height: 1.55;
            color: #e1eef8;
        }
        .portada__fecha {
            text-align: right;
            font-size: 9px;
            line-height: 1.6;
            color: #e1eef8;
        }
        .portada__fecha strong { color: #ffffff; }

        /* Cabecera compacta de las páginas interiores. */
        table.cabecera-mini {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0.2in;
            border-bottom: 2px solid #c7dcef;
        }
        table.cabecera-mini td {
            padding: 0 0 0.07in;
            vertical-align: bottom;
        }
        .cabecera-mini__marca {
            font-size: 12px;
            font-weight: 700;
            color: #4679a6;
        }
        .cabecera-mini__sub {
            font-size: 8.5px;
            color: #6b6b70;
        }
        .cabecera-mini__derecha {
            text-align: right;
            font-size: 8.5px;
            color: #6b6b70;
        }

        /* Cuadrícula: 2 columnas × 3 filas. */
        table.rejilla {
            width: 100%;
            border-collapse: collapse;
        }
        table.rejilla > tbody > tr > td.celda {
            width: 50%;
            padding: 0.1in;
            vertical-align: top;
            page-break-inside: avoid;
        }
        table.producto {
            width: 100%;
            border-collapse: collapse;
            background-color: #fbfcfd;
            border: 1px solid #dfe7ef;
            border-radius: 7px;
        }
        table.producto td { vertical-align: top; }
        .producto__foto {
            padding: 0.11in;
            background-color: #ffffff;
            border-bottom: 1px solid #edf1f5;
            text-align: center;
        }
        .producto__foto img {
            display: block;
            width: 3.3in;
            height: 3.3in;
            margin: 0 auto;
        }
        .producto__sin-foto {
            display: block;
            width: 3.3in;
            height: 3.3in;
            line-height: 3.3in;
            margin: 0 auto;
            background-color: #f2f5f8;
            border: 1px dashed #c7dcef;
            color: #9aa8b5;
            font-size: 9px;
            text-align: center;
        }
        .producto__datos {
            padding: 0.08in 0.13in 0.11in;
        }
        .producto__codigo {
            display: inline-block;
            padding: 1px 5px;
            background-color: #eaf1f8;
            border: 1px solid #c7dcef;
            border-radius: 3px;
            font-family: Courier, monospace;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #4679a6;
        }
        .producto__nombre {
            margin-top: 0.055in;
            font-size: 12.5px;
            line-height: 1.3;
            font-weight: 700;
            color: #3f3f46;
        }

        /* Cada negocio y cada bloque de 6 productos vive en su propia hoja. */
        .hoja { page-break-after: always; }
        .hoja--ultima { page-break-after: auto; }

        .pie {
            margin-top: 0.12in;
            padding-top: 0.06in;
            border-top: 1px solid #e4e6ea;
            font-size: 8px;
            color: #77777d;
            text-align: center;
        }
    </style>
</head>
<body>

<?php
$pagina = 0;
$totalSecciones = count($secciones);
$hayProductos = false;

foreach ($secciones as $indiceSeccion => $seccion) :
    $productos = $seccion['productos'];
    if (empty($productos)) {
        continue;
    }

    $hayProductos = true;
    $contacto = $contactoNegocio((object) $seccion);

    $logo = \App\Imagenes::logoPdfHtml($seccion['logo'], (string) $seccion['nombre'], 0.9);
    $lotes = array_chunk($productos, 6);

    foreach ($lotes as $numeroLote => $lote) :
        $pagina++;
        $primera = $numeroLote === 0;
        $ultimaHoja = $indiceSeccion === $totalSecciones - 1 && $numeroLote === count($lotes) - 1;
        ?>
        <div class="hoja<?= $ultimaHoja ? ' hoja--ultima' : '' ?>">
            <?php if ($primera) : ?>
                <table class="portada">
                    <tr>
                        <td class="portada__logo">
                            <div class="portada__logo-caja">
                                <?php if ($logo !== '') : ?>
                                    <?= $logo ?>
                                <?php else : ?>
                                    <strong style="font-size:14px;color:#4679a6"><?= escaparValores($seccion['nombre']) ?></strong>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <div class="portada__etiqueta">Catálogo para distribuidores</div>
                            <h1 class="portada__titulo">Catálogo de productos</h1>
                            <div class="portada__negocio"><?= escaparValores($seccion['nombre']) ?></div>
                            <?php if ($contacto) : ?>
                                <div class="portada__contacto"><?= escaparValores(implode(' · ', $contacto)) ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="portada__fecha">
                            Exportado el<br>
                            <strong><?= escaparValores($fecha) ?></strong>
                        </td>
                    </tr>
                </table>
            <?php else : ?>
                <table class="cabecera-mini">
                    <tr>
                        <td>
                            <div class="cabecera-mini__marca"><?= escaparValores($seccion['nombre']) ?></div>
                            <div class="cabecera-mini__sub">Catálogo de productos para distribuidores</div>
                        </td>
                        <td class="cabecera-mini__derecha">
                            <?= escaparValores($fecha) ?>
                        </td>
                    </tr>
                </table>
            <?php endif; ?>

            <table class="rejilla">
                <tbody>
                    <?php foreach (array_chunk($lote, 2) as $fila) : ?>
                        <tr>
                            <?php foreach ($fila as $producto) :
                                $imagen = $imagenBase64($producto['imagen'] !== '' ? $producto['imagen'] : null);
                                ?>
                                <td class="celda">
                                    <table class="producto">
                                        <tr>
                                            <td class="producto__foto">
                                                <?php if ($imagen !== '') : ?>
                                                    <img src="<?= $imagen ?>" alt="<?= escaparValores($producto['nombre']) ?>">
                                                <?php else : ?>
                                                    <span class="producto__sin-foto">Sin imagen</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="producto__datos">
                                                <span class="producto__codigo"><?= escaparValores($producto['sku'] !== '' ? $producto['sku'] : 'SIN CÓDIGO') ?></span>
                                                <div class="producto__nombre"><?= escaparValores($producto['nombre']) ?></div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            <?php endforeach; ?>
                            <?php if (count($fila) === 1) : ?>
                                <td class="celda"></td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="pie">
                <?= escaparValores($seccion['nombre']) ?> · Catálogo de productos para distribuidores · Página <?= $pagina ?>
            </div>
        </div>
        <?php
    endforeach;
endforeach;
?>

<?php if (!$hayProductos) : ?>
    <table class="portada">
        <tr>
            <td>
                <div class="portada__etiqueta">Catálogo para distribuidores</div>
                <h1 class="portada__titulo">Catálogo de productos</h1>
                <p class="portada__contacto">Todavía no hay productos activos asignados a los negocios.</p>
            </td>
        </tr>
    </table>
<?php endif; ?>

</body>
</html>
