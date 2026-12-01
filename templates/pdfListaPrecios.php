<?php
/**
 * templates/pdfListaPrecios.php — Lista de precios de UN negocio.
 *
 * Documento en carta vertical con tarjetas de producto: imagen, código,
 * nombre, unidad y precio de lista. Todos los importes son de lista y NO
 * incluyen IVA (16%); el aviso se repite arriba y al pie.
 *
 * dompdf sólo entiende un subconjunto de CSS: por eso se usan tablas para
 * maquetar y las imágenes se insertan en base64 (nunca sale a Internet).
 *
 * Variables esperadas:
 *   $negocio   — objeto App\Empresas del negocio seleccionado.
 *   $productos — productos activos (sku, nombre, categoria, unidad, precio, imagen).
 *   $fecha     — fecha de exportación en formato legible (dd/mm/aaaa).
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

/** Imagen en base64 lista para src="", o '' si no hay archivo. */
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

/** Miniatura 300×300 ya convertida a base64; si no existe, usa la foto completa. */
$miniaturaBase64 = static function (?string $archivo) use ($imagenBase64): string {
    $archivo = trim((string) $archivo);
    if ($archivo === '') {
        return '';
    }

    $mini = preg_replace('/\.([a-z0-9]+)$/i', '_mini.$1', $archivo);
    $datos = $mini !== null ? $imagenBase64($mini) : '';

    return $datos !== '' ? $datos : $imagenBase64($archivo);
};

/** Agrupa los productos por categoría conservando el orden recibido. */
$categorias = [];
foreach ($productos as $producto) {
    $categoria = trim((string) ($producto['categoria'] ?? ''));
    $clave = $categoria !== '' ? $categoria : 'Otros productos';

    if (!isset($categorias[$clave])) {
        $categorias[$clave] = [];
    }
    $categorias[$clave][] = $producto;
}

$contacto = array_filter([
    trim((string) ($negocio->rfc ?? '')) !== '' ? 'RFC ' . trim((string) $negocio->rfc) : '',
    trim((string) ($negocio->telefono ?? '')) !== '' ? 'Tel. ' . trim((string) $negocio->telefono) : '',
    trim((string) ($negocio->email ?? '')),
]);

$direccion = array_filter([
    trim((string) ($negocio->direccion ?? '')),
    trim((string) ($negocio->ciudad ?? '')),
    trim((string) ($negocio->estado ?? '')),
    trim((string) ($negocio->cp ?? '')),
]);
if ($direccion) {
    $contacto[] = implode(', ', $direccion);
}

$logo = \App\Imagenes::logoPdfHtml($negocio->logo, (string) $negocio->nombre, 0.9);
$leyendaIva = 'Todos los precios son de lista, en pesos mexicanos (MXN), y NO incluyen IVA (16%).';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Lista de precios · <?= escaparValores($negocio->nombre) ?></title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 1.2rem;
            font-family: Helvetica, Arial, sans-serif;
            font-size: 10px;
            line-height: 1.4;
            color: #3f3f46;
        }

        p { margin: 0; }

        table.cabecera {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px solid #4679a6;
            margin-bottom: 0.55rem;
        }
        table.cabecera td {
            vertical-align: bottom;
            padding: 0 0 0.45rem;
        }
        .cabecera__logo { width: 2.1rem; }
        .cabecera__logo img { display: block; }
        .cabecera__marca {
            font-size: 13px;
            font-weight: 700;
            color: #4679a6;
        }
        .cabecera__contacto {
            margin-top: 0.12rem;
            font-size: 8.5px;
            color: #6b6b70;
            line-height: 1.5;
        }
        .cabecera__derecha { text-align: right; }
        .cabecera__etiqueta {
            display: inline-block;
            padding: 0.18rem 0.42rem;
            background-color: #eaf1f8;
            border: 1px solid #c7dcef;
            border-radius: 3px;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #4679a6;
        }
        h1 {
            margin: 0.2rem 0 0.12rem;
            font-size: 22px;
            line-height: 1.05;
            color: #38648c;
        }
        .cabecera__fecha { font-size: 8.5px; color: #6b6b70; }

        .aviso-iva {
            margin-bottom: 0.6rem;
            padding: 0.42rem 0.55rem;
            background-color: #fff8e6;
            border: 1px solid #f0dfae;
            border-radius: 3px;
            font-size: 9px;
            font-weight: 700;
            color: #7a6115;
            text-align: center;
        }

        .categoria { margin-bottom: 0.55rem; }
        table.categoria__titulo {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0.22rem;
            border-bottom: 1px solid #c7dcef;
            page-break-after: avoid;
        }
        table.categoria__titulo td {
            padding: 0 0 0.16rem;
            vertical-align: bottom;
        }
        .categoria__nombre {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #4679a6;
        }
        .categoria__cuenta {
            text-align: right;
            font-size: 8px;
            color: #6b6b70;
        }

        table.rejilla { width: 100%; border-collapse: collapse; }
        table.rejilla td.celda {
            width: 50%;
            padding: 0.1rem;
            vertical-align: top;
            page-break-inside: avoid;
        }
        table.producto {
            width: 100%;
            border-collapse: collapse;
            background-color: #fbfcfd;
            border: 1px solid #e1e8ef;
            border-radius: 4px;
        }
        table.producto td { vertical-align: top; }
        .producto__foto {
            padding: 0.13rem;
            background-color: #ffffff;
            border-right: 1px solid #edf1f5;
            text-align: center;
        }
        .producto__foto img {
            display: block;
            width: 3.9rem;
            height: 3.9rem;
            margin: 0 auto;
        }
        .producto__sin-foto {
            display: block;
            width: 3.9rem;
            height: 3.9rem;
            line-height: 3.9rem;
            margin: 0 auto;
            background-color: #f2f5f8;
            border: 1px dashed #c7dcef;
            color: #9aa8b5;
            font-size: 8px;
            text-align: center;
        }
        .producto__datos { padding: 0.14rem 0.2rem 0.14rem 0.26rem; }
        .producto__codigo {
            display: inline-block;
            padding: 0 3px;
            background-color: #eaf1f8;
            border: 1px solid #c7dcef;
            border-radius: 2px;
            font-family: Courier, monospace;
            font-size: 7.5px;
            font-weight: 700;
            color: #4679a6;
        }
        .producto__nombre {
            margin-top: 0.12rem;
            font-size: 9.4px;
            line-height: 1.3;
            font-weight: 700;
            color: #3f3f46;
        }
        .producto__unidad {
            margin-top: 0.08rem;
            font-size: 7.5px;
            color: #6b6b70;
        }
        .producto__precio {
            margin-top: 0.12rem;
            font-size: 13.5px;
            line-height: 1.15;
            font-weight: 700;
            color: #38648c;
        }
        .producto__iva {
            display: inline-block;
            margin-left: 0.12rem;
            padding: 0 3px;
            background-color: #fff8e6;
            border: 1px solid #f0dfae;
            border-radius: 2px;
            font-size: 7px;
            font-weight: 700;
            color: #7a6115;
            vertical-align: middle;
        }

        .sin-productos {
            padding: 0.7rem;
            border: 1px dashed #e1e8ef;
            font-size: 9px;
            color: #64646a;
            text-align: center;
        }

        .pie {
            margin-top: 0.7rem;
            padding-top: 0.3rem;
            border-top: 1px solid #e4e6ea;
            font-size: 8px;
            color: #77777d;
            text-align: center;
            line-height: 1.5;
        }
        .pie strong { color: #7a6115; }
    </style>
</head>
<body>

<table class="cabecera">
    <tr>
        <td class="cabecera__logo">
            <?php if ($logo !== '') : ?>
                <?= $logo ?>
            <?php endif; ?>
        </td>
        <td>
            <div class="cabecera__marca"><?= escaparValores($negocio->nombre) ?></div>
            <?php if ($contacto) : ?>
                <div class="cabecera__contacto"><?= escaparValores(implode(' · ', $contacto)) ?></div>
            <?php endif; ?>
        </td>
        <td class="cabecera__derecha">
            <span class="cabecera__etiqueta">Precios de lista</span>
            <h1>Lista de precios</h1>
            <div class="cabecera__fecha">Vigente al <?= escaparValores($fecha) ?></div>
        </td>
    </tr>
</table>

<div class="aviso-iva"><?= escaparValores($leyendaIva) ?></div>

<?php if (empty($productos)) : ?>
    <p class="sin-productos">Este negocio no tiene productos activos asignados.</p>
<?php else : ?>
    <?php foreach ($categorias as $categoria => $productosCategoria) : ?>
        <div class="categoria">
            <table class="categoria__titulo">
                <tr>
                    <td class="categoria__nombre"><?= escaparValores($categoria) ?></td>
                    <td class="categoria__cuenta">
                        <?= count($productosCategoria) ?> <?= count($productosCategoria) === 1 ? 'producto' : 'productos' ?>
                    </td>
                </tr>
            </table>

            <table class="rejilla">
                <tbody>
                    <?php foreach (array_chunk($productosCategoria, 2) as $fila) : ?>
                        <tr>
                            <?php foreach ($fila as $producto) :
                                $imagen = $miniaturaBase64($producto['imagen'] !== '' ? $producto['imagen'] : null);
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
                                            <td class="producto__datos">
                                                <span class="producto__codigo"><?= escaparValores($producto['sku'] !== '' ? $producto['sku'] : 'SIN CÓDIGO') ?></span>
                                                <div class="producto__nombre"><?= escaparValores($producto['nombre']) ?></div>
                                                <?php if (trim((string) $producto['unidad']) !== '') : ?>
                                                    <div class="producto__unidad">Precio por <?= escaparValores($producto['unidad']) ?></div>
                                                <?php endif; ?>
                                                <div class="producto__precio">
                                                    <?= formatoMoneda($producto['precio']) ?>
                                                    <span class="producto__iva">+ IVA</span>
                                                </div>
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
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<div class="pie">
    <strong><?= escaparValores($leyendaIva) ?></strong><br>
    Lista generada el <?= escaparValores($fecha) ?> · Acero 360
</div>

</body>
</html>
