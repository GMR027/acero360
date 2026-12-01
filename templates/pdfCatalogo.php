<?php
/**
 * templates/pdfCatalogo.php — Catálogo visual para distribuidores.
 *
 * Una hoja tabloide vertical (11 × 17 in) por negocio. La portada y la
 * cuadrícula viven en la misma página: el encabezado oscuro presenta al
 * negocio y el cuerpo claro muestra todos sus productos activos.
 *
 * La pieza está pensada para imprenta: foto grande, código, categoría y
 * nombre. No lleva costo, precio ni IVA. La retícula se adapta al número de
 * productos: 4 columnas para 10+, 3 para 7–9, 2 para 4–6 y fichas horizontales
 * para 1–3; los espacios libres se completan con tarjetas del portal y de
 * calidad.
 *
 * dompdf sólo entiende un subconjunto de CSS: se maqueta con tablas, colores
 * sólidos y fuentes incrustadas. Las imágenes se insertan en base64 para que
 * el PDF no dependa de Internet.
 *
 * Variables esperadas:
 *   $secciones — salida de Productos::paraPdf(), con 'portal' agregado por
 *                Documentos::htmlCatalogo().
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

/** Tarjeta de llamado a la acción que rellena los huecos de la retícula. */
$tarjetaCta = static function (array $cta): string {
    $clase = trim((string) ($cta['clase'] ?? ''));
    $html  = '<table class="cta' . ($clase !== '' ? ' ' . $clase : '') . '"><tr><td>';
    $html .= '<div class="cta__etiqueta">' . escaparValores((string) ($cta['etiqueta'] ?? '')) . '</div>';
    $html .= '<div class="cta__titulo">' . escaparValores((string) ($cta['titulo'] ?? '')) . '</div>';
    $html .= '<div class="cta__texto">' . escaparValores((string) ($cta['texto'] ?? '')) . '</div>';
    if (trim((string) ($cta['dato'] ?? '')) !== '') {
        $html .= '<div class="cta__dato">' . escaparValores((string) $cta['dato']) . '</div>';
    }
    $html .= '</td></tr></table>';

    return $html;
};
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Catálogo de productos</title>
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

        /* Franja superior: naranja industrial + azul acero. */
        table.barra-superior { width: 100%; height: 5px; }
        table.barra-superior td { height: 5px; padding: 0; }
        .barra-naranja { width: 32%; background-color: #f37736; }
        .barra-azul { width: 68%; background-color: #124d84; }

        /* Cabecera oscura. */
        table.cabecera { width: 100%; background-color: #0f1114; }
        table.cabecera td { vertical-align: middle; padding: 0.2in 0.28in; }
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
            font-size: 30pt;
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
        .cabecera__derecha { width: 1.55in; text-align: right; }
        .cabecera__numero {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 42pt;
            font-weight: 700;
            line-height: 0.85;
            color: #f37736;
        }
        .cabecera__numero-label {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 8pt;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: #ffffff;
        }
        .cabecera__fecha {
            margin-top: 0.08in;
            font-size: 6.8pt;
            color: #a2abb6;
        }
        .linea-naranja { height: 4px; background-color: #f37736; }

        /* Franja de líneas incluidas. */
        table.lineas {
            width: 100%;
            background-color: #eef1f5;
            border-bottom: 1px solid #d9dee5;
        }
        table.lineas td { padding: 0.065in 0.28in; vertical-align: middle; }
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

        /* Retícula de productos. */
        .contenido { padding: 0.12in 0.2in 0; height: 13.55in; }
        table.rejilla { width: 100%; }
        table.rejilla > tbody > tr > td.celda {
            width: 25%;
            padding: 0.05in;
            vertical-align: top;
            page-break-inside: avoid;
        }
        table.rejilla--tres > tbody > tr > td.celda { width: 33.333%; }
        table.rejilla--dos > tbody > tr > td.celda { width: 50%; }
        table.rejilla--cinco > tbody > tr > td.celda { width: 20%; }
        table.rejilla--una > tbody > tr > td.celda {
            width: 100%;
            padding: 0.06in 0.12in;
        }

        table.producto {
            width: 100%;
            background-color: #ffffff;
            border: 1px solid #d9dee5;
        }
        table.producto td { padding: 0; vertical-align: top; }
        table.producto td.producto__barra {
            padding: 0.045in 0.07in;
            background-color: #f37736;
            vertical-align: middle;
        }
        .producto__sku {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 11pt;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: #0f1114;
        }
        .producto__indice {
            text-align: right;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 9pt;
            font-weight: 700;
            color: #ffffff;
        }
        td.producto__foto {
            padding: 0.065in;
            background-color: #e9edf2;
            text-align: center;
        }
        .producto__foto img {
            display: block;
            width: 2.3in;
            height: 2.3in;
            margin: 0 auto;
        }
        .producto__sin-foto {
            display: block;
            width: 2.3in;
            height: 2.3in;
            line-height: 2.3in;
            margin: 0 auto;
            background-color: #f6f7f9;
            border: 1px dashed #b9c2cc;
            color: #8a949f;
            font-size: 7pt;
            text-align: center;
        }
        td.producto__datos { padding: 0.065in 0.09in 0.08in; }
        .producto__categoria {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 6.1pt;
            font-weight: 600;
            letter-spacing: 0.13em;
            text-transform: uppercase;
            color: #f37736;
        }
        .producto__nombre {
            margin-top: 0.02in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 10.8pt;
            font-weight: 600;
            line-height: 1.02;
            text-transform: uppercase;
            color: #15191e;
        }

        /* Las retículas pequeñas lucen foto y nombre más grandes. */
        table.rejilla--dos .producto__foto img {
            width: 3.35in;
            height: 3.35in;
        }
        table.rejilla--dos .producto__sin-foto {
            width: 3.35in;
            height: 3.35in;
            line-height: 3.35in;
        }
        table.rejilla--dos .producto__categoria { font-size: 7pt; }
        table.rejilla--dos .producto__nombre { font-size: 14pt; line-height: 1; }
        table.rejilla--dos table.cta { height: 4.3in; }
        table.rejilla--dos .cta__etiqueta { font-size: 8pt; }
        table.rejilla--dos .cta__titulo { font-size: 24pt; line-height: 0.95; }
        table.rejilla--dos .cta__texto { font-size: 9.5pt; line-height: 1.5; }
        table.rejilla--dos .cta__dato { font-size: 15pt; }
        table.rejilla--tres .producto__foto img {
            width: 3.05in;
            height: 3.05in;
        }
        table.rejilla--tres .producto__sin-foto {
            width: 3.05in;
            height: 3.05in;
            line-height: 3.05in;
        }
        table.rejilla--tres .producto__categoria { font-size: 6.5pt; }
        table.rejilla--tres .producto__nombre { font-size: 12pt; line-height: 1.01; }
        table.rejilla--tres table.cta { height: 3.9in; }
        table.rejilla--cinco .producto__foto img {
            width: 1.8in;
            height: 1.8in;
        }
        table.rejilla--cinco .producto__sin-foto {
            width: 1.8in;
            height: 1.8in;
            line-height: 1.8in;
        }
        table.rejilla--cinco .producto__categoria { font-size: 5.4pt; }
        table.rejilla--cinco .producto__sku { font-size: 9pt; }
        table.rejilla--cinco .producto__nombre { font-size: 9.2pt; line-height: 1.01; }
        table.rejilla--cinco table.cta { height: 2.7in; }
        table.rejilla--cinco .cta__etiqueta { font-size: 5.5pt; }
        table.rejilla--cinco .cta__titulo { font-size: 12pt; }
        table.rejilla--cinco .cta__texto { font-size: 6.2pt; }
        table.rejilla--cinco .cta__dato { font-size: 8.5pt; }

        /* Catálogos de 1 a 3 productos: ficha horizontal a todo lo ancho. */
        table.producto-h {
            width: 100%;
            height: 3.55in;
            background-color: #ffffff;
            border: 1px solid #d9dee5;
            border-left: 5px solid #f37736;
        }
        table.producto-h td { vertical-align: middle; }
        td.producto-h__foto {
            width: 3.55in;
            padding: 0.12in;
            background-color: #e9edf2;
            text-align: center;
        }
        .producto-h__foto img {
            display: block;
            width: 3.25in;
            height: 3.25in;
            margin: 0 auto;
        }
        .producto-h__sin-foto {
            display: block;
            width: 3.25in;
            height: 3.25in;
            line-height: 3.25in;
            margin: 0 auto;
            background-color: #f6f7f9;
            border: 1px dashed #b9c2cc;
            color: #8a949f;
            font-size: 9pt;
            text-align: center;
        }
        td.producto-h__datos { padding: 0.24in 0.34in; }
        .producto-h__barra { margin-bottom: 0.12in; }
        .producto-h__barra .producto__sku {
            display: inline-block;
            padding: 0.04in 0.1in;
            background-color: #f37736;
            color: #0f1114;
            font-size: 14pt;
        }
        .producto-h__barra .producto__indice {
            float: right;
            margin-top: 0.02in;
            color: #9aa4af;
            font-size: 14pt;
        }
        .producto-h__categoria {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 9pt;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: #f37736;
        }
        .producto-h__nombre {
            margin-top: 0.06in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 28pt;
            font-weight: 600;
            line-height: 0.98;
            text-transform: uppercase;
            color: #15191e;
        }
        .producto-h__nota {
            margin-top: 0.12in;
            font-size: 8.5pt;
            line-height: 1.5;
            color: #5b6570;
        }

        /* Banda de cierre para catálogos de una columna. */
        table.cta-banda {
            width: 100%;
            height: 1.8in;
            margin-top: 0.08in;
        }
        table.cta-banda td { padding: 0.24in 0.3in; vertical-align: middle; }
        td.cta-banda__portal { width: 100%; background-color: #124d84; }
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

        /* Tarjetas CTA. */
        table.cta {
            width: 100%;
            height: 3.1in;
            background-color: #0f1114;
            border: 1px solid #0f1114;
        }
        table.cta--azul {
            background-color: #124d84;
            border-color: #124d84;
        }
        table.cta--claro {
            background-color: #e9edf2;
            border-color: #d9dee5;
            border-top: 5px solid #f37736;
        }
        table.cta--claro td {
            padding: 0.24in 0.18in;
            text-align: center;
        }
        table.cta--claro .cta__titulo { font-size: 18pt; }
        table.cta--claro .cta__texto { max-width: 4.2in; margin-left: auto; margin-right: auto; }
        table.cta td { padding: 0.15in; vertical-align: middle; }
        .cta__etiqueta {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 6.4pt;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #ff9a3c;
        }
        .cta__titulo {
            margin-top: 0.06in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 17pt;
            font-weight: 700;
            line-height: 0.95;
            text-transform: uppercase;
            color: #ffffff;
        }
        .cta__texto {
            margin-top: 0.07in;
            font-size: 7.2pt;
            line-height: 1.45;
            color: #d7dde4;
        }
        .cta__dato {
            margin-top: 0.1in;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 11.5pt;
            font-weight: 700;
            line-height: 1.05;
            color: #ff9a3c;
        }
        table.cta--azul .cta__etiqueta { color: #ffb27a; }
        table.cta--azul .cta__dato { color: #ffffff; }
        table.cta--claro .cta__etiqueta { color: #f37736; }
        table.cta--claro .cta__titulo { color: #0f1114; }
        table.cta--claro .cta__texto { color: #5b6570; }
        table.cta--claro .cta__dato { color: #124d84; }

        /* Pie. */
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
        .pie__portal {
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 6.8pt;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #ff9a3c;
        }
        .pie__url { font-size: 7.2pt; color: #ffffff; }
        .pie__acceso { font-size: 6.3pt; color: #a2abb6; }
        .pie__pagina {
            text-align: right;
            font-family: 'Barlow Condensed', Helvetica, sans-serif;
            font-size: 10pt;
            font-weight: 700;
            text-transform: uppercase;
            color: #f37736;
        }

        .sin-productos {
            margin: 0.6in 0.4in;
            padding: 0.5in;
            background-color: #ffffff;
            border: 1px dashed #b9c2cc;
            font-size: 11pt;
            color: #3f464f;
            text-align: center;
        }
    </style>
</head>
<body>

<?php
$pagina = 0;
$ultimaConProductos = null;
foreach ($secciones as $indice => $seccion) {
    if (!empty($seccion['productos'])) {
        $ultimaConProductos = $indice;
    }
}
$hayProductos = false;

foreach ($secciones as $indiceSeccion => $seccion) :
    $productos = $seccion['productos'];
    if (empty($productos)) {
        continue;
    }

    $hayProductos = true;
    $pagina++;
    $contacto = $contactoNegocio((object) $seccion);
    $portal   = $seccion['portal'] ?? null;
    $logo     = \App\Imagenes::logoPdfHtml($seccion['logo'], (string) $seccion['nombre'], 0.9);
    $ultimaHoja = $indiceSeccion === $ultimaConProductos;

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

    $columnas = count($productos) <= 3 ? 1 : (count($productos) <= 6 ? 2 : (count($productos) <= 9 ? 3 : (count($productos) <= 16 ? 4 : 5)));
    $claseRejilla = $columnas === 1
        ? ' rejilla--una'
        : ($columnas === 2 ? ' rejilla--dos' : ($columnas === 3 ? ' rejilla--tres' : ($columnas === 5 ? ' rejilla--cinco' : '')));

    $items = [];
    foreach ($productos as $indice => $producto) {
        $items[] = [
            'tipo'   => 'producto',
            'datos'  => $producto,
            'indice' => $indice + 1,
        ];
    }

    // Completa la última fila con tarjetas editoriales.
    $faltan = $columnas === 1 ? 0 : (int) (ceil(count($items) / $columnas) * $columnas) - count($items);
    $ctas = [];
    if ($portal !== null) {
        $ctas[] = [
            'tipo'    => 'cta',
            'clase'   => 'cta--azul',
            'etiqueta'=> 'Portal de clientes',
            'titulo'  => 'Solicita tu acceso',
            'texto'   => 'Consulta existencias y el estado de tus pedidos en línea.',
            'dato'    => (string) $portal['url_visible'],
        ];
    }
    $ctas[] = [
        'tipo'    => 'cta',
        'clase'   => 'cta--claro',
        'etiqueta'=> 'Hecho en La Paz',
        'titulo'  => 'Calidad que sostiene tu obra',
        'texto'   => 'Fabricamos con medidas listas para instalar y acabado con primer anticorrosivo.',
        'dato'    => 'Desde 2016',
    ];

    $relleno = min($faltan, count($ctas));
    for ($i = 0; $i < $relleno; $i++) {
        $items[] = $ctas[$i];
    }

    // Si sobran más huecos que tarjetas, la última tarjeta se ensancha para
    // cerrar la fila (por ejemplo, 13 productos en una retícula de 4).
    $extra = $faltan - $relleno;
    if ($extra > 0 && $relleno > 0) {
        $items[count($items) - 1]['colspan'] = 1 + $extra;
    }
    ?>
    <div class="hoja<?= $ultimaHoja ? ' hoja--ultima' : '' ?>">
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
                            <strong style="font-size:13px;color:#0f1114"><?= escaparValores($seccion['nombre']) ?></strong>
                        <?php endif; ?>
                    </div>
                    <div class="cabecera__marca"><?= escaparValores($seccion['nombre']) ?></div>
                </td>
                <td>
                    <div class="cabecera__etiqueta">Catálogo para distribuidores</div>
                    <h1 class="cabecera__titulo">Catálogo de productos</h1>
                    <div class="cabecera__negocio"><?= escaparValores($seccion['nombre']) ?></div>
                    <?php if ($contacto) : ?>
                        <div class="cabecera__contacto"><?= escaparValores(implode(' · ', $contacto)) ?></div>
                    <?php endif; ?>
                </td>
                <td class="cabecera__derecha">
                    <div class="cabecera__numero"><?= count($productos) ?></div>
                    <div class="cabecera__numero-label">Productos</div>
                    <div class="cabecera__fecha">Exportado el<br><?= escaparValores($fecha) ?></div>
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
            <table class="rejilla<?= $claseRejilla ?>">
                <tbody>
                    <?php foreach (array_chunk($items, $columnas) as $fila) : ?>
                        <tr>
                            <?php foreach ($fila as $item) : ?>
                                <td class="celda"<?= !empty($item['colspan']) ? ' colspan="' . (int) $item['colspan'] . '"' : '' ?>>
                                    <?php if ($item['tipo'] === 'producto') :
                                        $producto = $item['datos'];
                                        $imagen = $imagenBase64($producto['imagen'] !== '' ? $producto['imagen'] : null);
                                        ?>
                                        <?php if ($columnas === 1) : ?>
                                            <table class="producto-h">
                                                <tr>
                                                    <td class="producto-h__foto">
                                                        <?php if ($imagen !== '') : ?>
                                                            <img src="<?= $imagen ?>" alt="<?= escaparValores($producto['nombre']) ?>">
                                                        <?php else : ?>
                                                            <span class="producto-h__sin-foto">Sin imagen</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="producto-h__datos">
                                                        <div class="producto-h__barra">
                                                            <span class="producto__sku"><?= escaparValores($producto['sku'] !== '' ? $producto['sku'] : 'SIN CÓDIGO') ?></span>
                                                            <span class="producto__indice"><?= str_pad((string) $item['indice'], 2, '0', STR_PAD_LEFT) ?></span>
                                                        </div>
                                                        <?php if (trim((string) ($producto['categoria'] ?? '')) !== '') : ?>
                                                            <div class="producto-h__categoria"><?= escaparValores((string) $producto['categoria']) ?></div>
                                                        <?php endif; ?>
                                                        <div class="producto-h__nombre"><?= escaparValores($producto['nombre']) ?></div>
                                                        <div class="producto-h__nota">Producto fabricado con medidas listas para instalar. Consulta existencias y tiempos de entrega con tu asesor.</div>
                                                    </td>
                                                </tr>
                                            </table>
                                        <?php else : ?>
                                            <table class="producto">
                                                <tr>
                                                    <td class="producto__barra">
                                                        <table width="100%">
                                                            <tr>
                                                                <td class="producto__sku"><?= escaparValores($producto['sku'] !== '' ? $producto['sku'] : 'SIN CÓDIGO') ?></td>
                                                                <td class="producto__indice"><?= str_pad((string) $item['indice'], 2, '0', STR_PAD_LEFT) ?></td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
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
                                                        <?php if (trim((string) ($producto['categoria'] ?? '')) !== '') : ?>
                                                            <div class="producto__categoria"><?= escaparValores((string) $producto['categoria']) ?></div>
                                                        <?php endif; ?>
                                                        <div class="producto__nombre"><?= escaparValores($producto['nombre']) ?></div>
                                                    </td>
                                                </tr>
                                            </table>
                                        <?php endif; ?>
                                    <?php else : ?>
                                        <?= $tarjetaCta($item) ?>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                            <?php
                            $ocupadas = 0;
                            foreach ($fila as $item) {
                                $ocupadas += (int) ($item['colspan'] ?? 1);
                            }
                            for ($i = $ocupadas; $i < $columnas; $i++) :
                                ?>
                                <td class="celda"></td>
                            <?php endfor; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if ($columnas === 1) : ?>
                <table class="cta-banda">
                    <tr>
                        <td class="cta-banda__portal">
                            <div class="cta-banda__etiqueta">
                                <?= $portal !== null ? 'Portal de clientes' : 'Catálogo de productos' ?>
                            </div>
                            <div class="cta-banda__titulo">
                                <?= $portal !== null ? 'Solicita tu acceso' : 'Productos para tu obra' ?>
                            </div>
                            <div class="cta-banda__texto">
                                <?= $portal !== null
                                    ? 'Consulta existencias y el estado de tus pedidos en línea.'
                                    : 'Consulta el catálogo completo con tu asesor.' ?>
                            </div>
                            <?php if ($portal !== null) : ?>
                                <div class="cta-banda__dato"><?= escaparValores((string) $portal['url_visible']) ?></div>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
            <?php endif; ?>
        </div>

        <table class="pie">
            <tr>
                <td>
                    <div class="pie__marca"><?= escaparValores($seccion['nombre']) ?></div>
                    <div class="pie__contacto"><?= escaparValores(implode(' · ', $contacto)) ?></div>
                </td>
                <td class="pie__centro">
                    <?php if ($portal !== null) : ?>
                        <div class="pie__portal">Portal de clientes</div>
                        <div class="pie__url"><?= escaparValores((string) $portal['url_visible']) ?></div>
                        <div class="pie__acceso">Solicita tu acceso por WhatsApp</div>
                    <?php else : ?>
                        <div class="pie__portal">Catálogo de productos</div>
                        <div class="pie__acceso">Exportado el <?= escaparValores($fecha) ?></div>
                    <?php endif; ?>
                </td>
                <td class="pie__pagina">Página <?= str_pad((string) $pagina, 2, '0', STR_PAD_LEFT) ?></td>
            </tr>
        </table>
    </div>
    <?php
endforeach;
?>

<?php if (!$hayProductos) : ?>
    <div class="hoja hoja--ultima">
        <table class="barra-superior">
            <tr>
                <td class="barra-naranja"></td>
                <td class="barra-azul"></td>
            </tr>
        </table>
        <table class="cabecera">
            <tr>
                <td>
                    <div class="cabecera__etiqueta">Catálogo para distribuidores</div>
                    <h1 class="cabecera__titulo">Catálogo de productos</h1>
                    <div class="sin-productos">Todavía no hay productos activos asignados a los negocios.</div>
                </td>
            </tr>
        </table>
    </div>
<?php endif; ?>

</body>
</html>
