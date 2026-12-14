<?php
/**
 * views/admin/productos/listaPrecios.php — Lista de precios por negocio.
 *
 * Dos modos en la misma ruta:
 *   · con `?empresa=N` → genera y descarga el PDF de ese negocio;
 *   · sin `empresa`    → muestra esta página de respaldo para elegir negocio.
 *
 * La ventana modal de /admin/productos es la vía principal; esta página
 * funciona sin JavaScript y también sirve si alguien abre la ruta directa.
 */

soloAdmin();

$empresaId = (int) ($_GET['empresa'] ?? 0);
$empresas  = array_values(array_filter(
    \App\Empresas::mostrarTodos(100, 0),
    static function ($empresa): bool {
        return (int) $empresa->activa === 1;
    }
));

if ($empresaId > 0) {
    $empresa = \App\Empresas::buscarID($empresaId);

    if (!$empresa || (int) $empresa->activa !== 1) {
        redirigir('/admin/productos/lista-precios', 'error', 'El negocio seleccionado no está disponible.');
    }

    \App\Documentos::descargarListaPrecios($empresaId);
}

template('header', [
    'titulo'     => 'Lista de precios',
    'subtitulo'  => 'Catálogo de productos',
    'rutaActiva' => '/admin/productos',
    'acciones'   => '<a class="btn btn--secundario" href="/admin/productos">'
        . '<span class="material-symbols-outlined" aria-hidden="true" style="font-size:1.125rem">arrow_back</span>'
        . '<span>Volver al catálogo</span></a>',
]);
?>

<section class="encabezado-pagina">
    <div>
        <p class="texto-secundario">
            Elige el negocio cuya lista de precios quieres exportar. El PDF incluye
            imagen, código, nombre y precio de lista de cada producto activo, una hoja
            para solicitar acceso a su portal de clientes y una hoja de notas
            comerciales y de entrega.
        </p>
    </div>
</section>

<section class="tarjeta">
    <?php if (empty($empresas)) : ?>
        <div class="vacio">
            <span class="material-symbols-outlined vacio__icono" aria-hidden="true">sell</span>
            <p class="vacio__titulo">No hay negocios activos</p>
            <p>Activa un negocio en Empresas para poder generar su lista de precios.</p>
        </div>
    <?php else : ?>
        <form class="formulario" action="/admin/productos/lista-precios" method="get" target="_blank">
            <div class="campo">
                <label class="campo__etiqueta" for="empresa-lista-precios">Negocio</label>
                <select class="control" id="empresa-lista-precios" name="empresa" required>
                    <?php foreach ($empresas as $empresa) : ?>
                        <option value="<?= (int) $empresa->id ?>"><?= escaparValores($empresa->nombre) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <p class="nota nota--info" role="note">
                <span class="material-symbols-outlined nota__icono" aria-hidden="true">info</span>
                <span>Los precios son de lista, en pesos mexicanos (MXN), y no incluyen IVA (16%).</span>
            </p>

            <div class="formulario__acciones">
                <button class="btn btn--primario" type="submit">
                    <span class="material-symbols-outlined" aria-hidden="true" style="font-size:1.125rem">picture_as_pdf</span>
                    <span>Generar PDF</span>
                </button>
            </div>
        </form>
    <?php endif; ?>
</section>

<?php template('footer'); ?>
