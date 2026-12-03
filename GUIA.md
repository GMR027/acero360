# Cotizaciones — guía de instalación, operación y despliegue

Plataforma única para **cotizaciones, ventas, inventario, compras, entregas, contabilidad, archivo fiscal, estimación de impuestos y
estadísticas** de dos negocios que comparten un solo contribuyente. Funciona en el navegador (también en celular) y como aplicación de
escritorio Linux (`.deb`). Una sola base de datos: web y escritorio ven siempre los mismos datos.

> Documentos relacionados: [`DESPLIEGUE.md`](DESPLIEGUE.md) (runbook del clúster), [`desktop/README.md`](desktop/README.md)
> (aplicación de escritorio), [`cambios/`](cambios/) (una nota por etapa) y [`cambios/matriz-pruebas.md`](cambios/matriz-pruebas.md).

## 1. Módulos

| Módulo | Ruta | Qué hace |
|---|---|---|
| Cotizaciones | `/admin/cotizaciones` | Folio, precio especial por cliente (no altera el catálogo), descuentos por renglón y global, IVA y PDF |
| Ventas | `/admin/ventas` | Una sola tabla de ventas: directas y cotizaciones vendidas (una cotización = una venta). Cada fila trae Entregar, Expediente, Acta y Facturar, y los filtros de entrega (por entregar, entregadas, con incidencias) |
| Inventario | `/admin/inventario` | Existencias únicas compartidas, alertas de mínimo, historial de movimientos, fotografías mensuales, exportación PDF/Excel/CSV |
| Órdenes de compra | `/admin/compras` | Orden → recepciones parciales (suman solo lo recibido) → cierre con faltantes → reporte antes del pago |
| Operación Comercial | `/admin/entregas` | Sección única con 3 pestañas: Preparación de pedidos (productos agrupados), Entregas por cliente y Ventas. Cada venta tiene un expediente único con pestañas (Resumen, Entrega y acta, Incidencias y devoluciones, Facturación y cobro, Historial) y acciones en la fila |
| Contabilidad | `/admin/contabilidad` | Ingresos automáticos, cobros y gastos con acciones en la fila (Cobrar, Facturar, Pagar, Abrir), filtros rápidos, documentos PDF/imagen/XML, ZIP mensual, cierre mensual desde el encabezado |
| Fiscal | `/admin/fiscal` | Mes fiscal con chips (Estimación, Ventas y gastos, Documentos fiscales, Declaración); acciones por fila (Cobrar/Pagar, Abrir, Documentos), filtros que respeta la exportación, catálogo de reglas versionado (ISR art. 106, IVA), motor por flujo de efectivo, retenciones, ajustes y pagos reales |
| Estadísticas | `/admin/estadisticas` | Comparaciones entre años, tendencias, rankings, gráficas, exportación PDF/Excel/CSV |
| App de escritorio | `/admin/escritorio` | Descarga controlada del paquete `.deb` |

## 2. Instalación local (desarrollo o servidor propio)

Requisitos: PHP ≥ 8.3 (extensiones mysqli, gd, zip, mbstring, fileinfo, dom), MySQL 8, Composer, Node ≥ 20 (solo para compilar assets y pruebas).

```bash
composer install
npm install && npm run build                  # compila SASS y JS a build/
mysql -uroot -e "CREATE DATABASE cotizaciones CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -uroot cotizaciones < mysql/dump-inicial.sql      # esquema inicial (solo instalación nueva)
php scripts/migrar.php                         # aplica TODAS las migraciones pendientes (002 … 009)
cp .env.example .env                           # y ajusta las variables de la sección 3
php -S 127.0.0.1:8017 index.php                # servidor de desarrollo
```
Las migraciones se registran en `schema_migraciones` y cada una corre **una sola vez**. Una base vacía no se migra (el script se niega).

**Primer usuario administrador.** El esquema sembrado no incluye ninguna contraseña (ninguna credencial viaja en el repositorio). Crea la cuenta con una de estas dos formas:

```bash
# Opción A: defines tú la contraseña del usuario sembrado
php -r "echo password_hash('TuContraseñaSegura', PASSWORD_BCRYPT), PHP_EOL;"
mysql -uroot cotizaciones -e "UPDATE usuarios SET contrasena='<el hash>' WHERE email='admin@cotizaciones.local'"

# Opción B: sin tocar la base — abre el registro, regístrate y ciérralo otra vez
#   .env → REGISTRO_ABIERTO=1   →  /registro  →  .env → REGISTRO_ABIERTO=0
```

## 3. Configuración

| Variable | Para qué | Por defecto |
|---|---|---|
| `DB_HOST`, `DB_USER`, `DB_PASSWORD`, `DB_NAME` | Conexión a MySQL | localhost / root / — / cotizaciones |
| `REGISTRO_ABIERTO=1` | Permite registrar administradores nuevos (cerrado por defecto) | cerrado |
| `DOCUMENTOS_PATH` | Dónde se guardan los documentos fiscales (**fuera de `public/`**) | `storage/documentos` |
| `DOCUMENTOS_MAX_MB` | Tamaño máximo por documento | 10 |
| `MIGRAR_REINTENTOS` | Intentos (cada 5 s) de `migrar.php` esperando a la base | 1 |

**Primer arranque fiscal (una vez):** en *Fiscal → Catálogo de reglas* importa los tres archivos de `mysql/catalogo_fiscal/`
(tarifa ISR 2026 del Anexo 8 RMF, tasa de IVA y criterios), **valida** cada uno y **actívalo** con tu contraseña. Después confirma
régimen y flujo de efectivo con tu contador en *Fiscal → Configuración fiscal*. Sin reglas activas el motor no calcula (no inventa).

## 4. Operación diaria

1. **Vender:** cotización → *Vendido* (o venta directa). El inventario baja una vez y se crea el ingreso contable solo.
2. **Cobrar y facturar:** desde *Contabilidad → Ventas y cobros*, pulsa **«Cobrar»** o **«Facturar»** en la fila (el cobro abre en modal); si prefieres el detalle, *Ventas → abrir la venta* → en «Facturación y cobro» registras cada cobro y, en un solo formulario, capturas los datos fiscales, adjuntas el CFDI y pulsas **«Facturar y guardar»**. Si no se va a facturar, usa «Otras opciones → No se facturará».
3. **Comprar:** *Órdenes de compra* → registrar recepción (parcial o total) → cerrar → PDF «solicitado vs recibido».
4. **Entregar y seguir:** *Operación Comercial* → «Preparación de pedidos» para alistar; en la fila del pedido, «Entregar» abre el formulario en modal. «Expediente» (o el folio de la venta) abre la ventana única con entrega y acta, incidencias, devoluciones, facturación e historial. El acta se descarga desde la misma fila con «Acta».
5. **Gastos:** *Contabilidad → Egresos*; pulsa **«Pagar»** en la fila (modal con el saldo) o abre el gasto, adjunta CFDI (XML) y comprobantes; marca como pagado lo que ya pagaste (sólo eso entra en la estimación fiscal; el CFDI es el respaldo para tu contador).
6. **Cada mes:** **«Cerrar el mes»** desde el encabezado de Contabilidad (verificaciones, reconocer avisos, cerrar). Un mes cerrado bloquea cambios; se reabre solo con contraseña y motivo.
7. **Fotografía del inventario:** *Inventario → Fotografías mensuales* (o automática con `scripts/foto_inventario.php`).

### Pedidos y portal de clientes (migración 052)

- **Pedidos** (`/admin/pedidos`): tabla `pedidos` + `pedido_detalles`, importes calculados igual que una cotización (`Cotizaciones::calcular`). Estados: `pendiente` → `cotizado` (crea una cotización) → `vendido` (vende esa cotización, o registra una venta directa si no tenía) / `cancelado`. Clase `App\Pedidos`. Un pedido sin venta vinculada se puede eliminar desde el panel: sus renglones se borran en cascada y también desaparece del portal del cliente; la cotización, si existe, se conserva.
- **Contrato para el portal público** (otra aplicación sobre esta misma base):
  - Inicio de sesión: `clientes.email` + `clientes.portal_contrasena`, que es un hash **bcrypt** (`password_hash(..., PASSWORD_BCRYPT)`, prefijo `$2y$`). Verificar con `password_verify()` en PHP o `bcrypt.checkpw()` en Python. `NULL` = sin acceso. Nunca guardar ni leer texto plano.
  - Alta de pedido: `INSERT` en `pedidos` con `origen = 'portal'`, `usuario_id = NULL`, `estado = 'pendiente'`, folio `PED-<año>-<NNNN>` (máximo numérico del año + 1, reintentar si choca con la clave única) y renglones en `pedido_detalles` con `precio_unitario` = precio de lista (`productos.precio`) y `subtotal = cantidad × precio`. Llenar también `subtotal`, `descuento_pct` = `clientes.descuento_pct`, `descuento`, `aplica_iva` (1 si el cliente marcó «Solicitar factura»), `iva` (16 % sobre la base con descuento si `aplica_iva`) y `total` del encabezado. El descuento de la ficha solo se muestra si es mayor a 0. El administrador lo revisa y lo convierte desde el panel; puede cambiar la casilla de factura (IVA) al editar el pedido.
  - **Datos fiscales:** si el cliente pide factura y su ficha no tiene RFC, razón social, código postal, régimen fiscal o uso del CFDI, el portal abre un modal para capturarlos y actualiza `clientes.rfc`, `clientes.nombre_empresa`, `clientes.codigo_postal`, `clientes.regimen_fiscal` y `clientes.uso_cfdi`. El usuario MySQL del portal necesita `SELECT`/`UPDATE` sobre esas columnas (ver `scripts/crear_usuario_portal.sh`). El panel conserva la edición de esos datos en la ficha del cliente.
  - **Existencias:** el portal lee `productos.stock` (solo lectura, permiso por columna) para rechazar cantidades mayores a lo disponible. Nunca muestra la existencia; si el cliente intenta excederla, le indica la cantidad máxima de ese producto. El stock **no se descuenta al crear el pedido ni al cotizarlo**, solo al marcarlo como venta.

### Catálogo del sitio público (migración 053)

- **Qué se publica:** productos con `publicado_web = 1`, `activo = 1` y del negocio Soluciones en Acero (principal o en `producto_empresa`). Casilla «Publicar en el sitio web» en el formulario del producto; los productos nuevos NO se publican por omisión.
- **Qué muestra el sitio:** nombre, SKU, `descripcion` (la ficha técnica se arma con frases «Clave: valor.» y la línea «Tipo de uso: …»), `imagen` e `imagen_uso`. Nunca precio, costo ni existencias en el catálogo público.
- **Categorías** (`/admin/productos/categorias`): `slug` para la URL `/productos/<slug>` (se genera al crear y no cambia al renombrar), `descripcion`, `imagen` (portada) y `orden`. Una categoría sale en el sitio si tiene al menos un producto publicado.
- **Imágenes:** el sitio las pide por el servicio interno (`/public/image/<archivo>`) y sólo sirve las que pertenecen a productos o categorías publicados. Carga en bloque: `php scripts/importar_imagenes_web.php <carpeta con mapa.txt>`.

## 5. Respaldos y restauración

```bash
scripts/respaldar.sh /ruta/respaldos           # base + fotos + documentos fiscales + SHA256SUMS + manifiesto (retiene 14)
scripts/restaurar.sh /ruta/respaldos/AAAAMMDD-HHMMSS cotizaciones_restaurada   # verifica huellas; NO pisa una base con datos
pruebas/probar_respaldo.sh                     # ensayo completo respaldo → restauración → comparación
```
- Programa el respaldo con cron (diario 02:30) y **guarda una copia fuera del equipo**. El respaldo incluye `storage/documentos` (información fiscal).
- La restauración deja los archivos en una carpeta aparte: tú decides qué copiar y cuándo. Probada: mismas tablas, mismos registros y archivos idénticos.
- **Producción (clúster):** `scripts/respaldar_cluster.sh` respalda desde una computadora con `kubectl` (base + fotos + documentos fiscales; excluye los `.deb`).
  Está programado en el `crontab` de esta computadora (diario 02:30, carpeta `~/Documentos/respaldos-cotizaciones`, 14 copias, bitácora `respaldo.log`).
  Probado: la copia se verifica y se restaura (6 ventas, 3 reglas fiscales, 43 imágenes). **Copia también esa carpeta fuera del equipo.**
- En el clúster: `helm` trae plantillas **desactivadas** (`respaldo.enabled`, `fotoInventario.enabled`). El respaldo de archivos se hace con `respaldar.sh` desde un equipo con acceso.

## 6. Actualización y despliegue

`./deploy.sh` construye la imagen, la sube y hace `helm upgrade` (ver `DESPLIEGUE.md`). **Desde la Etapa 10 cada despliegue aplica las
migraciones solo**: el Deployment tiene un `initContainer` (`migrar-base`) que ejecuta `php scripts/migrar.php`, espera a MySQL y no toca una base vacía.

Antes de desplegar: `pruebas/ejecutar_todo.sh` (regresión completa) y un respaldo (`scripts/respaldar.sh`).
**Marcha atrás:** restaurar el respaldo en una base nueva y apuntar la aplicación a ella; cada migración trae su `NNN_reversion.sql` (úsala solo si sabes que no hay datos nuevos que perder).

Ensayo realizado: una base con el esquema original (16 productos) migró a la versión actual con los 8 scripts en orden, conservando sus datos; la segunda ejecución no cambió nada.
**Desplegado el 19-oct-2026** (revisión 7 de Helm): la base de producción tenía un esquema más antiguo que el local; por eso existe la migración `001`
(conserva la tabla antigua de ventas como `ventas_entregas_legado`). Resultado verificado en producción: 6 ventas por $304,232.86 = 6 ingresos = cotizaciones vendidas; inventario intacto. Pendiente antes de producción: volumen persistente para `storage/documentos` (ya está en el chart: `pvc-documentos.yaml`) y subir `proxyBodySize` solo si quisieras subir paquetes `.deb` por web (hoy se publican por script).

## 7. Seguridad (resumen)

- Solo rol administrador; **todas** las rutas se protegen en el backend (prueba automática de 149 rutas, con y sin sesión, y con un usuario sin permisos).
- Sentencias preparadas; contraseñas con bcrypt; formularios críticos con token de un solo uso (no se duplican cobros, gastos, entregas ni recepciones).
- Documentos fuera de `public/`, nombre aleatorio, validación de contenido (PDF/imagen/XML sin XXE), descarga solo autenticada y siempre como adjunto.
- `.htaccess` bloquea `storage/`, código, `.env`, `*.sql`, `*.md`, `composer.*`… (verificado con Apache real y con la imagen Docker).
- Operaciones sensibles (activar reglas fiscales, reabrir un mes, cambiar la configuración fiscal) exigen **contraseña y motivo** y quedan en `auditoria`.
- La aplicación de escritorio: contextIsolation, sandbox, sin Node en la página, solo HTTPS, permisos del navegador denegados.

## 8. Pruebas

`pruebas/ejecutar_todo.sh` ejecuta 28 suites (lógica PHP, flujos en navegador, auditorías de escritorio y celular, permisos, restauración de respaldos y
aplicación de escritorio) contra una base de **prueba**, nunca la real. Detalle por escenario en [`cambios/matriz-pruebas.md`](cambios/matriz-pruebas.md).

## 9. Limitaciones conocidas (honestas)

- **Los cálculos fiscales son una estimación administrativa** y deben validarse con el contador; régimen y flujo de efectivo están **por confirmar** (aviso visible).
  Los criterios de la estimación (sólo operaciones pagadas; el método PUE/PPD/por definir y los archivos adjuntos son informativos; activos fijos fuera) son de la plataforma, no texto de ley.
- El XML se lee documentalmente (UUID, RFC, total); **no se verifica el timbre ante el SAT**.
- No hay nota de crédito para el ajuste económico de una devolución; no hay depreciación de activos; no se calculan retenciones que tú hagas a terceros.
- Un solo rol (administrador); no hay roles granulares (decisión del usuario).
- Electron: solo Linux amd64, paquete sin firmar y sin actualización automática. No se probó en un teléfono físico ni con lector de pantalla real.
- Los respaldos de producción no están programados todavía (hay scripts y plantillas, sin activar).
