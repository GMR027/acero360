/**
 * generar_qr_portales.mjs — genera los QR de las hojas de portal.
 *
 * Los PDF no salen a Internet: el QR se guarda como SVG en public/image y se
 * incrusta en base64 desde la plantilla. Este script sólo se ejecuta cuando
 * cambia alguna URL de `clases/Portales.php`:
 *
 *   node scripts/generar_qr_portales.mjs
 *
 * Usa el generador que ya vive en public/vendor/herramientas/qrcode.min.js,
 * así que no hace falta instalar nada.
 */
import { readFileSync, writeFileSync } from 'node:fs';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import vm from 'node:vm';

const raiz = resolve(dirname(fileURLToPath(import.meta.url)), '..');

/** Debe coincidir con las URL de clases/Portales.php. */
const portales = [
  {
    url: 'https://solucionesenacero.iguzman.com.mx/',
    archivo: 'public/image/qr-soluciones.svg',
  },
  {
    url: 'https://www.canastillasdelabaja.com/',
    archivo: 'public/image/qr-canastillas.svg',
  },
];

const contexto = {};
vm.createContext(contexto);
vm.runInContext(
  readFileSync(resolve(raiz, 'public/vendor/herramientas/qrcode.min.js'), 'utf8'),
  contexto
);

for (const portal of portales) {
  const qr = contexto.qrcode(4, 'M');
  qr.addData(portal.url);
  qr.make();

  const svg = qr.createSvgTag({ scalable: true, margin: 4 });
  writeFileSync(resolve(raiz, portal.archivo), svg, 'utf8');
  console.log(`✓ ${portal.archivo} (${portal.url})`);
}
