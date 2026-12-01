/**
 * modulos/listaPrecios.js
 * ---------------------------------------------------------------------------
 * Exportación de la lista de precios por negocio desde /admin/productos.
 *
 * El botón [data-lista-precios] abre el modal único de la aplicación con el
 * <template id="tpl-lista-precios">. Al confirmar se lee el negocio elegido y
 * se lanza la exportación con la capa de progreso PDF (window.PdfUI).
 *
 * Sin JavaScript el enlace conserva su href a /admin/productos/lista-precios,
 * una página de respaldo que permite elegir el negocio y descargar el PDF.
 *
 * Regla del proyecto: nada de innerHTML, alert, confirm ni prompt.
 */

/** URL de la exportación (el negocio viaja como query string). */
const LISTA_PRECIOS_URL = '/admin/productos/lista-precios';

/**
 * Lanza la exportación del negocio elegido.
 *
 * @param {string} empresaId
 */
function exportarListaPrecios(empresaId) {
  if (!empresaId) {
    return;
  }

  const url = LISTA_PRECIOS_URL + '?empresa=' + encodeURIComponent(empresaId);

  if (window.PdfUI && typeof window.PdfUI.exportar === 'function') {
    window.PdfUI.exportar(url, {
      titulo: 'Generando lista de precios…',
      detalle: 'El servidor está preparando el PDF del negocio seleccionado.',
    });
    return;
  }

  // Sin la capa de progreso, la descarga sigue funcionando.
  window.location.href = url;
}

/** Prepara el botón y el modal de la lista de precios. */
function prepararListaPrecios() {
  const disparador = document.querySelector('[data-lista-precios]');
  const plantilla = document.getElementById('tpl-lista-precios');

  // Sin modal o sin plantilla se deja navegar al href de respaldo.
  if (!disparador || !plantilla || typeof abrirModal !== 'function') {
    return;
  }

  disparador.addEventListener('click', function (evento) {
    evento.preventDefault();

    const cuerpo = plantilla.content.cloneNode(true);
    let empresaId = '';

    abrirModal({
      sobreTitulo: 'Catálogo de productos',
      titulo: 'Exportar lista de precios',
      cuerpo: cuerpo,
      textoConfirmar: 'Generar PDF',
      alConfirmar: function () {
        const selector = document.querySelector('#modal-cuerpo select[name="empresa"]');
        empresaId = selector ? selector.value : '';
      },
      alCerrar: function () {
        // Sólo se exporta si el usuario confirmó (no al cancelar).
        exportarListaPrecios(empresaId);
      },
    });
  });
}
