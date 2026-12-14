<?php
/**
 * templates/pdfListaPrecios.php — Lista de precios de UN negocio.
 *
 * Documento en tabloide vertical (11 × 17 in) con tres hojas (dos si el
 * negocio no tiene portal configurado):
 *
 *   1. La lista: todos los productos activos con foto, código, categoría,
 *      nombre, unidad y precio de lista. Los importes NO incluyen IVA (16%).
 *   2. Condiciones comerciales y de entrega: precios + IVA, ventas de
 *      contado, compra mínima por zona para distribuidores y pedidos de
 *      registros o tapas metálicas con medidas fuera de catálogo.
 *   3. El portal: una hoja oscura con la dirección del portal del negocio,
 *      un QR y los pasos para solicitar acceso. Soluciones en Acero permite
 *      hacer pedidos; Canastillas de la Baja sólo consulta pedidos.
 *
 * dompdf sólo entiende un subconjunto de CSS: se maqueta con tablas, colores
 * sólidos y fuentes incrustadas. Las imágenes y el QR se insertan en base64
 * para que el PDF no dependa de Internet.
 *
 * Variables esperadas:
 *   $negocio   — objeto App\Empresas del negocio seleccionado.
 *   $productos — productos activos (sku, nombre, categoria, unidad, precio, imagen).
 *   $portal    — datos de App\Portales::paraEmpresa($negocio), o null.
 *   $fecha     — fecha de exportación en formato legible (dd/mm/aaaa).
 */

/** Ruta absoluta de un archivo de public/image, o '' si no existe. */
$archivoAbsoluto = static function (?string $archivo): string {
    $archivo = trim((string) $archivo);
    if ($archivo === '' || strpos($archivo, '..') !== false) {
        return '';
    }

    $ruta = dirname(__DIR__) . '/public/image/' . $archivo;
    return is_file($ruta) ? $ruta : '';
};

/** Imagen completa en base64, o '' si no existe. */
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

/** Archivo SVG (QR) en base64. */
$svgBase64 = static function (?string $ruta): string {
    if ($ruta === null || $ruta === '' || !is_file($ruta)) {
        return '';
    }

    $datos = file_get_contents($ruta);
    if ($datos === false) {
        return '';
    }

    return 'data:image/svg+xml;base64,' . base64_encode($datos);
};

/** Contacto del negocio en una sola línea. */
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

$logo        = \App\Imagenes::logoPdfHtml($negocio->logo, (string) $negocio->nombre, 0.9);
$leyendaIva  = 'Todos los precios son de lista, en pesos mexicanos (MXN), y NO incluyen IVA (16%).';
$qr          = $svgBase64(\App\Portales::qrRuta($portal));
$total       = count($productos);
$unaColumna  = $total <= 6;
$mitad       = (int) ceil($total / 2);
$columnas    = $unaColumna
    ? [$productos]
    : [array_slice($productos, 0, $mitad), array_slice($productos, $mitad)];
if (!$unaColumna && count($columnas[1]) < count($columnas[0])) {
    $columnas[1][] = ['__relleno' => true];
}
$claseFila   = $total <= 3 ? ' precio--grande' : ($unaColumna ? ' precio--una' : '');
if ($total >= 15) {
    $claseFila .= ' precio--compacto precio--ultra';
} elseif ($total >= 14) {
    $claseFila .= ' precio--compacto';
}
$hayPortal   = is_array($portal);
$esPedidos   = $hayPortal && ($portal['modo'] ?? '') === 'pedidos';

/** Condiciones comerciales impresas al final de la lista de precios. */
$zonasDistribuidores = [
    ['zona' => 'Taller Camino Real', 'minimo' => '10'],
    ['zona' => 'Zona urbana de La Paz', 'minimo' => '15'],
    ['zona' => 'Todos Santos, Pescadero, El Sargento y Los Barriles', 'minimo' => '25'],
    ['zona' => 'Cabo San Lucas y San José del Cabo', 'minimo' => '50'],
    ['zona' => 'Ciudad Constitución', 'minimo' => '100'],
    ['zona' => 'Loreto', 'minimo' => '150'],
];
$paginaCondiciones = '02';
$paginaPortal      = '03';

/** Pinta una fila de producto. */
$filaProducto = static function (array $producto, string $claseFila = '') use ($miniaturaBase64): string {
    $imagen = $miniaturaBase64($producto['imagen'] !== '' ? $producto['imagen'] : null);
    $sku    = trim((string) ($producto['sku'] ?? '')) !== '' ? (string) $producto['sku'] : 'SIN CÓDIGO';
    $unidad = trim((string) ($producto['unidad'] ?? ''));

    $html  = '<table class="precio' . $claseFila . '">';
    $html .= '<tr>';
    $html .= '<td class="precio__foto">';
    if ($imagen !== '') {
        $html .= '<img src="' . $imagen . '" alt="' . escaparValores($producto['nombre']) . '">';
    } else {
        $html .= '<span class="precio__sin-foto">Sin imagen</span>';
    }
    $html .= '</td>';
    $html .= '<td class="precio__datos">';
    $html .= '<div class="precio__categoria">' . escaparValores((string) ($producto['categoria'] ?? 'Otros productos')) . '</div>';
    $html .= '<div class="precio__sku">' . escaparValores($sku) . '</div>';
    $html .= '<div class="precio__nombre">' . escaparValores($producto['nombre']) . '</div>';
    if ($unidad !== '') {
        $html .= '<div class="precio__unidad">Precio por ' . escaparValores($unidad) . '</div>';
    }
    $html .= '</td>';
    $html .= '<td class="precio__importe">';
    $html .= '<div class="precio__etiqueta">Precio de lista</div>';
    $html .= '<div class="precio__monto">' . formatoMoneda($producto['precio']) . '</div>';
    $html .= '<div class="precio__iva">+ IVA 16%</div>';
    $html .= '</td>';
    $html .= '</tr></table>';

    return $html;
};
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Lista de precios · <?= escaparValores($negocio->nombre) ?></title>
    <style>
        @font-face {
            font-family: 'Barlow Condensed';
            font-style: normal;
            font-weight: 600;
            src: url('/fonts/BarlowCondensed-SemiBold.ttf') format('truetype');
        }
        @font-face {
            font-family: 'Barlow Condensed';
            font-style: normal;
            font-weight: 700;
            src: url('/fonts/BarlowCondensed-Bold.ttf') format('truetype');
        }
        @font-face {
            font-family: 'Inter';
            font-style: normal;
            font-weight: 400;
            src: url('/fonts/Inter-Regular.ttf') format('truetype');
        }
        @font-face {
            font-family: 'Inter';
            font-style: normal;
            font-weight: 600;
            src: url('/fonts/Inter-SemiBold.ttf') format('truetype');
        }

        @page { margin: 0; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 0;
            background-color: #f4f5f7;
            color: #1b1f24;
            font-family: 'Inter', Helvetica, Arial, sans-serif;
            font-size: 8pt;
            line-height: 1.35;
        }
        p { margin: 0; }
        table { border-collapse: collapse; }

        .hoja { page-break-after: always; }
        .hoja--ultima { page-break-after: auto; }

        /* Franja superior. */
        table.barra-superior { width: 100%; height: 5px; }
        table.barra-superior td { height: 5px; padding: 0; }
        .barra-naranja { width: 32%; background-color: #f37736; }
        .barra-azul { width: 68%; background-color: #124d84; }

        /* Cabecera de la lista. */
        table.cabecera { width: 100%; background-color: #0f1114; }
        table.cabecera td { vertical-align: middle; padding: 0.18in 0.28in; }
        .cabecera__logo { width: 3.05in; }
        .logo-caja {
            display: inline-block;
            padding: 0.08in 0.12in;
            background-color: #ffffff;
            border-radius: 4px;
        }
        .logo-caja img { display: block; }
        .cabecera__marca {
            margin-top: 0.05in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 8.5pt;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #a2abb6;
        }
        .cabecera__etiqueta {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 8pt;
            font-weight: 600;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: #f37736;
        }
        .cabecera__titulo {
            margin: 0.02in 0 0.03in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 29pt;
            font-weight: 700;
            line-height: 0.95;
            text-transform: uppercase;
            color: #ffffff;
        }
        .cabecera__negocio {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 13.5pt;
            font-weight: 600;
            line-height: 1.05;
            text-transform: uppercase;
            color: #f37736;
        }
        .cabecera__contacto {
            margin-top: 0.03in;
            font-size: 6.8pt;
            line-height: 1.45;
            color: #a2abb6;
        }
        .cabecera__derecha { width: 1.9in; text-align: right; }
        .cabecera__iva {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 42pt;
            font-weight: 700;
            line-height: 0.85;
            color: #f37736;
        }
        .cabecera__iva-label {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 8pt;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: #ffffff;
        }
        .cabecera__fecha {
            margin-top: 0.07in;
            font-size: 6.8pt;
            color: #a2abb6;
        }
        .cabecera__nota {
            margin-top: 0.03in;
            font-size: 6.6pt;
            color: #d7dde4;
        }
        .linea-naranja { height: 4px; background-color: #f37736; }

        /* Franja de líneas incluidas. */
        table.lineas {
            width: 100%;
            background-color: #eef1f5;
            border-bottom: 1px solid #d9dee5;
        }
        table.lineas td { padding: 0.06in 0.28in; vertical-align: middle; }
        .lineas__etiqueta {
            width: 1.05in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 6.6pt;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #f37736;
        }
        .lineas__texto { font-size: 7pt; color: #3f464f; }

        /* Cuerpo de la lista: una columna para listas pequeñas, dos para el resto. */
        .contenido { padding: 0.14in 0.2in 0; height: 13.55in; }
        table.columnas { width: 100%; }
        table.columnas > tbody > tr > td.columna {
            width: 50%;
            padding: 0.05in;
            vertical-align: top;
        }
        table.columnas--una > tbody > tr > td.columna { width: 100%; }
        table.precio {
            width: 100%;
            height: 1.8in;
            margin-bottom: 0.09in;
            background-color: #ffffff;
            border: 1px solid #d9dee5;
        }
        table.precio--una { height: 2.15in; }
        table.precio--grande { height: 3.2in; }
        table.precio--compacto { height: 1.6in; }
        table.precio--ultra { height: 1.45in; }
        table.precio--ultra .precio__nombre { font-size: 9.4pt; }
        table.precio--ultra .precio__categoria { font-size: 5.6pt; }
        table.precio--compacto td.precio__datos { padding: 0.055in 0.09in; }
        table.precio--compacto td.precio__foto { padding: 0.055in; }
        table.precio--compacto .precio__nombre { font-size: 10.2pt; line-height: 1; }
        table.precio--compacto .precio__categoria { font-size: 5.9pt; }
        table.precio--compacto .precio__sku { font-size: 8.5pt; }
        table.precio--compacto .precio__unidad { display: none; }
        table.precio--compacto .precio__monto { font-size: 17pt; }
        table.precio--compacto .precio__iva { margin-top: 0.025in; }
        table.precio--cta {
            background-color: #124d84;
            border-color: #124d84;
        }
        table.precio--cta td { padding: 0.16in 0.18in; vertical-align: middle; }
        .precio-cta__etiqueta {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 6.5pt;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #ffb27a;
        }
        .precio-cta__titulo {
            margin-top: 0.05in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 18pt;
            font-weight: 700;
            line-height: 0.95;
            text-transform: uppercase;
            color: #ffffff;
        }
        .precio-cta__texto { margin-top: 0.06in; font-size: 7.5pt; line-height: 1.45; color: #d7dde4; }
        .precio-cta__dato {
            margin-top: 0.08in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 10pt;
            font-weight: 700;
            color: #ffffff;
        }
        table.precio td { vertical-align: middle; padding: 0.08in; }
        td.precio__foto {
            width: 1.32in;
            background-color: #e9edf2;
            text-align: center;
        }
        .precio__foto img {
            display: block;
            width: 1.16in;
            height: 1.16in;
            margin: 0 auto;
        }
        .precio__sin-foto {
            display: block;
            width: 1.16in;
            height: 1.16in;
            line-height: 1.16in;
            margin: 0 auto;
            background-color: #f6f7f9;
            border: 1px dashed #b9c2cc;
            color: #8a949f;
            font-size: 6.5pt;
            text-align: center;
        }
        table.precio--una td.precio__foto { width: 1.6in; }
        table.precio--una .precio__foto img {
            width: 1.45in;
            height: 1.45in;
        }
        table.precio--una .precio__sin-foto {
            width: 1.45in;
            height: 1.45in;
            line-height: 1.45in;
        }
        table.precio--grande td.precio__foto { width: 2.45in; }
        table.precio--grande .precio__foto img {
            width: 2.2in;
            height: 2.2in;
        }
        table.precio--grande .precio__sin-foto {
            width: 2.2in;
            height: 2.2in;
            line-height: 2.2in;
        }
        table.precio--grande .precio__nombre { font-size: 14pt; }
        table.precio--grande .precio__monto { font-size: 22pt; }
        td.precio__datos { padding: 0.08in 0.1in; }
        .precio__categoria {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 6.2pt;
            font-weight: 600;
            letter-spacing: 0.13em;
            text-transform: uppercase;
            color: #f37736;
        }
        .precio__sku {
            display: inline-block;
            margin-top: 0.035in;
            padding: 0.02in 0.07in;
            background-color: #0f1114;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 10pt;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: #ff9a3c;
        }
        .precio__nombre {
            margin-top: 0.035in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 11pt;
            font-weight: 600;
            line-height: 1.02;
            text-transform: uppercase;
            color: #15191e;
        }
        .precio__unidad { margin-top: 0.035in; font-size: 6.5pt; color: #6b7480; }
        td.precio__importe {
            width: 1.45in;
            padding-left: 0.02in;
            padding-right: 0.13in;
            text-align: right;
        }
        .precio__etiqueta {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 5.8pt;
            font-weight: 600;
            letter-spacing: 0.13em;
            text-transform: uppercase;
            color: #6b7480;
        }
        .precio__monto {
            margin-top: 0.02in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 19pt;
            font-weight: 700;
            line-height: 1;
            color: #124d84;
        }
        .precio__iva {
            display: inline-block;
            margin-top: 0.04in;
            padding: 0.015in 0.05in;
            background-color: #fff3e8;
            border: 1px solid #f4c9a8;
            font-size: 5.8pt;
            font-weight: 600;
            color: #a84e16;
        }

        /* Bloque de condiciones para listas pequeñas. */
        table.condiciones {
            width: 100%;
            margin-top: 0.1in;
            background-color: #ffffff;
            border: 1px solid #d9dee5;
        }
        table.condiciones td { padding: 0.12in 0.16in; vertical-align: top; }
        .condiciones__titulo {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 8pt;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #f37736;
        }
        .condiciones__texto { margin-top: 0.04in; font-size: 7pt; line-height: 1.45; color: #3f464f; }

        /* Banda de cierre para listas de 1 a 3 productos. */
        table.cta-banda {
            width: 100%;
            height: 2.0in;
            margin-top: 0.12in;
        }
        table.cta-banda td { padding: 0.24in 0.3in; vertical-align: middle; }
        td.cta-banda__portal { width: 55%; background-color: #124d84; }
        td.cta-banda__whatsapp { width: 45%; background-color: #0f1114; }
        .cta-banda__etiqueta {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 8pt;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #ffb27a;
        }
        .cta-banda__titulo {
            margin-top: 0.06in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 24pt;
            font-weight: 700;
            line-height: 0.95;
            text-transform: uppercase;
            color: #ffffff;
        }
        .cta-banda__texto { margin-top: 0.06in; font-size: 8.5pt; color: #d7dde4; }
        .cta-banda__dato {
            margin-top: 0.08in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 14pt;
            font-weight: 700;
            color: #ffffff;
        }

        /* Pie de la lista. */
        table.pie {
            width: 100%;
            background-color: #0f1114;
            border-top: 4px solid #f37736;
        }
        table.pie td { padding: 0.12in 0.28in; vertical-align: middle; }
        .pie__marca {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 9pt;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #ffffff;
        }
        .pie__contacto { font-size: 6.3pt; color: #a2abb6; }
        .pie__centro { text-align: center; }
        .pie__aviso {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 6.6pt;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #ff9a3c;
        }
        .pie__acceso { font-size: 6.3pt; color: #a2abb6; }
        .pie__pagina {
            text-align: right;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 10pt;
            font-weight: 700;
            text-transform: uppercase;
            color: #f37736;
        }

        /* Hoja del portal. */
        table.portal {
            width: 100%;
            height: 16.95in;
            background-color: #0f1114;
        }
        table.portal td.portal__pad {
            height: 15.3in;
            padding: 0.45in 0.42in 0;
            vertical-align: middle;
        }
        table.portal td.portal__pie {
            height: 0.55in;
            padding: 0 0.42in 0.2in;
            vertical-align: bottom;
        }
        table.portal-cabecera { width: 100%; }
        table.portal-cabecera td { vertical-align: middle; }
        .portal__logo { width: 4.1in; }
        .portal__logo-caja {
            display: inline-block;
            padding: 0.09in 0.14in;
            background-color: #ffffff;
            border-radius: 4px;
        }
        .portal__logo-caja img { display: block; }
        .portal__etiqueta {
            text-align: right;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 9pt;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #ff9a3c;
        }
        .portal__subetiqueta {
            margin-top: 0.04in;
            text-align: right;
            font-size: 6.5pt;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #a2abb6;
        }
        .portal__separador {
            height: 4px;
            margin: 0.26in 0 0.42in;
            background-color: #f37736;
        }
        .portal__titulo {
            margin: 0;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 78pt;
            font-weight: 700;
            line-height: 0.87;
            text-transform: uppercase;
            color: #ffffff;
        }
        .portal__titulo .naranja { color: #f37736; }
        .portal__subtitulo {
            max-width: 8.4in;
            margin-top: 0.2in;
            font-size: 14pt;
            line-height: 1.35;
            color: #c9d0d8;
        }

        /* Tarjeta blanca con URL y QR. */
        table.url {
            width: 100%;
            margin-top: 0.42in;
            background-color: #ffffff;
            border-radius: 4px;
        }
        table.url td { padding: 0.3in 0.3in; vertical-align: middle; }
        .url__etiqueta {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 7pt;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #124d84;
        }
        .url__texto {
            margin-top: 0.05in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 24pt;
            font-weight: 700;
            line-height: 1;
            color: #0f1114;
        }
        .url__nota { margin-top: 0.06in; font-size: 7.2pt; color: #5b6570; }
        .url__qr {
            width: 2.05in;
            text-align: center;
        }
        .url__qr img {
            display: block;
            width: 1.8in;
            height: 1.8in;
            margin: 0 auto;
        }
        .url__qr-texto {
            margin-top: 0.04in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 6.8pt;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #0f1114;
        }

        /* Pasos. */
        table.beneficios {
            width: 100%;
            margin-top: 0.24in;
            border-top: 1px solid #2c333b;
            border-bottom: 1px solid #2c333b;
        }
        table.beneficios td {
            padding: 0.12in 0.1in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 8.5pt;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #c9d0d8;
        }
        .beneficios__marca { color: #f37736; font-size: 11pt; font-weight: 700; }
        table.pasos { width: 100%; margin-top: 0.36in; }
        table.pasos td.paso {
            width: 33.333%;
            padding: 0.18in 0.18in;
            vertical-align: top;
            background-color: #15191e;
            border: 1px solid #2c333b;
        }
        .paso__numero {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 30pt;
            font-weight: 700;
            line-height: 0.85;
            color: #f37736;
        }
        .paso__titulo {
            margin-top: 0.06in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 13.5pt;
            font-weight: 700;
            line-height: 0.98;
            text-transform: uppercase;
            color: #ffffff;
        }
        .paso__texto {
            margin-top: 0.06in;
            font-size: 7.4pt;
            line-height: 1.5;
            color: #a2abb6;
        }

        /* Nota de Canastillas. */
        table.nota {
            width: 100%;
            margin-top: 0.22in;
            background-color: #124d84;
        }
        table.nota td { padding: 0.12in 0.18in; vertical-align: middle; }
        .nota__titulo {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 8pt;
            font-weight: 700;
            letter-spacing: 0.13em;
            text-transform: uppercase;
            color: #ffb27a;
        }
        .nota__texto { margin-top: 0.02in; font-size: 8pt; color: #ffffff; }

        /* Franja de acceso. */
        table.acceso {
            width: 100%;
            margin-top: 0.36in;
            background-color: #f37736;
        }
        table.acceso td { padding: 0.22in 0.24in; vertical-align: middle; }
        .acceso__titulo {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 21pt;
            font-weight: 700;
            line-height: 1;
            text-transform: uppercase;
            color: #0f1114;
        }
        .acceso__texto { margin-top: 0.03in; font-size: 7.5pt; color: #2b1a10; }
        .acceso__telefono {
            text-align: right;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 28pt;
            font-weight: 700;
            line-height: 1;
            color: #0f1114;
        }
        .acceso__telefono-label {
            text-align: right;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 6.8pt;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #2b1a10;
        }

        /* Líneas disponibles en el portal. */
        table.portal-lineas {
            width: 100%;
            margin-top: 0.28in;
            background-color: #15191e;
            border-left: 4px solid #f37736;
        }
        table.portal-lineas td { padding: 0.09in 0.14in; vertical-align: middle; }
        .portal-lineas__etiqueta {
            width: 1.5in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 7pt;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #ff9a3c;
        }
        .portal-lineas__texto { font-size: 8pt; color: #c9d0d8; }

        /* Pie del portal. */
        table.portal-pie { width: 100%; margin-top: 0.28in; border-top: 1px solid #2c333b; }
        table.portal-pie td { padding-top: 0.12in; vertical-align: top; }
        .portal-pie__texto { font-size: 6.5pt; color: #a2abb6; }
        .portal-pie__pagina {
            text-align: right;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 9pt;
            font-weight: 700;
            text-transform: uppercase;
            color: #f37736;
        }

        /* Hoja de condiciones comerciales y de entrega. */
        table.cond-banda {
            width: 100%;
            background-color: #eef1f5;
            border-bottom: 1px solid #d9dee5;
        }
        table.cond-banda td { padding: 0.06in 0.28in; vertical-align: middle; }
        .cond-banda__etiqueta {
            width: 1.55in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 6.6pt;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #f37736;
        }
        .cond-banda__texto { font-size: 7pt; color: #3f464f; }
        .condiciones-contenido { padding: 0.22in 0.28in 0; height: 13.55in; }

        table.cond-doble { width: 100%; margin-bottom: 0.28in; }
        td.cond-card {
            width: 49%;
            height: 2.45in;
            vertical-align: top;
            padding: 0;
            background-color: #ffffff;
            border: 1px solid #d9dee5;
            border-top: 4px solid #f37736;
        }
        td.cond-card--pago { border-top-color: #124d84; }
        td.cond-doble__hueco { width: 2%; padding: 0; border: 0; background-color: transparent; }
        table.cond-card__rejilla { width: 100%; }
        table.cond-card__rejilla td.cond-card__lado {
            width: 0.95in;
            padding: 0.27in 0.06in 0.27in 0.2in;
            vertical-align: top;
        }
        table.cond-card__rejilla td.cond-card__cuerpo {
            padding: 0.27in 0.22in 0.27in 0.08in;
            vertical-align: top;
        }
        .cond-card__numero {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 46pt;
            font-weight: 700;
            line-height: 0.85;
            color: #f37736;
        }
        .cond-card--pago .cond-card__numero { color: #124d84; }
        .cond-card__etiqueta {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 8pt;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: #124d84;
        }
        .cond-card__titulo {
            margin-top: 0.09in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 22pt;
            font-weight: 700;
            line-height: 0.98;
            text-transform: uppercase;
            color: #15191e;
        }
        .cond-card__texto {
            margin-top: 0.1in;
            font-size: 11pt;
            line-height: 1.45;
            color: #3f464f;
        }

        table.cond-seccion {
            width: 100%;
            margin-top: 0.28in;
            background-color: #ffffff;
            border: 1px solid #d9dee5;
        }
        table.cond-seccion td.cond-seccion__numero {
            width: 0.95in;
            padding: 0.3in 0.08in 0.3in 0.22in;
            vertical-align: top;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 46pt;
            font-weight: 700;
            line-height: 0.85;
            color: #f37736;
        }
        table.cond-seccion td.cond-seccion__cuerpo {
            padding: 0.3in 0.26in 0.32in 0.1in;
            vertical-align: top;
        }
        .cond-seccion__titulo {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 22pt;
            font-weight: 700;
            line-height: 1;
            text-transform: uppercase;
            color: #15191e;
        }
        .cond-seccion__texto {
            margin-top: 0.08in;
            font-size: 11pt;
            line-height: 1.45;
            color: #3f464f;
        }
        table.cond-zonas {
            width: 100%;
            margin-top: 0.18in;
            border: 1px solid #d9dee5;
        }
        table.cond-zonas th {
            padding: 0.11in 0.16in;
            background-color: #0f1114;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 8.5pt;
            font-weight: 600;
            letter-spacing: 0.13em;
            text-transform: uppercase;
            text-align: left;
            color: #ffffff;
        }
        table.cond-zonas th.cond-zonas__min { text-align: right; color: #ffb27a; }
        table.cond-zonas td {
            padding: 0.15in 0.16in;
            border-top: 1px solid #e6e9ee;
            font-size: 12pt;
            line-height: 1.25;
            vertical-align: middle;
            color: #1b1f24;
        }
        table.cond-zonas tr.cond-zonas__par td { background-color: #f7f8fa; }
        table.cond-zonas td.cond-zonas__min {
            width: 2.4in;
            text-align: right;
            white-space: nowrap;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 16pt;
            font-weight: 700;
            color: #124d84;
        }
        .cond-zonas__unidad {
            font-family: 'Inter', Helvetica, Arial, sans-serif;
            font-size: 8.5pt;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #6b7480;
        }

        table.cond-seccion--especial {
            background-color: #0f1114;
            border-color: #0f1114;
        }
        table.cond-seccion--especial .cond-seccion__titulo { color: #ffffff; }
        table.cond-seccion--especial .cond-seccion__texto { color: #c9d0d8; }
        table.cond-datos { width: 100%; margin-top: 0.22in; }
        td.cond-datos__celda { width: 33.333%; padding: 0 0.07in; vertical-align: top; }
        td.cond-datos__celda--izq { padding-left: 0; }
        td.cond-datos__celda--der { padding-right: 0; }
        table.cond-dato {
            width: 100%;
            background-color: #15191e;
            border: 1px solid #2c333b;
        }
        table.cond-dato td { padding: 0.2in 0.18in; vertical-align: top; }
        .cond-dato__valor {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 21pt;
            font-weight: 700;
            line-height: 0.95;
            text-transform: uppercase;
            color: #ff9a3c;
        }
        .cond-dato__etiqueta {
            margin-top: 0.06in;
            font-size: 9pt;
            line-height: 1.35;
            color: #a2abb6;
        }
    </style>
</head>
<body>

<?php
$categorias = [];
foreach ($productos as $producto) {
    $categoria = trim((string) ($producto['categoria'] ?? ''));
    if ($categoria !== '' && !in_array($categoria, $categorias, true)) {
        $categorias[] = $categoria;
    }
}
$lineasTexto = implode(' · ', array_slice($categorias, 0, 5));
if (count($categorias) > 5) {
    $lineasTexto .= ' · y más';
}
if ($lineasTexto === '') {
    $lineasTexto = 'Productos para instalación y obra';
}
?>

<div class="hoja">
    <table class="barra-superior">
        <tr>
            <td class="barra-naranja"></td>
            <td class="barra-azul"></td>
        </tr>
    </table>

    <table class="cabecera">
        <tr>
            <td class="cabecera__logo">
                <div class="logo-caja">
                    <?php if ($logo !== '') : ?>
                        <?= $logo ?>
                    <?php else : ?>
                        <strong style="font-size:13px;color:#0f1114"><?= escaparValores($negocio->nombre) ?></strong>
                    <?php endif; ?>
                </div>
                <div class="cabecera__marca"><?= escaparValores($negocio->nombre) ?></div>
            </td>
            <td>
                <div class="cabecera__etiqueta">Precios de lista · <?= $total ?> productos</div>
                <h1 class="cabecera__titulo">Lista de precios</h1>
                <div class="cabecera__negocio"><?= escaparValores($negocio->nombre) ?></div>
                <?php if ($contacto) : ?>
                    <div class="cabecera__contacto"><?= escaparValores(implode(' · ', $contacto)) ?></div>
                <?php endif; ?>
            </td>
            <td class="cabecera__derecha">
                <div class="cabecera__iva">16%</div>
                <div class="cabecera__iva-label">IVA</div>
                <div class="cabecera__fecha">Vigente al <?= escaparValores($fecha) ?></div>
                <div class="cabecera__nota">Precios de lista en MXN<br>No incluyen IVA</div>
            </td>
        </tr>
    </table>
    <div class="linea-naranja"></div>

    <table class="lineas">
        <tr>
            <td class="lineas__etiqueta">Líneas incluidas</td>
            <td class="lineas__texto"><?= escaparValores($lineasTexto) ?></td>
        </tr>
    </table>

    <div class="contenido">
        <?php if (empty($productos)) : ?>
            <p style="padding:0.5in;text-align:center;background:#fff;border:1px dashed #b9c2cc;font-size:10pt;color:#3f464f;">
                Este negocio no tiene productos activos asignados.
            </p>
        <?php else : ?>
            <table class="columnas<?= $unaColumna ? ' columnas--una' : '' ?>">
                <tr>
                    <?php foreach ($columnas as $columna) : ?>
                        <td class="columna">
                            <?php foreach ($columna as $producto) : ?>
                                <?php if (isset($producto['__relleno'])) : ?>
                                    <table class="precio precio--cta">
                                        <tr>
                                            <td>
                                                <?php if ($hayPortal) : ?>
                                                    <div class="precio-cta__etiqueta">Portal de clientes</div>
                                                    <div class="precio-cta__titulo">Solicita tu acceso</div>
                                                    <div class="precio-cta__texto">Consulta precios, existencias y el estado de tus pedidos en línea.</div>
                                                    <div class="precio-cta__dato"><?= escaparValores((string) $portal['url_visible']) ?></div>
                                                <?php else : ?>
                                                    <div class="precio-cta__etiqueta">Atención a distribuidores</div>
                                                    <div class="precio-cta__titulo">¿Necesitas otra medida?</div>
                                                    <div class="precio-cta__texto">Cotiza por WhatsApp y te ayudamos a elegir el producto correcto.</div>
                                                    <div class="precio-cta__dato"><?= escaparValores(trim((string) ($negocio->telefono ?? '')) !== '' ? (string) $negocio->telefono : 'Escríbenos por WhatsApp') ?></div>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    </table>
                                <?php else : ?>
                                    <?= $filaProducto($producto, $claseFila) ?>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
            </table>

            <?php if ($total <= 5) : ?>
                <table class="condiciones">
                    <tr>
                        <td>
                            <div class="condiciones__titulo">Condiciones de envío</div>
                            <div class="condiciones__texto">
                                <?= escaparValores(mb_substr(trim((string) ($negocio->condiciones_envio ?? '')), 0, 260)) ?>
                            </div>
                        </td>
                        <td>
                            <div class="condiciones__titulo">Condiciones de compra</div>
                            <div class="condiciones__texto">
                                <?= escaparValores(mb_substr(trim((string) ($negocio->condiciones_compra ?? '')), 0, 260)) ?>
                            </div>
                        </td>
                    </tr>
                </table>
            <?php endif; ?>

            <?php if ($total <= 3 && $hayPortal) : ?>
                <table class="cta-banda">
                    <tr>
                        <td class="cta-banda__portal">
                            <div class="cta-banda__etiqueta">Portal de clientes</div>
                            <div class="cta-banda__titulo">Solicita tu acceso</div>
                            <div class="cta-banda__texto">Consulta precios, existencias y el estado de tus pedidos en línea.</div>
                            <div class="cta-banda__dato"><?= escaparValores((string) $portal['url_visible']) ?></div>
                        </td>
                        <td class="cta-banda__whatsapp">
                            <div class="cta-banda__etiqueta">Atención a distribuidores</div>
                            <div class="cta-banda__titulo">¿Necesitas otra medida?</div>
                            <div class="cta-banda__texto">Cotiza por WhatsApp y te ayudamos a elegir el producto correcto.</div>
                            <div class="cta-banda__dato"><?= escaparValores((string) $portal['telefono_visible']) ?></div>
                        </td>
                    </tr>
                </table>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <table class="pie">
        <tr>
            <td>
                <div class="pie__marca"><?= escaparValores($negocio->nombre) ?></div>
                <div class="pie__contacto"><?= escaparValores(implode(' · ', $contacto)) ?></div>
            </td>
            <td class="pie__centro">
                <div class="pie__aviso"><?= escaparValores($leyendaIva) ?></div>
                <?php if ($hayPortal) : ?>
                    <div class="pie__acceso">Portal de clientes: <?= escaparValores((string) $portal['url_visible']) ?> · Solicita tu acceso</div>
                <?php endif; ?>
            </td>
            <td class="pie__pagina">Página 01</td>
        </tr>
    </table>
</div>

<div class="hoja<?= $hayPortal ? '' : ' hoja--ultima' ?>">
    <table class="barra-superior">
        <tr>
            <td class="barra-naranja"></td>
            <td class="barra-azul"></td>
        </tr>
    </table>

    <table class="cabecera">
        <tr>
            <td class="cabecera__logo">
                <div class="logo-caja">
                    <?php if ($logo !== '') : ?>
                        <?= $logo ?>
                    <?php else : ?>
                        <strong style="font-size:13px;color:#0f1114"><?= escaparValores($negocio->nombre) ?></strong>
                    <?php endif; ?>
                </div>
                <div class="cabecera__marca"><?= escaparValores($negocio->nombre) ?></div>
            </td>
            <td>
                <div class="cabecera__etiqueta">Lista de precios · Condiciones</div>
                <h1 class="cabecera__titulo">Notas comerciales</h1>
                <div class="cabecera__negocio"><?= escaparValores($negocio->nombre) ?></div>
                <?php if ($contacto) : ?>
                    <div class="cabecera__contacto"><?= escaparValores(implode(' · ', $contacto)) ?></div>
                <?php endif; ?>
            </td>
            <td class="cabecera__derecha">
                <div class="cabecera__iva">16%</div>
                <div class="cabecera__iva-label">IVA</div>
                <div class="cabecera__fecha">Vigente al <?= escaparValores($fecha) ?></div>
                <div class="cabecera__nota">Precios de lista en MXN<br>No incluyen IVA</div>
            </td>
        </tr>
    </table>
    <div class="linea-naranja"></div>

    <table class="cond-banda">
        <tr>
            <td class="cond-banda__etiqueta">Condiciones</td>
            <td class="cond-banda__texto">Comerciales y de entrega para distribuidores</td>
        </tr>
    </table>

    <div class="condiciones-contenido">
        <table class="cond-doble">
            <tr>
                <td class="cond-card">
                    <table class="cond-card__rejilla">
                        <tr>
                            <td class="cond-card__lado"><div class="cond-card__numero">01</div></td>
                            <td class="cond-card__cuerpo">
                                <div class="cond-card__etiqueta">Precios e IVA</div>
                                <div class="cond-card__titulo">Precios de lista + IVA 16%</div>
                                <div class="cond-card__texto">Los precios de lista están expresados en pesos mexicanos (MXN) y no incluyen IVA. Al facturar se adicionará el 16% correspondiente.</div>
                            </td>
                        </tr>
                    </table>
                </td>
                <td class="cond-doble__hueco"></td>
                <td class="cond-card cond-card--pago">
                    <table class="cond-card__rejilla">
                        <tr>
                            <td class="cond-card__lado"><div class="cond-card__numero">02</div></td>
                            <td class="cond-card__cuerpo">
                                <div class="cond-card__etiqueta">Forma de pago</div>
                                <div class="cond-card__titulo">Ventas de contado</div>
                                <div class="cond-card__texto">El pago de los pedidos se realiza de contado.</div>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <table class="cond-seccion">
            <tr>
                <td class="cond-seccion__numero">03</td>
                <td class="cond-seccion__cuerpo">
                    <div class="cond-seccion__titulo">Compra mínima para distribuidores</div>
                    <div class="cond-seccion__texto">La compra mínima se determina según la zona de entrega:</div>
                    <table class="cond-zonas">
                        <tr>
                            <th>Zona de entrega</th>
                            <th class="cond-zonas__min">Compra mínima</th>
                        </tr>
                        <?php foreach ($zonasDistribuidores as $indice => $zona) : ?>
                            <tr<?= $indice % 2 === 1 ? ' class="cond-zonas__par"' : '' ?>>
                                <td><?= escaparValores($zona['zona']) ?></td>
                                <td class="cond-zonas__min">
                                    <?= escaparValores($zona['minimo']) ?>
                                    <span class="cond-zonas__unidad">piezas</span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </td>
            </tr>
        </table>

        <table class="cond-seccion cond-seccion--especial">
            <tr>
                <td class="cond-seccion__numero">04</td>
                <td class="cond-seccion__cuerpo">
                    <div class="cond-seccion__titulo">Registros y tapas metálicas fuera de catálogo</div>
                    <div class="cond-seccion__texto">Para una medida diferente de registro y/o tapa metálica respecto al catálogo, se requerirá un pedido mínimo de 20 piezas. El tiempo de entrega será de 2 a 3 semanas a partir de la recepción de la orden de compra; estos pedidos no admiten cancelaciones.</div>
                    <table class="cond-datos">
                        <tr>
                            <td class="cond-datos__celda cond-datos__celda--izq">
                                <table class="cond-dato">
                                    <tr>
                                        <td>
                                            <div class="cond-dato__valor">20 piezas</div>
                                            <div class="cond-dato__etiqueta">Pedido mínimo</div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                            <td class="cond-datos__celda">
                                <table class="cond-dato">
                                    <tr>
                                        <td>
                                            <div class="cond-dato__valor">2 a 3 semanas</div>
                                            <div class="cond-dato__etiqueta">A partir de la orden de compra</div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                            <td class="cond-datos__celda cond-datos__celda--der">
                                <table class="cond-dato">
                                    <tr>
                                        <td>
                                            <div class="cond-dato__valor">Sin cancelaciones</div>
                                            <div class="cond-dato__etiqueta">Una vez recibida la orden</div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <table class="pie">
        <tr>
            <td>
                <div class="pie__marca"><?= escaparValores($negocio->nombre) ?></div>
                <div class="pie__contacto"><?= escaparValores(implode(' · ', $contacto)) ?></div>
            </td>
            <td class="pie__centro">
                <div class="pie__aviso"><?= escaparValores($leyendaIva) ?></div>
                <div class="pie__acceso">Ventas de contado · Compra mínima según zona de entrega</div>
            </td>
            <td class="pie__pagina">Página <?= escaparValores($paginaCondiciones) ?></td>
        </tr>
    </table>
</div>

<?php if ($hayPortal) : ?>
    <div class="hoja hoja--ultima">
        <table class="portal">
            <tr>
                <td class="portal__pad">
                    <table class="portal-cabecera">
                        <tr>
                            <td class="portal__logo">
                                <div class="portal__logo-caja">
                                    <?php if ($logo !== '') : ?>
                                        <?= $logo ?>
                                    <?php else : ?>
                                        <strong style="font-size:14px;color:#0f1114"><?= escaparValores($negocio->nombre) ?></strong>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="portal__etiqueta"><?= escaparValores((string) $portal['etiqueta']) ?></div>
                                <div class="portal__subetiqueta"><?= escaparValores((string) $negocio->nombre) ?></div>
                            </td>
                        </tr>
                    </table>

                    <div class="portal__separador"></div>

                    <h1 class="portal__titulo">
                        <?php
                        $palabras = preg_split('/\s+/', trim((string) $portal['titulo'])) ?: [];
                        $lineas   = array_chunk($palabras, 2);
                        $fuerte   = mb_strtolower((string) $portal['titulo_fuerte']);
                        foreach ($lineas as $linea) {
                            $partesLinea = [];
                            foreach ($linea as $palabra) {
                                $texto = escaparValores($palabra);
                                if (mb_strtolower($palabra) === $fuerte) {
                                    $texto = '<span class="naranja">' . $texto . '</span>';
                                }
                                $partesLinea[] = $texto;
                            }
                            echo implode(' ', $partesLinea) . '<br>';
                        }
                        ?>
                    </h1>

                    <div class="portal__subtitulo"><?= escaparValores((string) $portal['subtitulo']) ?></div>

                    <table class="url">
                        <tr>
                            <td>
                                <div class="url__etiqueta">Enlace oficial del portal</div>
                                <div class="url__texto"><?= escaparValores((string) $portal['url_visible']) ?></div>
                                <div class="url__nota">
                                    <?= $esPedidos
                                        ? 'Consulta precios, existencias y el estado de tus entregas.'
                                        : 'Consulta el estado de tus pedidos y entregas.' ?>
                                </div>
                            </td>
                            <td class="url__qr">
                                <?php if ($qr !== '') : ?>
                                    <img src="<?= $qr ?>" alt="Código QR del portal de <?= escaparValores((string) $negocio->nombre) ?>">
                                <?php endif; ?>
                                <div class="url__qr-texto">Escanea para entrar</div>
                            </td>
                        </tr>
                    </table>

                    <?php if (!empty($portal['beneficios'])) : ?>
                        <table class="beneficios">
                            <tr>
                                <?php foreach ($portal['beneficios'] as $beneficio) : ?>
                                    <td><span class="beneficios__marca">+</span> <?= escaparValores((string) $beneficio) ?></td>
                                <?php endforeach; ?>
                            </tr>
                        </table>
                    <?php endif; ?>

                    <table class="pasos">
                        <tr>
                            <?php foreach ($portal['pasos'] as $indice => $paso) : ?>
                                <td class="paso">
                                    <div class="paso__numero"><?= str_pad((string) ($indice + 1), 2, '0', STR_PAD_LEFT) ?></div>
                                    <div class="paso__titulo"><?= escaparValores((string) $paso['titulo']) ?></div>
                                    <div class="paso__texto"><?= escaparValores((string) $paso['texto']) ?></div>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    </table>

                    <?php if (trim((string) ($portal['nota'] ?? '')) !== '') : ?>
                        <table class="nota">
                            <tr>
                                <td>
                                    <div class="nota__titulo">Aviso importante</div>
                                    <div class="nota__texto"><?= escaparValores((string) $portal['nota']) ?></div>
                                </td>
                            </tr>
                        </table>
                    <?php endif; ?>

                    <table class="acceso">
                        <tr>
                            <td>
                                <div class="acceso__titulo">Solicita tu acceso</div>
                                <div class="acceso__texto">Te damos usuario y contraseña para entrar a la plataforma.</div>
                            </td>
                            <td>
                                <div class="acceso__telefono">
                                    <a href="<?= escaparValores((string) $portal['whatsapp']) ?>" style="color:#0f1114;text-decoration:none;"><?= escaparValores((string) $portal['telefono_visible']) ?></a>
                                </div>
                                <div class="acceso__telefono-label">WhatsApp directo · Solicita tu acceso</div>
                            </td>
                        </tr>
                    </table>

                    <?php
                    $lineasPortal = array_values(array_filter(
                        $categorias,
                        static fn (string $categoria): bool => mb_stripos($categoria, 'prueba') === false
                    ));
                    if ($lineasPortal) :
                        ?>
                        <table class="portal-lineas">
                            <tr>
                                <td class="portal-lineas__etiqueta">Líneas disponibles</td>
                                <td class="portal-lineas__texto"><?= escaparValores(implode(' · ', array_slice($lineasPortal, 0, 6))) ?></td>
                            </tr>
                        </table>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td class="portal__pie">
                    <table class="portal-pie">
                        <tr>
                            <td>
                                <div class="portal-pie__texto">
                                    <?= escaparValores((string) $negocio->nombre) ?> · <?= escaparValores(implode(' · ', array_slice($contacto, 0, 3))) ?>
                                </div>
                            </td>
                            <td class="portal-pie__pagina">Página <?= escaparValores($paginaPortal) ?></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>
<?php endif; ?>

</body>
</html>
