#OPENCODE.md

Proyecto: App web de para realizar generar la cotizacion de los productos de los dos negocios,

Rol de agente: Desarrollador web 12 anos de exp

Objetivo: crear app web de cotizacion de productos y con ello poder enviar via correo y exportar/descargar en pdf

Funcionalidades de la app:
-login y registro 
los usuarios que se registren seran admin
crud de usuarios
curd de clientes
crud de empresas o negocios
crud de productos de cada negocio
formulario con imagenes de los productos, seleccion de cantidad para contabilizar los productos de la cotizacion
precio de los productos y posibilidad de asignar un nuevo costo en caso que haya un costo diferente o de promocion para cierto cliente
listado de los productos solicitados y monto total de la cotizacion, adicional a esto considerar que se pueda agregar iva del 16%  y descuentos para ciertos clientes
botones para poder enviar la cotizacion por correo y/o export
tener un apartado de registros de cada pedido de acuerdo a los clientes de tal forma que se pueda tener un historico de los pedidos hechos por los clientes
en cada cotizacion debe haber indicaciones adicionales (condiciones de envio, compra) con respecto a la entrega y venta de productos y un textarea para comentarios adicionales en caso que se requieran

SECCION AÑADIDA (no estaba en la especificación original; viene del diseño de la carpeta design)
- seccion de notas personales: bitacora interna y privada de cada usuario
  * categorias: recordatorio de cliente, acuerdo de precios, tarea pendiente, nota general
  * cada nota tiene titulo, contenido, fecha/recordatorio opcional y referencia o cliente asociado
  * se puede fijar arriba del tablero y marcar como hecha
  * buscador por palabra, cliente o etiqueta y chips de filtro (todas, fijadas, recordatorios, acuerdos, tareas)
  * resumen con notas activas, fijadas y acuerdos
  * acciones: editar, fijar/desfijar, marcar hecha y eliminar (esta ultima con ventana modal de confirmacion)
  * una nota es de TODOS los administradores: el tablero de Notas es una sección compartida
    (una bitácora de equipo), y `usuario_id` sólo REGISTRA QUIÉN LA ESCRIBIÓ. Por eso la
    relación con usuarios es `ON DELETE RESTRICT`: borrar a un autor nunca borra la bitácora
  * entrada en el menu lateral (junto a Productos) y en la barra inferior de movil

los usuarios deberan tener como minimo 
Nombre
RFC
telefono
email
ubicacion
vip (esto para saber cuales son los clientes mas frecuentes)
tener en cuenta la proteccion de rutas

Todas las ventanas deben ser responsive
los usuarios deberan poder editar sus datos
las ventanas modales deben tener el mismo tipo de diseno



stack de tecnologias:
html
css3
sass
php
java script (puro)
base de datos y backend (indicame que datos adicionales necesitas para que pueda hacer la base de datos en mysql para usarse en php) o en su caso vamos por partes para la creacion de la base de datos en mysql para usarse en php
base de datos mysql
intervention image para subir fotos de los productos (formato cuadrado en el guardado de la imagen)


Preferencias generales:
textos en espanol
usar estructura y backend del proyecto /home/edgar/Documentos/programacion/canastillasWep
los estilos deben ser a criterio de la ia


Preferencias diseno:
basate en el documento html del diseno que tienes en la carpeta design del proyecto

Preferencias estilos:
colores del diseno
usar medidas en rem
uso buenas practicas de maquetacion, uso de flexbox, grid layout
que la web sea responsiva

Preferencias codigo: 
html semantico
usar let y const no usar var
no usar alert, confirm o prompt dodo el feedback debe ser visual en el dom
toda alerta o ventana modal que aparezca debe tener el mismo estilo en la web
no usar innerhtml, usar appendchild o previamente creado un elemento con document.create element
cuidado con olvidar prevenir el default en los eventos submit o click
prioriza el codigo que sea legible y mantenible
documenta el codigo
si el agente tiene dudas, que revise las especificaciones del proyecto y si no que pregunte al usuario.

Estructura de archivos:
carpeta (design)
OPENCODE.md

---

APENDICE — cómo quedó interpretada la especificación (fases 4 y 5)

Cotizador (formulario de cotizacion)
  * El catálogo de productos se muestra con la FOTO de cada producto y se filtra en pantalla;
    al elegir un producto se agrega un renglón con cantidad.
  * `productos.precio` es el PRECIO DE LISTA, fijo y de sólo lectura. Cada renglón trae un
    "precio de la cotización" editable, que por defecto viene con el precio acordado con ese
    cliente (si existe) o con el de lista.
  * Precio por cliente (lo pedido en "nuevo costo en caso de costo diferente o de promoción"):
    si el precio escrito es distinto del de lista y NO se marca la casilla
    "No recordar este precio", el importe queda guardado para ESE cliente y la próxima cotización
    viene prellenada. Si se marca la casilla, el precio sólo vale para esa cotización.
    Un importe IGUAL al de lista no se guarda: eso no es un precio especial. Los precios
    especiales nunca se borran solos.
  * Descuentos: descuento por renglón (cada producto) y descuento global % de la cotización,
    precargado con el descuento de la ficha del cliente y editable en el momento.
  * I.V.A. federal del 16 % opcional con un casilla; el resumen sigue el orden del diseño:
    subtotal bruto → descuentos → base gravable → I.V.A. → total + importe con letra.
  * Folio automático `FOL-<año>-<NNNN>`, asignado dentro de la misma transacción que guarda la
    cotización, calculado con el folio más alto del año (así, si se borra una cotización, el
    siguiente folio sigue siendo correcto).
  * Condiciones de envío, condiciones de compra y un textarea de comentarios adicionales.

Salida de la cotización (PDF)
  * "Exportar PDF" genera el archivo con dompdf a partir de `templates/pdfCotizaciones.php`.
    (El envío por correo con PHPMailer existió en versiones anteriores y fue retirado: hoy la
    única salida del documento es el PDF descargable.)
  * El histórico es la lista de las cotizaciones de TODOS los clientes, con filtros por
    folio/cliente/alias/RFC, negocio, cliente, estado y rango de fechas, más estadísticas.

---

SECCION AÑADIDA (no estaba en la especificación original; grupo «Herramientas personales» del menú lateral)
- herramienta «Calendario»: recordatorios y eventos
  * calendario del MES ACTIVO con botones para navegar entre meses y entre años
    (‹‹ año, ‹ mes, mes ›, año ››) y botón «Hoy» para regresar al mes en curso
  * al hacer clic sobre un día, ese día queda seleccionado y se muestran SUS eventos
    y el formulario para capturar uno nuevo (la fecha viene precargada con el día elegido)
  * datos del recordatorio o evento: fecha (por defecto la del día seleccionado),
    nombre del evento (obligatorio), descripción en textarea (opcional),
    negocio (opcional, de las empresas del CRUD), nivel de importancia
    (bajo / medio / alto) y hora del evento (opcional: vacía = todo el día)
  * botón «Guardar»; cada evento se edita y se elimina (ésta, con ventana modal
    de confirmación, nunca window.confirm)
  * la rejilla marca el día de hoy, el día elegido y, con un punto de color,
    los días que ya tienen eventos (el color = nivel más alto de ese día)
  * resumen del mes (eventos, con hora, importancia alta) y agenda completa
    agrupada por día, que lleva a cada fecha con un clic
  * es COMPARTIDA como el resto de herramientas personales: `usuario_id` sólo
    REGISTRA QUIÉN lo capturó; la relación con usuarios es `ON DELETE RESTRICT`
  * tabla nueva `calendario_eventos` (migración 028); entrada en el menú lateral
    junto a «Notas personales» y en el cajón del celular; en el celular se usa
    completa (no en modo informativo), para poder capturar desde el teléfono

---

SECCION AÑADIDA — Exportaciones PDF con avance (2026-11-27)

- Toda exportación PDF muestra una capa bloqueante con «Generando PDF…», tiempo
  transcurrido y avance de descarga; al terminar abre el archivo sola:
  pestaña nueva en el navegador, visor del sistema en escritorio y puente
  `Acero360Android.guardar(...)` en la app Android Acero 360.
- La app nativa Acero Entregas usa una capa global equivalente mientras
  `generandoPdf` está activo, con opción de cancelar.
- El comportamiento vive en `src/js/modulos/pdfExport.js`, la plantilla
  `templates/pdfOverlay.php` y `src/scss/layout/_pdf.scss`; los enlaces PDF se
  detectan por ruta, `formato=pdf`, `inline=1` o `data-pdf`.
- Editor, Redactor y SheetFlow comparten la misma capa y su avance real.

SECCION AÑADIDA — Compras por cliente (2026-11-27)

- Nueva pestaña «Compras» en la ficha del cliente: ventas, piezas, subtotal,
  IVA, total, ticket promedio y productos comprados por mes, año, rango o todo
  el histórico; incluye PDF con los mismos filtros.
- Sólo cuenta ventas registradas. Las canceladas y las cotizaciones no vendidas
  quedan fuera. Clase `VentasCliente` y vista `views/admin/clientes/compras.php`.

SECCION AÑADIDA — Proyectos de entrega (2026-11-27)

- Nuevo módulo «Proyectos de entrega» (migración 061): compromiso por cliente
  y negocio, partidas por producto y vínculo opcional de ventas
  (`ventas.proyecto_id`). El avance se calcula al vuelo con las ventas
  registradas y sus entregas; no se captura dos veces.
- Se muestran comprometido, vendido, entregado, por entregar, por vender,
  devoluciones y excedentes. Una venta pertenece a un solo proyecto.
- Pantallas: listado, alta/edición, detalle, vinculación de ventas, pestaña
  «Proyectos» de la ficha del cliente y PDF del estado del proyecto.
- Acero Entregas muestra el proyecto en pendientes y detalle.

SECCION AÑADIDA — Catálogo y listas 2026 (2026-12-01)

- Catálogo para distribuidores: **una hoja tabloide vertical (11 × 17 in) por
  negocio**, sin portada aparte. Muestra los productos activos que ya tienen
  imagen (diseño/foto lista) con foto, código, categoría y nombre; no lleva
  costos, precios, IVA ni solicitud de acceso al portal. La retícula se adapta
  al número de productos y los huecos se completan con la tarjeta de calidad.
- Lista de precios: **tabloide vertical de tres hojas** (dos si el negocio no
  tiene portal). La primera lleva todos los productos y precios de lista + IVA;
  la segunda es la hoja del portal de clientes, con URL, QR, pasos y solicitud
  de acceso por WhatsApp; la tercera reúne las notas comerciales: precios +
  IVA 16%, ventas de contado, compra mínima para distribuidores por zona de
  entrega y condiciones para registros o tapas metálicas fuera de catálogo.
- Portales: Soluciones en Acero permite hacer pedidos en
  `https://solucionesenacero.iguzman.com.mx/`; Canastillas de la Baja permite
  consultar pedidos en `https://www.canastillasdelabaja.com/` y aclara que ahí
  no se realizan pedidos. La configuración vive en `clases/Portales.php`.
- Dirección de arte tomada del sitio de Soluciones en Acero: carbón
  `#0f1114`, naranja `#f37736`, azul acero `#124d84`, Barlow Condensed e
  Inter incrustadas desde `public/fonts/`.
- Referencias generadas con Google Stitch en `design/catalogo-2026/` (carpeta
  local ignorada por git). El PDF final se maqueta con tablas compatibles con
  dompdf; no se usa el HTML de Stitch directamente.
- Las categorías con «prueba» en el nombre se excluyen de catálogo y listas.
