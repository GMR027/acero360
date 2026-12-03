#!/usr/bin/env bash
# ===========================================================================
# scripts/crear_usuario_portal.sh — Usuario MySQL del portal de clientes.
#
# Los portales (Soluciones en Acero y Canastillas de la Baja) comparten esta base. Este usuario
# sólo ve lo que el portal necesita: nada de costos, usuarios internos ni
# contabilidad. Del cliente lee su descuento global y los datos fiscales del
# receptor, y puede actualizar estos últimos cuando pide factura. La existencia
# (stock) se lee sólo para validar que el cliente no pida más de lo disponible;
# el portal nunca la muestra. Es idempotente: se puede volver a ejecutar para
# rotar la contraseña o reaplicar permisos.
#
# Requiere las migraciones 052, 053 y 056 aplicadas (los permisos son por columna).
#
# Uso local:
#   PORTAL_DB_PASSWORD='...' scripts/crear_usuario_portal.sh [base]
#
# Uso en el clúster (la contraseña de root viene del Secret del pod):
#   PORTAL_DB_PASSWORD='...' \
#   MYSQL_CMD='kubectl -n cotizaciones exec -i deploy/mysql -- sh -c "exec mysql -uroot -p\"\$MYSQL_ROOT_PASSWORD\""' \
#   scripts/crear_usuario_portal.sh cotizaciones
#
# Variables:
#   PORTAL_DB_PASSWORD  contraseña del usuario (obligatoria, mínimo 16 caracteres)
#   PORTAL_DB_USER      nombre del usuario (por omisión portal_soluciones)
#   MYSQL_CMD           cliente mysql con privilegios de administrador (por omisión: mysql -uroot)
# ===========================================================================
set -euo pipefail

BASE="${1:-cotizaciones}"
USUARIO="${PORTAL_DB_USER:-portal_soluciones}"
MYSQL_CMD="${MYSQL_CMD:-mysql -uroot}"

if [[ -z "${PORTAL_DB_PASSWORD:-}" || ${#PORTAL_DB_PASSWORD} -lt 16 ]]; then
    echo "ERROR: define PORTAL_DB_PASSWORD (mínimo 16 caracteres)." >&2
    exit 1
fi
if [[ ! "$BASE" =~ ^[A-Za-z0-9_]+$ || ! "$USUARIO" =~ ^[A-Za-z0-9_]+$ ]]; then
    echo "ERROR: nombre de base o usuario inválido." >&2
    exit 1
fi

# Escapa comillas simples para el literal SQL de la contraseña.
CONTRASENA="${PORTAL_DB_PASSWORD//\\/\\\\}"
CONTRASENA="${CONTRASENA//\'/\\\'}"

bash -c "$MYSQL_CMD" <<SQL
CREATE USER IF NOT EXISTS '$USUARIO'@'%' IDENTIFIED BY '$CONTRASENA';
ALTER USER '$USUARIO'@'%' IDENTIFIED BY '$CONTRASENA';
REVOKE ALL PRIVILEGES, GRANT OPTION FROM '$USUARIO'@'%';

-- Inicio de sesión, descuento, datos fiscales y cambio de contraseña del cliente
GRANT SELECT (id, nombre, nombre_empresa, email, telefono, descuento_pct, rfc,
              codigo_postal, regimen_fiscal, uso_cfdi,
              portal_contrasena, portal_actualizada_en),
      UPDATE (rfc, nombre_empresa, codigo_postal, regimen_fiscal, uso_cfdi,
              portal_contrasena, portal_actualizada_en)
   ON \`$BASE\`.clientes TO '$USUARIO'@'%';

-- Catálogo con precio de lista, existencia (sólo para validar el pedido) y catálogo público (053)
GRANT SELECT (id, empresa_id, nombre, sku, categoria, categoria_id, unidad, descripcion, precio,
              stock, imagen, imagen_uso, activo, publicado_web)
   ON \`$BASE\`.productos TO '$USUARIO'@'%';
GRANT SELECT (id, nombre, slug, descripcion, imagen, orden) ON \`$BASE\`.categorias_producto TO '$USUARIO'@'%';
GRANT SELECT ON \`$BASE\`.producto_empresa TO '$USUARIO'@'%';
GRANT SELECT (id, nombre, rfc, direccion, ciudad, estado, cp, telefono, email, logo, condiciones_envio, condiciones_compra, activa)
   ON \`$BASE\`.empresas TO '$USUARIO'@'%';

-- Distribuidores del sitio público (056)
GRANT SELECT (id, empresa_id, nombre, sucursal, municipio, direccion, telefono, maps, imagen, publicado, orden)
   ON \`$BASE\`.distribuidores TO '$USUARIO'@'%';

-- Pedidos del portal (alta, consulta y cancelación mientras están pendientes)
GRANT SELECT, INSERT, UPDATE (estado, cancelado_en) ON \`$BASE\`.pedidos TO '$USUARIO'@'%';
GRANT SELECT, INSERT ON \`$BASE\`.pedido_detalles TO '$USUARIO'@'%';

-- Compras del cliente: cabecera, renglones, entregas, fotos y firma del acta.
-- empresa_id: la galería pública y el portal muestran sólo las compras de su negocio.
GRANT SELECT (id, folio, empresa_id, cliente_id, fecha, estado, subtotal, descuento,
              aplica_iva, iva, total, condiciones_envio, condiciones_compra, comentarios,
              entrega_estado, entrega_fecha, creado_en)
   ON \`$BASE\`.ventas TO '$USUARIO'@'%';
GRANT SELECT (id, venta_id, producto_id, cantidad, precio_unitario, descuento_pct, subtotal)
   ON \`$BASE\`.venta_detalles TO '$USUARIO'@'%';

-- Estatus de pago de la compra: ingresos y cobros vigentes.
GRANT SELECT (id, venta_id, empresa_id, cliente_id, total, estado)
   ON \`$BASE\`.ingresos TO '$USUARIO'@'%';
GRANT SELECT (id, ingreso_id, importe, estado)
   ON \`$BASE\`.cobros TO '$USUARIO'@'%';
GRANT SELECT (id, venta_id, fecha, recibio_nombre, firma_archivo, notas, ubicacion_maps,
              ubicacion_lat, ubicacion_lon, creado_en)
   ON \`$BASE\`.entregas TO '$USUARIO'@'%';
GRANT SELECT (id, entrega_id, tomada_en) ON \`$BASE\`.entrega_fotos TO '$USUARIO'@'%';
GRANT SELECT (id, entrega_id, producto_id, cantidad)
   ON \`$BASE\`.entrega_renglones TO '$USUARIO'@'%';

FLUSH PRIVILEGES;
SQL

echo "Usuario '$USUARIO' listo en la base '$BASE'."
