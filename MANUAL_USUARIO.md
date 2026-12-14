# Manual de usuario — Acero 360

> También está dentro de la plataforma: menú **Ayuda**. Generado desde `includes/manual.php`.

## Contenido

1. Empezar
2. Clientes y productos
3. Compras de un cliente
4. Proyectos de entrega
5. Cotizaciones
6. Pedidos
7. Operación Comercial
8. Inventario
9. Compras y proveedores
10. Anotar un gasto y subir su factura
11. Facturación y cobro de una venta
12. Resumen del mes y cierre
13. Impuestos (solo informativo)
14. Estadísticas
15. Notas personales
16. Calendario
17. Redactor
18. SheetFlow
19. Editor
20. Archivo
21. Aplicación de escritorio
22. Almacenamiento y respaldos
23. Cuidados con tu información
24. Centro de seguimiento
25. Acerca de Acero 360
26. Palabras que verás

---

## 1. Empezar

Acero 360 sirve para cotizar, vender, entregar, llevar tus gastos y saber más o menos cuánto vas a pagar de impuestos. Todo se hace desde el menú de la izquierda (en el celular, desde el botón de abajo a la derecha).

### Entrar

1. Abre la página e inicia sesión con tu correo y contraseña.
2. Si olvidaste la contraseña, cámbiala en «Usuarios y perfil».

### El panel

1. Arriba están «Ventas por negocio»: cada tarjeta trae las ventas que se hicieron en el periodo, con su IVA y con cuántas ventas, y «Ver ventas» abre ese listado.
2. Debajo va «Impuestos», con el preliminar del periodo y los impuestos por pagar en la misma tarjeta; «Ver preliminar» abre el desglose mes por mes.
3. «Pendientes de atender» junta las cuatro listas del día: ventas por cobrar o por facturar (con el nombre o alias del cliente y el importe con IVA), gastos por pagar (con su nombre y su importe con IVA), ventas por entregar (con su botón de «Seguimiento») y incidencias de logística o entrega (con su botón de «Atender»).
4. «Productos más vendidos» trae los 4 que más vendiste en el mes, con su código, su foto y el importe de venta; «Productos con existencias bajas» avisa cuáles están agotados, con existencia negativa o por debajo de su mínimo (los más urgentes primero). El número de la existencia sale en rojo cuando ya no queda nada y en naranja cuando quedan pocas.
5. «Últimos documentos» lista las últimas 5 cotizaciones y las últimas 5 ventas, cada una con su botón de PDF; y al final «Indicadores del periodo» resume ventas, cotizaciones, cobros, facturación, entregas, devoluciones, gastos y avisos, cada uno abriendo los registros que lo forman.
6. Cada tarjeta de producto abre su ficha, y las de existencias te llevan al inventario con el producto listo para ajustarlo.

### Moverte por el menú

1. «Nueva cotización», «Histórico», «Clientes» y «Productos» son lo de todos los días.
2. Debajo de la línea están Operación Comercial, Contabilidad, Impuestos, Inventario y Compras y proveedores (un solo apartado). Operación Comercial reúne en un solo lugar la preparación de pedidos, el seguimiento de entregas y las ventas (pestañas arriba).

### Exportar a PDF

1. Al pulsar cualquier botón de PDF aparece una capa con «Generando PDF…», el tiempo transcurrido y, cuando el servidor empieza a enviar el archivo, el porcentaje de descarga.
2. Al terminar, el PDF se abre solo. En el navegador sale en una pestaña nueva; en Android se guarda en Descargas y se abre con la app disponible; en la app de escritorio se abre con el visor del sistema.
3. Si algo falla, la capa se cierra y aparece un aviso con el motivo. También puedes cancelar mientras se genera.

### Burbujas de ayuda

1. Deja el cursor sobre cualquier botón, pestaña o campo y, medio segundo después, aparece una burbuja que explica qué hace.
2. Con teclado funciona igual al llegar con la tecla Tab. Escape la cierra.

> **Consejos**
> - Si algo no se ve actualizado, recarga la página con Ctrl + Shift + R.

---

## 2. Clientes y productos

Antes de cotizar necesitas a quién y qué ofrecer.

### Dar de alta un cliente

1. Clientes → «Nuevo cliente». Escribe su nombre y, si quieres, correo, teléfono y RFC.
2. Guarda. Ya aparece al cotizar.

### Dar de alta un producto

1. Productos → «Nuevo producto». Pon nombre, precio de lista, unidad y una foto.
2. Las existencias (cuántas piezas tienes) se manejan en Inventario.

### Exportar catálogo y lista de precios

1. Catálogo de productos → «Exportar catálogo de productos» genera un PDF tabloide vertical para distribuidores: **una hoja por negocio** con los productos activos que ya tienen imagen/diseño, foto grande, código, categoría y nombre. No muestra costos, precios ni IVA, ni solicita acceso al portal. La cabecera es oscura, el cuerpo claro y al pie va el portal de clientes.
2. «Exportar lista de precios» abre una ventana para elegir el negocio. El PDF también es tabloide vertical y trae tres hojas: la lista con imagen, código, nombre, unidad, precio de lista y el aviso de que los precios no incluyen IVA (16%); la hoja del portal del negocio, con un QR y los pasos para **solicitar acceso** por WhatsApp; y una hoja de **notas comerciales** con precios + IVA 16%, ventas de contado, compra mínima para distribuidores según la zona de entrega (de 10 a 150 piezas) y condiciones para registros o tapas metálicas fuera de catálogo (pedido mínimo de 20 piezas, entrega de 2 a 3 semanas y sin cancelaciones).
3. En Soluciones en Acero la hoja del portal invita a **hacer pedidos en línea** (`solucionesenacero.iguzman.com.mx`). En Canastillas de la Baja invita a **consultar los pedidos** (`www.canastillasdelabaja.com`) y aclara que en esa plataforma no se realizan pedidos.
4. El catálogo solo imprime productos activos con imagen (diseño/foto lista); la lista de precios incluye todos los productos activos del negocio. Si un producto está asignado a varios negocios, aparece en el catálogo y en la lista de cada uno. Los productos de categorías de prueba no se imprimen.

> **Consejos**
> - Un producto inactivo no se puede cotizar ni vender, pero se conserva su historial.

---

## 3. Compras de un cliente

En la ficha de un cliente puedes ver cuántas ventas le hiciste y qué productos te compró en un mes o en un año.

### Abrir el reporte

- Clientes → abre la ficha del cliente → pestaña «Compras».

### Elegir el periodo

1. Usa los botones «Este mes», «Mes anterior», «Este año», «Año anterior» o «Todo», o elige un mes, un año o un rango de fechas.
2. También puedes filtrar por negocio y ordenar los productos por piezas o por importe.

### Leer el resultado

1. Arriba están las ventas, las piezas, el total vendido y el ticket promedio. Debajo aparece cada producto con sus piezas, en cuántas ventas salió, su importe y su porcentaje.
2. La tabla final lista las ventas del periodo; cada folio abre el expediente de la venta.
3. «Exportar PDF» descarga el mismo reporte con los filtros elegidos.

> **Consejos**
> - Sólo cuentan las ventas registradas: las canceladas y las cotizaciones que aún no se venden no aparecen como venta.

---

## 4. Proyectos de entrega

Un proyecto es un compromiso del cliente para una obra (por ejemplo, 2,000 canastillas para la vialidad X). No es una venta ni una entrega: sirve para saber cuánto se comprometió, cuánto se ha vendido y cuánto se ha entregado.

### Crear el proyecto

1. Menú → «Proyectos de entrega» → «Nuevo proyecto». Elige el cliente y el negocio, ponle nombre y, si quieres, fecha de inicio y fecha compromiso.
2. Agrega una o varias partidas: producto y cantidad comprometida. Por ejemplo, canastillas C-1 y C-3.

### Vincular las ventas

1. Abre el proyecto y pulsa «Vincular ventas»: aparecen las ventas del mismo cliente y negocio que todavía no tienen proyecto.
2. Marca una o varias y confirma. Si la venta nació desde el proyecto con «Nueva venta del proyecto», queda vinculada sola.
3. Una venta pertenece a un solo proyecto. Si un cliente necesita dos proyectos en una misma compra, registra dos ventas.

### Registrar las entregas

- Las entregas se registran como siempre, desde la venta en web o desde Acero Entregas. No se capturan dos veces: al vincular la venta, sus entregas ya registradas cuentan solas.

### Leer el avance

1. El detalle muestra el comprometido, el vendido, el entregado, lo que falta por entregar y lo que falta por vender.
2. «Faltan 1,500» es lo que falta para completar el proyecto; «por vender» es lo que todavía no tiene venta y «por entregar de lo vendido» es lo que ya se vendió pero no ha salido.
3. La tabla por producto muestra el avance de cada partida y los productos que se vendieron fuera de las partidas.
4. «Exportar PDF» genera el estado del proyecto para compartirlo con el cliente.

> **Consejos**
> - El proyecto no mueve inventario ni contabilidad: la venta sigue siendo la que descuenta existencias y genera el ingreso.
> - Puedes pausar, completar o cancelar un proyecto. No se elimina si tiene ventas vinculadas, para conservar el historial.
> - Si un producto se vendió fuera de las partidas, aparece como adicional y no cuenta para el compromiso; agrégalo al proyecto si debe contar.

---

## 5. Cotizaciones

Una cotización es el precio que le das a un cliente antes de que compre.

### Crear una cotización

1. «Nueva cotización». Elige el negocio que la emite y el cliente.
2. Agrega productos del catálogo con su cantidad (puedes cambiar el precio o poner descuento).
3. Guarda. El PDF se descarga con el botón «PDF» del detalle y sale con el logotipo del negocio.

### Cuando el cliente acepta

1. Cambia su estado a «Vendido». Eso crea la venta, descuenta del inventario y registra el ingreso en Contabilidad.
2. Si el cliente no acepta, márcala «Cancelada».

> **Consejos**
> - Estados: Pendiente (esperando respuesta), Vendido (ya es venta), Cancelado.
> - Para repetir una cotización parecida usa «Duplicar».

---

## 6. Pedidos

Aquí se anotan los pedidos que hacen los clientes, separados por negocio, antes de convertirlos en cotización o en venta.

### Anotar un pedido

- Menú → «Pedidos» → «Crear pedido». Elige el negocio y el cliente (de tu directorio), carga los productos con la cantidad que pidió y guarda. Los precios salen de la lista o del precio especial del cliente; el descuento global de su ficha se precarga al elegirlo.
- La casilla «El cliente solicitó factura (aplica I.V.A. 16 %)» controla el IVA: si está marcada, el pedido lleva IVA y se muestra el desglose; si no, la venta es sin IVA. Puedes cambiarla al editar un pedido pendiente.
- Si el cliente pidió factura desde el portal y no tenía datos fiscales, el portal se los pidió y los guardó en su ficha. Puedes revisarlos o corregirlos en Clientes → Editar.

### Convertir un pedido

1. En la tabla, «Cotización» crea una cotización pendiente con los mismos productos.
2. «Venta» lo vende: si ya tenía cotización, esa cotización pasa a vendida; si no, se registra una venta directa. En ambos casos se descuenta el inventario.
3. La columna «Existencias» avisa si no alcanza el inventario para surtirlo.

> **Consejos**
> - Estados: Pendiente, Cotizado, Vendido, Cancelado.
> - Sólo un pedido pendiente se puede editar.

---

## 7. Operación Comercial

Un solo apartado para vender, preparar, entregar y dar seguimiento: arriba tiene tres pestañas —Preparación de pedidos, Entregas por cliente y Ventas— y cada venta tiene un expediente único con todo lo que pasó después de venderla.

### Anotar una venta directa

1. Operación Comercial → pestaña «Ventas» → «Nueva venta». Elige negocio, cliente, fecha y los productos (el cliente se busca escribiendo: nombre, empresa, alias o RFC).
2. Al guardar se descuenta el inventario y nace el ingreso en Contabilidad.

### Consultar el histórico de ventas

1. Menú → «Histórico de ventas», debajo de «Histórico de cotizaciones». Reúne ventas directas y cotizaciones vendidas con los mismos filtros del histórico de cotizaciones: búsqueda, negocio, cliente, estado y fechas.
2. Es una vista de consulta: abre el expediente de cada venta. Para entregar, facturar o cobrar usa la pestaña «Ventas» de Operación Comercial.

### Ver lo que hay que entregar

1. Pestaña «Preparación de pedidos» → marca los pedidos que quieras (o «seleccionar todas») y pulsa «Mostrar en pantalla».
2. Verás juntos los productos agrupados (por ejemplo 5 + 2 = 7 piezas del mismo producto) y los pedidos por cliente. No hay fases que controlar: es solo para ver y alistar.
3. Cada fila trae «Entregar» para ir directo al formulario, sin pasar por la pantalla completa.
4. Si quieres volver a abrir esa selección, «Guardar esta vista»; aparece en «Vistas guardadas».

### Registrar una entrega

1. Desde la fila del pedido pulsa «Entregar» (en Preparación, en Ventas o en Entregas por cliente): se abre el formulario en ventana modal. También puedes hacerlo desde el expediente de la venta, con «Registrar entrega».
2. Escribe cuántas piezas entregaste, puede ser parcial, y confirma. Lo que quede en cero sigue pendiente.
3. Si quieres dejar constancia, adjunta una o varias FOTOS DEL ACTA (JPG, PNG o WebP, hasta 15 MB cada una y un máximo de 8): se comprimen antes de enviarlas cuando el navegador puede y el servidor vuelve a reducirlas; se guardan con la entrega y se ven en la pestaña «Entrega y acta».
4. Si las fotos no traen GPS, en esa misma sección puedes pegar el enlace de Google Maps, unas coordenadas o la dirección de la entrega. La ubicación de los metadatos de la foto siempre tiene prioridad.

### El acta de entrega

1. En la fila de Ventas, el botón «Acta» descarga el PDF de todas las entregas de esa venta.
2. Dentro del expediente, «Acta de entrega» descarga todas y «Acta de esta entrega» descarga solo una entrega.

### Seguir una venta (incidencias y devoluciones)

1. En Ventas, «Expediente» abre la ventana única de la venta con cinco pestañas: Resumen (el documento), Entrega y acta, Incidencias y devoluciones, Facturación y cobro, e Historial.
2. Arriba están las acciones: registrar entrega, acta, incidencia, devolución, facturar o cobrar, PDF de la venta y editar. Cada una lleva a la sección o abre el formulario en modal.
3. «Producto faltante» o «incompleto» (p. ej. se vendieron 10 y se entregaron 8): las piezas que faltan REGRESAN AL INVENTARIO y, si ya hay factura, hay que cancelarla y subir la correcta sólo por lo entregado.
4. «Producto dañado», «cambio» o «devolución»: sólo quedan notificados, NO mueven el inventario; el sistema lleva la cuenta de lo que se le debe al cliente y lo marca como entregado cuando lo entregues.
5. Si hay que corregir la factura, se hace desde la misma incidencia: se dan de baja los documentos actuales y los nuevos traen folio, UUID, fecha y montos a contabilidad (si el cobrado quedó de más, se avisa).

> **Consejos**
> - El seguimiento de entregas ya no es otra pantalla: en Ventas usa los filtros «Todas», «Por entregar», «Entregadas», «Con incidencias» e «Incidencias abiertas».
> - Se puede vender aunque el inventario esté en cero: queda en negativo y se corrige al recibir mercancía.
> - La factura manda en contabilidad: si la venta y la factura quedaron con importes distintos, el expediente y el listado de ingresos lo marcan.

---

## 8. Inventario

Cuántas piezas tienes de cada producto y por qué cambió.

### Ver existencias

- Inventario lista cada producto con su cantidad. Cada venta, compra recibida o ajuste deja un movimiento con su motivo.

### Corregir una cantidad

- Haz un ajuste e indica el motivo (por ejemplo «conteo físico»). Siempre queda registrado quién y cuándo.

> **Consejos**
> - Puedes descargar el inventario en PDF o Excel.

---

## 9. Compras y proveedores

Es un solo módulo con ocho pestañas: Resumen, Compras y pedidos, Recepciones, Proveedores, Catálogo, Facturas, Pagos y Categorías. Una compra se captura una sola vez y desde ahí se recibe, se factura y se paga, sin repetir datos en Contabilidad.

### Dar de alta un proveedor

1. Pestaña «Proveedores» → «Nuevo proveedor». Un proveedor puede venderte distintas cosas: el tipo de compra se elige en cada compra, no en el proveedor.
2. Un proveedor inactivo ya no aparece en compras nuevas, pero su historial se conserva. Si tiene compras no se puede eliminar: desactívalo.

### Catálogo de semiterminados por proveedor

1. Pestaña «Catálogo» → «Nuevo producto»: elige el proveedor y captura nombre, descripción, código y costo unitario de compra. Un proveedor puede tener muchos; el mismo artículo puede existir en otro proveedor con otro costo.
2. No se repiten nombre ni código dentro del mismo proveedor. No se borran: «Desactivar» deja de ofrecerlos en compras nuevas y se conservan en el historial (puedes reactivarlos).
3. Opcional: en la ficha del producto, «Relacionar» con tus productos propios, para saber qué semiterminado de qué proveedor se usa en cada uno (también se ve desde la edición del producto propio). Son cosas distintas: cada uno conserva su código y costo.
4. Cambiar el costo del catálogo no altera compras anteriores y queda en la bitácora.
5. Se puede llenar desde una factura: en «Compras inteligentes» (y en el formulario de gasto), la lista «Conceptos sin producto equivalente» trae el botón «Agregar al proveedor» y da de alta el renglón ahí mismo con el precio del documento.

### Comprar producto semiterminado para vender

1. «Nueva compra» → tipo «Producto semiterminado» → elige primero al proveedor. Cada partida ofrece solo los productos activos del catálogo de ese proveedor: al elegir uno se llenan solos el nombre, el código y el costo. Solo escribes la cantidad; el importe de cada partida (cantidad × costo) y el total se calculan solos.
2. Si el producto está relacionado con un único producto propio, se propone también. Si no lo está, elige a cuál corresponde o déjalo para después en el detalle de la compra. El nombre y el precio de venta de tu catálogo no cambian.
3. El costo viene bloqueado. Si de verdad esta vez pactaste otro precio, usa «Cambiar costo»: queda el precio final usado, se avisa cuál era el del catálogo y queda en la bitácora.
4. El IVA no se calcula solo: captúralo, o usa «Calcular 16 % del subtotal» y corrígelo si hace falta. El total de la compra es el subtotal más ese IVA.
5. ¿El producto no está en el catálogo? Elige «Otro / fuera del catálogo» y escríbelo, o agrégalo antes al catálogo.
6. Cada compra guarda una copia del nombre, código y costo usados: si luego cambias el costo en el catálogo o desactivas el producto, las compras anteriores no se alteran.

### Comprar materiales, insumos y consumibles

1. «Nueva compra» → tipo «Material, insumo o consumible» (pintura, thinner, discos, guantes, soldadura, varilla, lámina…).
2. No necesitas crear productos. Si es un consumible, déjalo en «Consumible (sin inventario)». Si quieres llevar existencias (varilla, lámina), elige «Controlar en inventario» y escribe el nombre del material: queda aparte de los productos para venta.

### Recibir la mercancía

1. Detalle de la compra → «Registrar recepción», o pestaña «Recepciones». Captura lo que realmente llegó; puedes recibir por partes.
2. Pedir no cambia las existencias: solo la recepción confirmada. Reenviar el formulario no suma dos veces.
3. Lo recibido de un semiterminado queda «por terminar» y todavía no se puede vender. Cuando lo termines, en «Recepciones → Semiterminados por terminar» usa «Pasar a disponibles». Si llegó ya terminado, márcalo al recibir.
4. No se acepta más de lo pendiente, salvo que marques «Llegó más de lo pendiente» (queda en la bitácora).

### Factura (CFDI) y comprobantes

1. En el detalle de la compra, «Factura y comprobantes» → adjunta el XML del CFDI, el PDF o una foto. La compra se envía a Contabilidad una sola vez como un gasto; si la factura llega después, se asocia al mismo gasto.
2. Solo un XML con estructura de CFDI y timbre la deja «Con CFDI». Un PDF o una foto no cuentan como CFDI. Si no hubo factura, marca «Sin factura».
3. Adjuntar el XML del CFDI (descargado del SAT) deja la revisión fiscal en «validado»: el comprobante es auténtico. Un PDF o una foto no cuentan como CFDI y la dejan «por validar» para tu contador. El mismo UUID no se puede usar en dos compras.

### Pagos al proveedor

1. En el detalle de la compra, «Pagos al proveedor» → registra el pago, completo o parcial. Reduce el saldo pendiente y no crea otro gasto.
2. Si te equivocas, «Cancelar pago» con motivo: el pago queda en el historial y el saldo se recupera.

### Ver pendientes y reportes

1. «Resumen» muestra lo que falta recibir, las piezas por terminar, las facturas pendientes y lo que debes. «Compras y pedidos» filtra por proveedor, fechas, categoría, tipo, recepción, factura y pago.
2. El expediente de cada proveedor (pestaña «Proveedores» → su nombre) reúne sus compras, recepciones, facturas, pagos y saldos.

### Corregir

- Una compra se edita o cancela mientras no tenga recepciones, pagos ni gasto vigente. Para corregir existencias usa «Corregir cantidad» en «Recepciones»: pide una razón y queda en la bitácora.

### Historial anterior

- Las «entregas anteriores» con foto que se registraban antes solo se muestran, como historial, en el expediente del proveedor que las tenga. Las compras nuevas se hacen con «Nueva compra».

> **Consejos**
> - El costo de cada compra queda guardado tal como se compró: si cambia el costo actual de un producto, las compras anteriores no se alteran.
> - Actualizar el costo actual del catálogo es una opción aparte al recibir; nunca cambia el precio de venta.
> - El IVA de la compra no se calcula: captúralo solo si lo conoces; si lo dejas vacío queda como «no especificado».

---

## 10. Anotar un gasto y subir su factura

Un gasto es cualquier cosa que pagas para trabajar: material, gasolina, renta, honorarios.

### Las 6 preguntas

1. Contabilidad → Gastos → «Anotar un gasto».
2. ¿En qué fue? · ¿A quién le pagaste? · ¿Cuándo fue? · ¿Cuánto pagaste en total (con IVA incluido)? · ¿Ya lo pagaste? · ¿Te dieron factura?
3. La plataforma separa sola el subtotal y el IVA. Si no tiene IVA, elige «No tiene IVA».

### ¿A quién le pagaste? (proveedores)

1. En «Pagado a» elige «Proveedor» y escribe en el campo de búsqueda: filtra tu directorio por nombre o por RFC y muestra los dos datos en la lista. Al elegirlo, el campo queda con el nombre y el RFC del proveedor y el gasto queda ligado a esa ficha.
2. Si lo que escribes no corresponde a ningún proveedor, aparece el botón «¿No existe…? Regístralo». Te lleva al alta con ese nombre y con el RFC de la factura precargados y, al guardarlo, vuelves al gasto con todo lo que ya habías capturado y el proveedor nuevo ya elegido (los archivos adjuntos sí hay que volver a subirlos: el navegador no los conserva).
3. Si eliges «Estación de servicio» u «Otro», escribes a mano a quién pagaste; esos gastos no quedan ligados a una ficha del directorio.

### Conceptos sin producto equivalente

1. Si la factura la leíste con «Registro Compra Inteligente», arriba del formulario aparece la lista de renglones que NO coinciden con tu catálogo. Nada se ha guardado todavía.
2. Cuando el que emitió la factura ya es tu proveedor, cada renglón trae el botón «Agregar al proveedor»: da de alta ese producto en EL CATÁLOGO DE ESE PROVEEDOR con el nombre, el código (SKU) y el precio de la factura, sin salir de la pantalla (no se pierde lo que ya capturaste).
3. La próxima vez que leas una factura de esa misma persona, esos renglones ya se reconocen solos y dejan de aparecer en la lista. Si ya existía, el botón lo dice y no lo duplica.
4. El otro botón, «Buscar en el catálogo», sigue ahí para ligar el renglón a un producto propio si también lo vendes.

### Subir la factura

1. Pulsa «Archivo de la factura o comprobante», de la misma sección: se abre una ventana —igual que en «Registro Venta Inteligente»— donde eliges uno o varios archivos (PDF, XML, JPG, PNG o WebP). Se detecta solo qué es cada uno.
2. También puedes subirlos después desde el detalle del gasto, en «Facturas y comprobantes». Cada archivo tiene «Ver»: el PDF se abre en una ventana, el XML muestra sus datos (folio, UUID, emisor, total y conceptos) y desde ahí también se descarga.
3. Si subes el XML de la factura, se leen sus datos (folio fiscal, importes) y avisa si algo no cuadra.
4. Si el XML es un complemento de pago (CFDI tipo P), se guarda como complemento y «Ver» muestra el monto real del pago: el Total 0.00 del comprobante es normal, el importe está en los pagos relacionados.

### Pagar en parcialidades y complemento de pago

1. Abre el gasto y usa la tarjeta «Facturación y pago»: muestra Factura → Pago → Complemento, con el total, lo abonado y el saldo.
2. Pulsa «Registrar abono»: el importe viene con el saldo; si pagas una parte, escríbelo y el gasto queda en «Pago parcial». Solo pasa a «Pagado» cuando la suma cubre el total.
3. Si la factura es PPD o su método está por definir, cuando el proveedor emita el complemento pulsa «Leer complemento (XML)». La revisión muestra el monto real del pago y lo vincula con el abono; si no existe, ofrece registrarlo.
4. Un abono se cancela con motivo y el saldo vuelve a subir. Si el gasto nació de una compra, sus pagos se gestionan desde la compra.

### Los cuatro datos del CFDI

1. Cuando el gasto es «Con factura», aparecen cuatro campos: «Uso del CFDI» (para qué se usó: adquisición de mercancías, gastos en general, mobiliario…), «Método de pago del CFDI», «Forma de pago del CFDI» (efectivo, transferencia, tarjeta…) y «Tipo de comprobante (CFDI)» (una factura normal es «Ingreso»).
2. El método de pago tiene tres opciones: «PPD · Pago en parcialidades», «PUE · Pago en una sola exhibición» y «Por definir (aún no se decide)», que es la que queda si todavía no sabes cómo se pagará.
3. Si el gasto es «Sin factura», esos cuatro campos no se guardan: no hay comprobante del que hablar.
4. Los cuatro se autocompletan con los que trae la factura —sube el XML en el mismo formulario o usa «Registro Compra Inteligente»— y se pueden corregir a mano. Si el documento no trae alguno, queda vacío para que lo captures.

### Más detalles

- «Más detalles (opcional)» tiene categoría, cómo pagaste, folio fiscal, repartir entre negocios y notas. No hace falta llenarlo.

### Pagarlo después

1. Si lo dejaste como «lo debo todavía», en la lista de Gastos pulsa «Pagar» en su fila: el formulario se abre en una ventana con el saldo precargado. También puedes abrir el gasto y registrar el abono desde su detalle.
2. Los chips «Todos · Por pagar · Parciales · Pagados · Sin comprobante» filtran la lista; los gastos que vienen de una compra se pagan desde la compra.

### Eliminar un gasto (captura equivocada)

1. En el detalle del gasto, «Eliminar gasto» pide un motivo. El gasto se borra junto con sus documentos y deja de sumar en contabilidad, en el cierre del mes y en la estimación fiscal.
2. La copia queda 90 días en Ajustes → Papelera por si necesitas restaurarla; después se borra definitivamente. Los archivos adjuntos no se restauran.
3. También puedes borrar varios desde la lista marcándolos y usando «Eliminar seleccionados».
4. En el filtro «Cancelados» sólo aparecen registros antiguos que quedaron marcados antes de este cambio; también se pueden eliminar desde la lista.

### Que la plataforma lea la factura

1. Contabilidad → Gastos → «Leer factura». Sube el XML (lo mejor: datos exactos), el PDF o una foto.
2. Aparece una pantalla de revisión con lo que se leyó, qué tan seguro es cada dato y el aviso de discrepancias o duplicados. Corrige lo necesario y marca «Revisé este dato» en lo dudoso.
3. Nada se guarda hasta que pulsas «Confirmar datos». Puedes asociar el documento a un gasto o venta que ya existe (sin duplicarlo) y queda registrado quién confirmó y cuándo.
4. El folio de la factura (p. ej. A-123) y el UUID son datos distintos. Si no se puede leer el archivo, captura los datos a mano en la misma pantalla.

> **Consejos**
> - Solo los gastos ya pagados se restan de tus impuestos; el archivo o el CFDI adjunto es el respaldo para tu contador.
> - Un ticket sin factura se puede guardar: la estimación lo resta si está pagado, pero tu contador decide si es deducible.
> - Si eliminas un gasto por error, tiene 90 días en Ajustes → Papelera y se puede restaurar con todos sus datos (sin los archivos adjuntos: esos sí se borraron).
> - Máximo por archivo: el tamaño que indica la pantalla.

---

## 11. Facturación y cobro de una venta

Cada venta genera automáticamente un ingreso. Toda la facturación y los cobros de esa venta se indican en una sola sección: «Facturación y cobro», arriba del detalle de la venta.

### Anotar un pago del cliente

1. Desde Contabilidad → «Ventas y cobros», pulsa «Cobrar» en la fila: el formulario se abre en una ventana y el importe viene con el saldo. También puedes abrir la venta (su folio) y usar «Facturación y cobro → Pago».
2. En «Pago»: pulsa «Ya me pagaron todo» si ya te pagaron completo, o pulsa «Registrar un abono» y escribe cuándo, cuánto y cómo te pagaron. Si paga en partes, anota cada pago: queda «Pago parcial» hasta completar. La barra de avance muestra el porcentaje cobrado, los abonos y el saldo.
3. Si la factura es PPD y hay abonos sin complemento de pago, la misma sección te avisa y enlaza para cargar el XML; si es PUE con abonos parciales, te avisa de la incoherencia.

### Facturar la venta

1. En «Facturación y cobro» llena los datos fiscales del receptor y el método, forma de pago, uso y tipo de comprobante. Si la venta nació de «Registro Venta Inteligente», esos datos vienen precargados con los que trae el CFDI y, cuando el XML trae timbre y sus importes coinciden, la venta ya queda facturada automáticamente: no hace falta repetir el paso. Al elegir cliente en un alta normal, el sistema avisa si a su ficha le faltan datos fiscales.
2. Adjunta el XML del CFDI: de ahí se leen el UUID, el folio, la fecha, el método, la forma de pago y los datos del receptor que falten. No hace falta elegirlos a mano. También puedes adjuntar el PDF o una foto, o escribir el folio, el UUID y la fecha.
3. Si no tienes el archivo, marca «No tengo el archivo del CFDI: confirmo que la factura ya se emitió»: queda como confirmación manual, con quién y cuándo.
4. Pulsa «Facturar y guardar»: la validación, los datos, el documento y la marca de facturada se guardan en un solo paso. Si falta algo obligatorio, no se factura y la pantalla te dice qué corregir.
5. Si la venta ya estaba facturada a mano y después consigues el XML, entra a la venta y usa «Adjuntar XML y guardar». Si ya está facturada con CFDI y faltan folio, fecha, método o forma de pago, en «Documento de la factura» sube el XML: se llenan los campos vacíos automáticamente y el UUID y el documento actual no cambian. Para cambiar el comprobante por otro, registra una incidencia de entrega con «Corregir factura».

### Si no se va a facturar

1. Despliega «Otras opciones (sin facturar)» y pulsa «Marcar No se facturará»: la venta deja de aparecer como pendiente.
2. Si después sí se factura, vuelve a esta sección y usa «Volver a pendiente» para capturarla.

### Corregir una factura ya emitida

1. Para completar datos sin cambiar el comprobante, sube el XML en «Documento de la factura» o usa «Corregir datos del CFDI»: se llenan folio, fecha, método, forma de pago, uso y datos fiscales que falten, y el UUID no cambia.
2. Para cambiar el comprobante por otro (otro UUID o importe), registra una incidencia de entrega que marque «Corregir factura». Se da de baja el documento anterior y se sube el correcto (PDF y XML), sincronizando folio, UUID, fecha y montos. El importe de la venta no cambia.

### Pendientes de facturar

- La pestaña «Pendientes de facturar» lista las ventas sin factura para que no se te pase ninguna; su botón «Facturar» abre la sección de facturación de esa venta y «Abrir venta» lleva a su expediente. Se puede exportar.

### Ver todas tus ventas

1. Contabilidad → «Ventas y cobros» muestra DOS tablas: arriba las ventas con factura o pendientes de facturar, y abajo las que ya marcaste como «No facturada» (esas ya no se van a facturar).
2. Cada fila trae «Cobrar», «Facturar» (o «Ver factura») y «Abrir», sin tener que entrar primero a la venta. Los chips «Todas · Por facturar · Por cobrar · Facturadas · Cobradas» filtran de un clic.
3. Cada tabla tiene su propio total y se pagina por su lado; los filtros de arriba (búsqueda, facturación, cobro y periodo) aplican a las dos. El filtro de cobro separa «sin pagar», «pago parcial», «pagada» y «por cobrar».
4. El interruptor de la columna «Facturación y cobro» mueve una venta de una tabla a la otra: si un día llega la factura, márcala como facturada y sube a la tabla de arriba.

> **Consejos**
> - Cancelar un pago o una venta pide un motivo y queda registrado; nada se borra en silencio.
> - Facturar y cobrar son cosas distintas: una venta puede estar facturada sin cobrarse, y al revés.

---

## 12. Resumen del mes y cierre

La pantalla principal de Contabilidad te dice, sin tecnicismos, cómo vas.

### Leer el resumen

1. «Vendiste», «Gastaste» y «Te queda» (ventas menos gastos, antes de impuestos). Las tres tarjetas de arriba llevan a su lista (ventas, gastos o impuestos) con un clic.
2. «Lo que te falta hacer» te avisa de ventas sin cobrar, sin indicar si se facturaron, gastos por pagar y gastos sin factura; cada aviso tiene un botón para ir a resolverlo.
3. «Ver el detalle completo» muestra el IVA y el desglose por negocio.

### Cambiar de mes o negocio

- Arriba elige año, mes y negocio y pulsa «Ver periodo».

### Más opciones

- Descarga las facturas del mes en un ZIP para tu contador, cierra el mes o consulta los meses cerrados.

### Cerrar el mes

- Cuando el mes está completo, pulsa «Cerrar el mes» en el encabezado (o en «Lo que te falta hacer»). La plataforma verifica pendientes y, al cerrar, nadie puede cambiar ventas, gastos ni archivos de ese mes sin reabrirlo (con motivo y contraseña).

> **Consejos**
> - Cierra el mes después de presentar tu declaración.

---

## 13. Impuestos (solo informativo)

Te muestra, de forma aproximada, cuánto deberías separar este mes para el SAT según lo que vendiste y gastaste.

### Leer la cifra

1. Impuestos → arriba: «deberías separar aproximadamente $X», con el IVA y el ISR por separado.
2. Solo cuenta las facturas que ya te pagaron al 100 % y los gastos ya pagados.
3. Una factura en parcialidades o sin cobrar, o un gasto por pagar, NO se cuenta hasta que se confirme el pago: la misma pantalla te dice cuántos quedaron fuera y por cuánto.

### Ver y actuar en el mes

1. Arriba, los chips «Estimación · Ventas y gastos · Documentos fiscales · Declaración» llevan a cada parte del mes sin cambiar de sección. Si el mes tiene impuestos por pagar y aún no registraste la declaración, la pantalla te lo avisa con el botón «Registrar declaración».
2. En «Ventas y gastos», cada fila trae «Cobrar» o «Pagar», «Abrir» y «Documentos»; los filtros separan ventas, gastos, pagados, pendientes y facturación, y la exportación respeta los filtros.
3. «Documentos fiscales» es una pestaña de Impuestos: muestra pendientes, CFDI emitidos, cancelados, por validar y ventas sin facturación, con «Abrir venta» y «Facturar».

### Qué significa el método de pago

1. PUE (una sola exhibición), PPD (parcialidades) y «por definir» son informativos: no cambian la cuenta, solo explican por qué una operación entra o no. Un gasto PPD entra cuando queda pagado por completo.
2. Los archivos que subes en ventas y gastos (XML, PDF o fotos) son solo respaldo para consultar y descargar: no modifican los importes ni el cálculo.

### Para tu contador

- «¿Cómo se calcula?» muestra paso a paso la cuenta, con el IVA real de cada CFDI, y «Comparar con lo que declaró mi contador» te deja anotar lo declarado.

> **Consejos**
> - Es una estimación: no sustituye la declaración. Compárala siempre con tu contador.
> - Los pagos provisionales se presentan a más tardar el día 17 del mes siguiente.
> - Facturar y cobrar siguen siendo cosas distintas: una factura emitida se cuenta cuando ya te la pagaron.

---

## 14. Estadísticas

Cómo van tus ventas, cobros, facturas y gastos, con indicadores y gráficas interactivas.

### Ver tus números

1. Arriba elige «Este mes», «Este año» o «Año pasado», o usa los filtros de periodo y negocio y pulsa «Ver estadísticas».
2. Ventas realizadas, cobros recibidos, ventas facturadas y gastos son cosas distintas: vender es cuando haces la venta, cobrar cuando te pagan y facturar cuando das factura.
3. Cada indicador dice cuánto subió o bajó (en pesos y en %) contra el mismo periodo del año anterior; en gastos, bajar es lo bueno.

### Las gráficas

1. Ventas por mes, año contra año y por semestre; ingresos acumulados; ventas contra cobros; cobrado y saldo pendiente; facturadas y pendientes de facturar; gastos por año y categoría; comparación entre negocios; productos de mayor y menor movimiento y clientes.
2. Productos y clientes salen SEPARADOS por negocio: cada negocio tiene su propia gráfica y sus propias filas. En las gráficas de mayor y menor movimiento el producto se identifica con su código (SKU).
3. La tabla «Ventas por negocio · productos de…» muestra Código, Piezas, Importe sin IVA e Importe con IVA; el importe con IVA es la parte proporcional del total real de cada venta (con su IVA y sus descuentos).
4. En el celular se ocultan la comparación entre semestres, toda la sección de ingresos y la gráfica de ventas por negocio; la comparación entre negocios deja Negocio, Ventas y Participación, y sólo se ve la tabla de productos del primer negocio. «Gastos por categoría» ocupa todo el ancho.
5. Pasa el cursor para ver la cifra exacta y la variación contra el año anterior; toca un nombre de la leyenda para ocultar o mostrar esa serie; el icono de la esquina guarda la gráfica como imagen.

### Filtros y descargas

1. «Más filtros» permite elegir un cliente o un producto y cuántos años comparar.
2. «Ver las tablas con todos los números» muestra el detalle de cada gráfica. Arriba descargas PDF (con gráficas), Excel (una hoja por gráfica, con la gráfica dentro) o CSV; siempre salen con el periodo y los filtros que elegiste.
3. El PDF trae además tres secciones que la pantalla no muestra: los productos más vendidos del periodo (con su código, su foto y el importe), los de existencias bajas (el número en rojo si ya no queda nada y en naranja si quedan pocas) y la tabla de productos menos vendidos del periodo, por negocio y de menos a más piezas.

> **Consejos**
> - Si el periodo no ha terminado, la comparación usa el mismo avance del año anterior para ser justa.

---

## 15. Notas personales

La libreta del equipo: recordatorios, pendientes por cotizar, cambios y revisiones, en un solo lugar.

### Escribir una nota

1. Menú → «Notas personales» → «Nueva Nota».
2. Ponle título, escribe el contenido y elige una categoría: Recordatorio, Cotizar, Cambios, Revisar u Otro.
3. Si quieres un aviso, escribe en «Fecha y recordatorio» algo como «Mañana 9:00 AM». También puedes asociarle un cliente en «Referencia».

### Buscarlas y ordenarlas

1. Arriba hay un buscador por palabra, cliente o etiqueta, y chips para filtrar: Todas, Fijadas, Recordatorios, Cotizar, Cambios, Revisar y Otro.
2. Las tarjetas de arriba cuentan cuántas hay de «Notas Activas», «Fijadas» y «Por cotizar».
3. La lista trae 12 por página; las fijadas siempre salen arriba.

### Trabajar con ellas

1. Cada nota tiene «Editar», «Fijar» (la sube al principio), «Marcar como hecha» (después puedes «Reabrir») y «Eliminar», que pregunta antes.
2. Cada tarjeta dice quién la escribió y cuándo («Hoy, 10:42 AM», «Ayer», «18 Oct»).

> **Consejos**
> - Las notas son del equipo: lo que escribe uno lo leen todos los administradores.
> - El título puede tener hasta 200 caracteres y el texto de recordatorio 80; es un recordatorio escrito, la plataforma no manda correos.

---

## 16. Calendario

Un calendario del mes que junta dos cosas: lo que pasó en tus negocios cada día y los recordatorios y eventos del equipo.

### Moverte por el mes

1. Menú → «Calendario». Arriba están los botones ‹ › para cambiar de mes y «« »» para cambiar de año, más el botón «Hoy» para regresar al día de hoy.
2. El día de hoy viene marcado con un borde azul.

### Los marcadores del negocio

1. En cada casilla aparecen iconos grandes y macizos con lo que pasó ese día: en VERDE una venta, en ROJO un gasto, en AZUL una recepción de proveedor, en AMARILLO una factura de proveedor por pagar y en NARANJA una factura de venta por cobrar.
2. Pon el cursor sobre el icono para ver cuántas operaciones de ese tipo hay. Debajo del calendario está la leyenda con los cinco colores.
3. Son de SÓLO LECTURA: no se pueden editar ni borrar, porque son el reflejo de las operaciones ya registradas en Ventas, Gastos, Compras y Contabilidad. Un gasto deja de estar amarillo en cuanto lo marcas pagado, y una factura deja de estar naranja en cuanto se cobra por completo.

### La Agenda del mes

1. Debajo del calendario está la «Agenda»: una TABLA con una fila por cada operación y cada recordatorio, del día más reciente al más antiguo del mes. Las columnas son Fecha, Icono, Nombre del evento, Núm. venta, Proveedor, Gasto por pagar, Venta por cobrar y Acciones.
2. Cada fila es una sola operación: una venta, un gasto, una recepción de proveedor, una entrada de proveedor, un ingreso sin venta o un recordatorio. Las columnas que no aplican muestran «—»; «Gasto por pagar» y «Venta por cobrar» traen el saldo pendiente cuando la operación lo tiene.
3. Sólo aparecen las operaciones y los recordatorios del mes elegido.

### Ver el detalle

1. El botón «Ver» de una operación abre el detalle de su módulo: Ventas, Gastos, Compras, Ingresos o Proveedores. Ahí ves la operación completa y puedes trabajar con ella.
2. El «Ver» de un recordatorio abre su ficha en una ventana con su importancia, hora, negocio, autor y descripción; el botón «Cerrar» la cierra y «Editar evento» te lleva al formulario.

### Recordatorios y eventos

1. Para crear uno, haz clic una SEGUNDA vez sobre la casilla del día que ya está seleccionada (la primera vez sólo la selecciona): se abre una ventana con el formulario. También puedes usar el botón «Nuevo recordatorio o evento» de arriba.
2. La ventana trae la fecha ya cargada con el día elegido: nombre, hora opcional, descripción, negocio e importancia (Bajo, Medio o Alto). Pulsa «Guardar»; si falta algo, la ventana se queda abierta y avisa debajo del campo.
3. Los recordatorios aparecen como una fila más en la Agenda, con su punto de color según la importancia: verde Bajo, amarillo Medio, rojo Alto. Cada uno se puede editar o eliminar; la baja pide confirmación.

> **Consejos**
> - Lo que se vende, se gasta o se recibe se marca solo: no hay que capturarlo dos veces en el calendario.
> - Los recordatorios son del equipo: lo que registra uno lo leen todos los administradores.
> - El calendario no manda correos ni avisos: es una pantalla para consultar.
> - Los archivos que subes a ventas y gastos son sólo respaldo: no cambian las cifras que ves aquí.

---

## 17. Redactor

El procesador de textos de la plataforma: cartas, oficios, memorias, actas y procedimientos con formato profesional.

### Crear un documento

1. Menú → «Redactor» → «Nuevo documento». Dale nombre, fecha y elige carpeta.
2. Elige el corrector ortográfico (Español, English o ambos), el tamaño de hoja (Carta, A4, Oficio o Tabloide), la orientación y una plantilla.
3. Plantillas incluidas: Oficio/carta, Minuta, Acta de entrega-recepción y Lista de verificación. Pulsa «Crear y abrir».

### Escribir con formato

1. Las pestañas de arriba son Inicio, Insertar, Diseño, Revisión, Herramientas e Imprimir.
2. En «Insertar» hay tabla, imagen, figura, dibujo, vínculo, salto de página, índice, nota al pie, leyendas numeradas, referencia cruzada, ecuación, portada y cuadro de texto.
3. Al insertar una imagen puedes subirla desde el equipo o elegirla entre las imágenes guardadas en la herramienta Archivo.
4. Guarda con «Guardar»; también se guarda solo cada 30 segundos.

### Encabezado, pie y membrete

1. En «Diseño» → «Encabezado, pie y marca» puedes escribir el texto del encabezado y del pie, y elegir la posición de la numeración de páginas.
2. Para hojas membretadas carga una imagen de encabezado y otra de pie desde el equipo o desde Archivo. Cada una tiene opacidad, ancho y posición (X/Y en cm), con botones rápidos para encabezado o pie a la izquierda, centro o derecha.
3. Las imágenes se repiten en todas las páginas y se conservan si borras el archivo original en Archivo: el documento guarda su propia copia.

### Control de cambios y firmas

1. En «Revisión» puedes activar cambios (control de versiones): al final, «Aceptar todos» o «Rechazar todos». Los comentarios, los cambios y las páginas comparten un mismo panel lateral con pestañas y contadores.
2. «Versiones» guarda una copia automática cada 10 minutos y conserva las últimas 40.
3. En «Firmas» guardas tu firma manuscrita (hasta 5 por usuario) o firmas electrónicas con contraseña; se insertan en bloques de 1 a 4 firmantes.

### Descargar

1. Botón «Descargar» → Word (.docx), LibreOffice (.odt), PDF o Imprimir. La pestaña «Imprimir» reúne hoja, orientación, márgenes, numeración, encabezado y qué incluir, y abre el diálogo de impresión del sistema con el documento listo.
2. Al exportar puedes marcar «Mostrar cambios marcados», «Incluir comentarios al final» e «Incluir firmas electrónicas».

> **Consejos**
> - Los documentos son compartidos: cualquiera de los administradores puede abrirlos y editarlos. Lo único tuyo son tus firmas dibujadas y tu diccionario del corrector.
> - Puedes insertar una tabla de SheetFlow y esta se actualizará sola; los dibujos que hagas en el Editor también se pueden insertar como imágenes.

---

## 18. SheetFlow

La hoja de cálculo en línea para controles, presupuestos y listados que después puedes meter en un documento.

### Crear una tabla

1. Menú → «SheetFlow» → «Nueva tabla». Dale nombre y fecha.
2. Elige cómo empezar: «En blanco» (4 columnas × 10 renglones), «Tabla inteligente» (tú diseñas las columnas), la plantilla «Presupuesto por conceptos» o «importar un archivo» (.sheetflow, .xlsx, .ods o .csv).

### Llenarla

1. Cada columna tiene un tipo: Texto, Número, Moneda, Porcentaje, Fecha, Lista desplegable, Casilla (sí/no) o Semáforo.
2. Puedes copiar y pegar directamente desde Excel (Ctrl+C, Ctrl+V).
3. Abajo se suman los totales (suma, promedio, mínimo, máximo o cuenta) y se puede ordenar de A a Z o de Z a A.

### Fórmulas

1. Escribe «=» para empezar una fórmula. Sirven las operaciones básicas (+ − * / ^), la concatenación (&) y estas funciones: SUMA, PROMEDIO, MIN, MAX, CONTAR y REDONDEAR.
2. Y estas condicionales: SI, Y, O, NO, SI.ERROR, SUMAR.SI, CONTAR.SI y PROMEDIO.SI.
3. Mientras escribes la fórmula puedes hacer clic o arrastrar celdas, columnas o renglones para insertar sus referencias, igual que en Excel.

### Datos externos

1. En «Datos» → «Datos externos» → «Insertar dato…» puedes traer totales del inventario por negocio, datos de un producto, ventas, compras, gastos, cotizaciones, entregas, clientes o cifras fiscales de un periodo.
2. También puedes insertar una lista completa (inventario, clientes, ventas, compras, gastos o cotizaciones) desde «Insertar lista…».
3. La celda queda vinculada y se actualiza al abrir la tabla, guardar, exportar o pulsar «Actualizar». Solo cambia esa celda y las fórmulas que dependen de ella; lo que escribiste a mano no se toca.
4. Para poner un valor propio en una celda vinculada, primero usa «Quitar vínculo».

### Análisis y presentación

1. En «Inicio»: formato condicional (mayor/menor/entre/contiene, escala de color y barras de datos), barras de progreso, minigráficas, notas, bordes y gráficas de barras, líneas o pastel.
2. En «Insertar»: enlaces, códigos QR y de barras (se guardan como imagen), imágenes, combinación de celdas y filas o columnas.
3. En «Datos»: filtro de renglones, subtotales por grupo y tabla dinámica; la tabla dinámica crea una hoja nueva para no tocar la original.

### Compartir y versiones

1. «Versiones» guarda hasta 20 copias anteriores y permite restaurarlas.
2. «Compartir» crea un enlace público de solo lectura que puedes desactivar cuando quieras.

### Descargar

1. «Descargar» → Excel (.xlsx), CSV, SheetFlow (.sheetflow), PDF o Imprimir. El PDF incluye el formato condicional, las minigráficas y las gráficas de la tabla.
2. El archivo .sheetflow guarda la tabla completa para volver a importarla después.

> **Consejos**
> - Límites: 30 columnas por 1 000 renglones, 500 caracteres por celda, hasta 20 opciones en una lista desplegable y 2 MB al importar un archivo (se usa la primera hoja y la primera fila son los encabezados).
> - Las tablas son compartidas: todos los administradores las ven y las editan.
> - Desde aquí el botón «Crear un documento con esta tabla» la manda al Redactor.

---

## 19. Editor

El editor de dibujo por páginas: planos, croquis, diagramas, portadas y fichas técnicas.

### Crear un documento

1. Menú → «Editor» → «Nuevo documento». Dale nombre, elige el tamaño de página (Carta, Oficio, Legal, Tabloide, A4, A3, A5 o Personalizado), la orientación y el fondo (Liso, Cuadrícula o Puntos).
2. Si eliges «Personalizado», cada lado va de 30 a 1500 milímetros.

### Dibujar

1. Las herramientas son: Seleccionar (V), Mover lienzo (H), Medir, Líneas (continua, discontinua, trazo y punto, punteada), Polilínea, Lápiz (P), Flecha (F), Rectángulo (R), rectángulo redondeado, Elipse (O), triángolo, rombo, zona translúcida, más formas (26 iconos), Texto (T), Tabla, círculo numerado, rombo de restricción e Imagen (I).
2. Abajo a la izquierda están las casillas Cuadrícula, Imán a cuadrícula, Reglas, Guías, Imán a guías y Ortogonal (F8). Los dos imanes se pueden activar juntos o por separado.
3. Al insertar una imagen se abre un diálogo para elegir una de las carpetas de Archivo o subir una desde el equipo.
4. El panel de la derecha cambia el color, el negrita/cursiva/subrayado/tachado, la alineación y las capas; ahí también puedes agrupar, desagrupar, alinear y distribuir.

### Páginas y descarga

1. Abajo: «Agregar lámina», «Duplicar esta lámina», mover y «Eliminar esta lámina».
2. Para bajarlo: «Exportar» → PDF, Imprimir o PNG de esta lámina.
3. Arriba hay Deshacer, Rehacer, zoom, maximizar y «Vista de lectura».

> **Consejos**
> - Los documentos son compartidos: cualquiera los ve y los edita.
> - El Redactor puede insertar los PNG que dibujes aquí como imágenes.

---

## 20. Archivo

El cajón de la oficina: carpetas virtuales para guardar y organizar los archivos de trabajo.

### Subir archivos

1. Menú → «Archivo». Sube con «Elegir archivos» + «Subir», o arrastrando los archivos a la zona que dice «Suelta aquí para subirlos».
2. Se admiten varios a la vez. El peso máximo por archivo lo marca el servidor y la propia pantalla lo indica abajo.

### Organizar

1. «Nueva carpeta» crea una subcarpeta dentro de la que estás.
2. Las migas de pan de arriba (Archivo › carpeta › subcarpeta) te dicen dónde estás y sirven para volver atrás.
3. Cada carpeta tiene lápiz para renombrarla y papelera para eliminarla.

### Buscar y mover

1. El buscador de arriba filtra por nombre o descripción.
2. Cada archivo tiene «Descargar», «Mover a…» (elige la carpeta destino) y «Eliminar».

> **Consejos**
> - Los formatos admitidos son 60: Office y LibreOffice, texto, PDF, imágenes, comprimidos (zip, rar, 7z, tar, gz) y modelos de Rhinoceros, Revit, AutoCAD, SketchUp, IFC, STEP y similares.
> - Puedes crear hasta 4 niveles de carpetas una dentro de otra.
> - No se admiten archivos repetidos en la misma carpeta ni archivos .xml: las facturas no se guardan aquí, se adjuntan en Compras → detalle de la compra → comprobante.
> - El Archivo es compartido: todos los administradores ven lo mismo.

---

## 21. Aplicación de escritorio

La misma plataforma en una ventana propia, sin abrir el navegador.

### Instalarla

1. Menú → «Ajustes» → pestaña «Aplicación de escritorio» → descarga el paquete .deb.
2. En una terminal: sudo apt install ./cotizaciones-escritorio_1.0.0_amd64.deb
3. Ábrela desde el menú de aplicaciones como «Acero 360».

> **Consejos**
> - Usa los mismos datos y la misma sesión que la web.

---

## 22. Almacenamiento y respaldos

Cuánto ocupa tu información y cómo guardar una copia de seguridad desde la propia plataforma.

### Dónde verlo

- Menú → «Ajustes» → pestaña «Almacenamiento y respaldos».

### Cuánto ocupa

1. Arriba está el total y una barra con el reparto: base de datos (ventas, clientes, productos, facturas), documentos fiscales (PDF y XML), Archivo compartido, imágenes y copias de seguridad.
2. Debajo, la tabla detalla cuánto pesa cada parte y en qué carpeta está. Se calcula al abrir la página.

### Respaldo automático

1. Actívalo y elige la hora (por defecto a las 23:00). La primera vez que alguien abra la plataforma después de esa hora se hace sola una copia al día.
2. Cuántas copias conservar: las más antiguas se borran solas al respaldar.
3. Carpeta de respaldos: la que trae por defecto o la que tú indiques. Usa un disco o servidor aparte si puedes.

### Hacer una copia ahora

- Botón «Hacer un respaldo ahora». Cada copia trae la base de datos y todos los archivos, con sus huellas de verificación y un manifiesto con la fecha.

### Restaurar

1. En la tabla «Copias guardadas», «Restaurar en base nueva» trae esa copia de vuelta.
2. Nunca se pisa lo que estás usando: la copia se importa en una base nueva y los archivos se extraen a una carpeta aparte. Después revisas y decides si conviene usarla.

> **Consejos**
> - Un respaldo dentro de la misma computadora no te salva si el disco se daña: copia esa carpeta también a un disco externo o a la nube.
> - Si entras desde varios equipos y prefieres que el respaldo ocurra aunque nadie entre, la pestaña trae una línea de cron para pegarla en el servidor.

---

## 23. Cuidados con tu información

Tu información importa.

### Cuidados

1. No compartas tu contraseña.
2. Cierra sesión en computadoras ajenas.
3. Los archivos fiscales no son públicos: solo se descargan con tu sesión.
4. Haz respaldos: la sección anterior explica cómo, desde Ajustes → Almacenamiento.

---

## 24. Centro de seguimiento

Reúne lo que necesita tu atención: ventas sin cobrar, facturas por definir, gastos, compras, proveedores, entregas, inventario y novedades de la plataforma.

### Dónde verlo

- La campana de arriba muestra cuántos avisos tienes sin leer. También está en el menú → «Centro de seguimiento».

### Lo que vigila

1. Cotizaciones sin respuesta y por vencer.
2. Ventas sin cobrar o sin decir si se facturan.
3. Gastos por pagar y sin comprobante fiscal.
4. Facturas de gasto con pago en parcialidades (PPD) o con el método de pago por definir.
5. Compras: por recibir, con la factura del proveedor pendiente y con saldo por pagar; y pedidos directos a proveedor sin pagar.
6. Entregas y cambios por entregar.
7. Productos y materias primas por debajo de su mínimo (los que ya no tienen nada son los más urgentes).

### Prioridades

- Urgente, alta, normal e informativa, calculadas con fechas y estados reales: lo más urgente sale primero.

### Abrir y marcar

1. «Abrir registro» te lleva a la venta, la compra, el gasto o el producto de origen.
2. En un aviso de factura con método de pago por definir o en parcialidades, «Definir método de pago» permite elegir PUE, PPD o por definir sin salir de ahí.
3. «Marcar como leído» solo oculta el aviso de tu lista: no cambia ninguna venta, cobro ni factura. Si la operación cambia (por ejemplo, un pago parcial), el aviso vuelve a aparecer como nuevo.

> **Consejos**
> - Una venta pendiente de cobro y una pendiente de factura son avisos distintos: una venta ya facturada no aparece como «factura por definir».
> - Una compra que ya mandaste a contabilidad aparece como «Compra por pagar» y también como «Gasto por pagar»: son dos pantallas distintas del mismo dinero y ninguna se deduce de la otra.

---

## 25. Acerca de Acero 360

Acero 360 es la plataforma comercial, contable y administrativa de tu negocio de acero: antes se llamaba «Cotizaciones». Todo lo que ya tenías (clientes, productos, cotizaciones, ventas, inventario, gastos e impuestos) sigue igual y en el mismo lugar.

### Qué cambió

1. Nuevo nombre y logotipo (una viga en I dentro de un anillo de 360°) en el menú, el inicio de sesión, los PDF y la aplicación de escritorio.
2. La dirección web, tus datos y tu contraseña no cambian.

### Dónde está

- Menú → «Ajustes». Ahí puedes permitir o no vender sin existencias, usar las pestañas: Configuración general, Usuarios y permisos, Perfil, Empresas y razones sociales, Datos fiscales, Aplicación de escritorio, Versión y actualizaciones, Novedades de la plataforma y Ayuda y manual.

### Aplicación de escritorio

- Se instala igual y conserva tu sesión; el nuevo nombre y el icono aparecen al instalar la versión más reciente del paquete .deb.

> **Consejos**
> - Si ves el logotipo anterior en la pestaña del navegador, recarga con Ctrl + Shift + R.

---

## 26. Palabras que verás

Qué significan, en pocas palabras.

### Glosario

- IVA: impuesto de 16 % que cobras en las ventas y que pagas en tus compras; al SAT le entregas la diferencia.
- ISR: impuesto sobre tu ganancia (lo que cobras menos lo que pagas).
- CFDI / factura: el comprobante fiscal digital. Viene en PDF (para leer) y XML (para la computadora).
- UUID o folio fiscal: el número único de cada factura.
- Deducible: un gasto que puedes restar de tus ventas para pagar menos ISR. Necesita factura y estar pagado.
- Subtotal: precio antes de IVA. Total: precio con IVA.
- Pago provisional: el pago mensual a cuenta del ISR del año.
- Cerrar el mes: congelar las cifras de un mes para que nadie las cambie por accidente.
- Flujo de efectivo: contar las ventas cuando te pagan y los gastos cuando los pagas.

