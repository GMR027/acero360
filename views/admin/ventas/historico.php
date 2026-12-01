<?php
/**
 * views/admin/ventas/historico.php — Histórico de ventas.
 *
 * Reutiliza el listado de Ventas en modo histórico: la misma consulta,
 * paginación y resumen, pero sin las pestañas del hub ni los filtros de
 * entrega. La navegación de consulta vive en el menú lateral, debajo de
 * «Histórico de cotizaciones».
 */

$modoHistorico = true;
require __DIR__ . '/index.php';
