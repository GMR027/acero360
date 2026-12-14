<?php
/**
 * templates/modalListaPrecios.php — Contenido del modal «Exportar lista de precios».
 *
 * El formulario real no se envía: src/js/modulos/listaPrecios.js lee el
 * negocio elegido y lanza la exportación con la capa de progreso PDF. El
 * enlace del botón conserva una ruta de respaldo para cuando no hay JavaScript.
 *
 * Variables:
 *   $empresas          — negocios activos (objetos de App\Empresas).
 *   $empresaSeleccionada — id del negocio preseleccionado (0 = el primero).
 */
?>
<template id="tpl-lista-precios">
    <div class="columna">
        <p class="texto-base texto-secundario">
            Elige el negocio cuya lista de precios quieres exportar. Se incluyen
            todos sus productos activos con imagen, código, nombre y precio de
            lista, una hoja con el acceso a su portal de clientes y una hoja de
            notas comerciales y de entrega.
        </p>

        <label class="campo">
            <span class="campo__etiqueta">Negocio</span>
            <select class="control" id="lista-precios-empresa" name="empresa">
                <?php foreach ($empresas as $empresa) : ?>
                    <option value="<?= (int) $empresa->id ?>"
                        <?= (int) $empresaSeleccionada === (int) $empresa->id ? 'selected' : '' ?>>
                        <?= escaparValores($empresa->nombre) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <p class="nota nota--info" role="note">
            <span class="material-symbols-outlined nota__icono" aria-hidden="true">info</span>
            <span>Los precios son de lista, en pesos mexicanos (MXN), y no incluyen IVA (16%).</span>
        </p>
    </div>
</template>
