<?php

namespace App;

/**
 * Portales — acceso al portal de clientes de cada negocio.
 *
 * El catálogo y la lista de precios son documentos impresos: no pueden tener
 * botones. Por eso cada negocio lleva una hoja final con la dirección de su
 * portal, un QR y los pasos para solicitar acceso. Este es el único lugar
 * donde viven esas direcciones y esos textos.
 *
 * Se reconoce al negocio por su nombre (sin acentos ni mayúsculas), para no
 * depender de ids que cambian entre bases de datos. Si un negocio no tiene
 * portal configurado, `paraEmpresa()` devuelve null y el PDF simplemente no
 * agrega la hoja extra.
 */
final class Portales
{
    /** Teléfono de respaldo si el negocio no tiene uno capturado. */
    private const WHATSAPP_RESPALDO = '526121541693';

    /** Configuración por nombre normalizado. */
    private const PORTALES = [
        'soluciones en acero' => [
            'clave'        => 'soluciones',
            'url'          => 'https://solucionesenacero.iguzman.com.mx/',
            'url_visible'  => 'solucionesenacero.iguzman.com.mx',
            'qr'           => 'qr-soluciones.svg',
            'modo'         => 'pedidos',
            'etiqueta'     => 'Portal de clientes · 2026',
            'titulo'       => 'Haz tus pedidos en línea',
            'titulo_fuerte'=> 'pedidos',
            'subtitulo'    => 'Compra registros, tapas y bases desde tu computadora o celular.',
            'beneficios'   => ['Precios de lista', 'Existencias en línea', 'Estado de tus entregas'],
            'pasos'        => [
                [
                    'titulo' => 'Solicita tu acceso',
                    'texto'  => 'Escríbenos por WhatsApp con el RFC o la razón social de tu empresa.',
                ],
                [
                    'titulo' => 'Recibe tus credenciales',
                    'texto'  => 'Te damos usuario y contraseña para entrar a la plataforma.',
                ],
                [
                    'titulo' => 'Entra y haz tu pedido',
                    'texto'  => 'Consulta precios, existencias y el estado de tus entregas.',
                ],
            ],
            'nota'         => '',
        ],
        'canastillas de la baja' => [
            'clave'        => 'canastillas',
            'url'          => 'https://www.canastillasdelabaja.com/',
            'url_visible'  => 'www.canastillasdelabaja.com',
            'qr'           => 'qr-canastillas.svg',
            'modo'         => 'consulta',
            'etiqueta'     => 'Portal de clientes · 2026',
            'titulo'       => 'Ve tus pedidos en línea',
            'titulo_fuerte'=> 'pedidos',
            'subtitulo'    => 'Consulta el estado de tus pedidos y entregas desde tu computadora o celular.',
            'beneficios'   => ['Estado de tus pedidos', 'Entregas y fechas', 'Comprobantes'],
            'pasos'        => [
                [
                    'titulo' => 'Solicita tu acceso',
                    'texto'  => 'Escríbenos por WhatsApp con el RFC o la razón social de tu empresa.',
                ],
                [
                    'titulo' => 'Recibe tus credenciales',
                    'texto'  => 'Te damos usuario y contraseña para entrar a la plataforma.',
                ],
                [
                    'titulo' => 'Consulta tus pedidos',
                    'texto'  => 'Revisa el estado de tus pedidos, entregas y comprobantes.',
                ],
            ],
            'nota'         => 'En esta plataforma no se realizan pedidos. Ahí puedes consultar el estado de tus pedidos y entregas.',
        ],
    ];

    /**
     * Datos del portal de un negocio, o null si no tiene uno configurado.
     *
     * @param object|array<string, mixed>|null $empresa Objeto Empresas o fila asociativa.
     * @return array<string, mixed>|null
     */
    public static function paraEmpresa(object|array|null $empresa): ?array
    {
        $nombre = is_array($empresa)
            ? (string) ($empresa['nombre'] ?? '')
            : (string) ($empresa->nombre ?? '');

        $clave = self::normalizar($nombre);
        if ($clave === '') {
            return null;
        }

        // Coincidencia exacta o por nombre contenido ("... S.A. de C.V.").
        $clavePortal = isset(self::PORTALES[$clave]) ? $clave : '';
        if ($clavePortal === '') {
            foreach (array_keys(self::PORTALES) as $nombrePortal) {
                if (str_contains($clave, $nombrePortal)) {
                    $clavePortal = $nombrePortal;
                    break;
                }
            }
        }
        if ($clavePortal === '') {
            return null;
        }

        $portal = self::PORTALES[$clavePortal];

        $telefono = is_array($empresa)
            ? (string) ($empresa['telefono'] ?? '')
            : (string) ($empresa->telefono ?? '');
        $email = is_array($empresa)
            ? (string) ($empresa['email'] ?? '')
            : (string) ($empresa->email ?? '');

        $portal['empresa']          = $nombre;
        $portal['telefono']         = trim($telefono);
        $portal['telefono_visible'] = self::formatearTelefono($telefono);
        $portal['whatsapp']         = self::whatsapp($telefono, $nombre);
        $portal['email']            = trim($email);
        $portal['anio']             = date('Y');

        return $portal;
    }

    /** Ruta absoluta del QR del portal, o '' si no existe. */
    public static function qrRuta(?array $portal): string
    {
        if ($portal === null || empty($portal['qr'])) {
            return '';
        }

        $ruta = dirname(__DIR__) . '/public/image/' . $portal['qr'];

        return is_file($ruta) ? $ruta : '';
    }

    /** Enlace de WhatsApp para solicitar el acceso. */
    private static function whatsapp(string $telefono, string $empresa): string
    {
        $digitos = preg_replace('/\D+/', '', $telefono) ?? '';

        // En México wa.me espera 52 + 10 dígitos. Si viene 521 + 10, se quita
        // el 1 que agregaban los celulares antiguos.
        if (strlen($digitos) === 13 && str_starts_with($digitos, '521')) {
            $digitos = '52' . substr($digitos, 3);
        } elseif (strlen($digitos) === 10) {
            $digitos = '52' . $digitos;
        } elseif ($digitos === '') {
            $digitos = self::WHATSAPP_RESPALDO;
        }

        $texto = 'Hola, quiero solicitar acceso al portal de clientes de ' . $empresa . '.';

        return 'https://wa.me/' . $digitos . '?text=' . rawurlencode($texto);
    }

    /** Teléfono tal como se capturó, con un guion visual si son 10 dígitos. */
    private static function formatearTelefono(string $telefono): string
    {
        $telefono = trim($telefono);
        $digitos  = preg_replace('/\D+/', '', $telefono) ?? '';

        if (strlen($digitos) === 10) {
            return substr($digitos, 0, 3) . ' ' . substr($digitos, 3, 3) . ' ' . substr($digitos, 6);
        }

        return $telefono;
    }

    /** Nombre comparable: minúsculas, sin acentos y sin signos. */
    private static function normalizar(string $nombre): string
    {
        $nombre = trim($nombre);
        if ($nombre === '') {
            return '';
        }

        if (function_exists('iconv')) {
            $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $nombre);
            if ($ascii !== false) {
                $nombre = $ascii;
            }
        }

        $nombre = strtolower($nombre);
        $nombre = preg_replace('/[^a-z0-9]+/', ' ', $nombre) ?? '';

        return trim($nombre);
    }
}
