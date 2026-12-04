<?php

/**
 * ───────────────────────────────────────────────
 * 🧱 NiBel Core Framework - Layout principal
 * ───────────────────────────────────────────────
 * Plantilla base HTML usada en todas las vistas.
 * La variable `$contenido` se renderiza dinámicamente
 * desde el router.
 *
 * © NiBel Core Framework | Desarrollado por Weimar — 2025
 * ───────────────────────────────────────────────
 *
 * @var string $contenido Contenido de la vista a renderizar.
 */

$seo = $seo ?? [];

$titulo = $seo['titulo'] ?? 'Zafiro';
$descripcion = $seo['descripcion'] ?? '';
$canonical = $seo['canonical'] ?? '';
$robots = $seo['robots'] ?? 'noindex, follow';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO -->
    <title><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="robots" content="<?= htmlspecialchars($robots, ENT_QUOTES, 'UTF-8') ?>">

    <?php if ($canonical !== ''): ?>
        <link rel="canonical" href="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_PE">
    <meta property="og:site_name" content="Zafiro">
    <meta property="og:title" content="<?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:url" content="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image" content="https://zafiro.fit/build/img/og-zafiro.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:image" content="https://zafiro.fit/build/img/og-zafiro.png">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8') ?>">



    <?php if ($canonical === 'https://zafiro.fit/'): ?>
        <script type="application/ld+json">
            <?php
            $schema = [
                '@context' => 'https://schema.org',
                '@type' => 'SoftwareApplication',
                'name' => 'Zafiro',
                'applicationCategory' => 'BusinessApplication',
                'operatingSystem' => 'Web',
                'url' => 'https://zafiro.fit/',
                'description' => $descripcion,
                'inLanguage' => 'es-PE',
                'featureList' => [
                    'Gestión de socios y miembros',
                    'Administración de planes y membresías',
                    'Control de asistencias',
                    'Registro de pagos',
                    'Gestión de centros de entrenamiento'
                ]
            ];

            echo json_encode(
                $schema,
                JSON_UNESCAPED_UNICODE |
                    JSON_UNESCAPED_SLASHES |
                    JSON_HEX_TAG |
                    JSON_HEX_APOS |
                    JSON_HEX_QUOT |
                    JSON_HEX_AMP
            );
            ?>
        </script>
    <?php endif; ?>


    <!-- Favicon -->
    <link rel="icon" type="image/png" href="build/img/logo.png">

    <!-- Estilos -->
    <link rel="stylesheet" href="build/css/app.css">

    <!-- Tipografía moderna -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- PayPal -->
    <script src="https://www.paypal.com/sdk/js?client-id=BAA6pKkaJpuJNOXlIa7I2gV1QE38XbTib5eEckdZ7tCAqJ5Jr5ev-lG8XmZTQ2uBG3vrVXc8FLIio89yBc&components=hosted-buttons&disable-funding=venmo&currency=USD"></script>


    <!-- Google Analytics tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-CRJMPE3MH4"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-CRJMPE3MH4');
    </script>

    <!-- Clarity code -->
    <script type="text/javascript">
        (function(c, l, a, r, i, t, y) {
            c[a] = c[a] || function() {
                (c[a].q = c[a].q || []).push(arguments)
            };
            t = l.createElement(r);
            t.async = 1;
            t.src = "https://www.clarity.ms/tag/" + i;
            y = l.getElementsByTagName(r)[0];
            y.parentNode.insertBefore(t, y);
        })(window, document, "clarity", "script", "zm1xtqxgb2");
    </script>

    <!-- Meta Pixel Code -->
    <script>
        ! function(f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function() {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = !0;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = !0;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '432781119689745');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=432781119689745&ev=PageView&noscript=1" /></noscript>
    <!-- End Meta Pixel Code -->

</head>


<body>
    <!-- Header -->
    <header class="header" id="header">
        <div class="header__container">
            <a href="#inicio">
                <img src="build/img/logo.png" alt="Zafiro" class="header__logo-img">
            </a>

            <nav class="header__nav" id="nav">
                <ul class="header__menu">
                    <li><a href="#inicio" class="header__link" data-section="inicio">Inicio</a></li>
                    <li><a href="#funcionalidades" class="header__link" data-section="funcionalidades">Funcionalidades</a></li>
                    <li><a href="#planes" class="header__link" data-section="planes">Planes</a></li>
                    <li><a href="#contacto" class="header__link" data-section="contacto">Contacto</a></li>
                    <li class="header__menu-actions">
                        <a href="https://app.zafiro.fit" class="header__link header__link--ghost" target="_blank">Acceder</a>
                        <a href="#prueba" class="header__link header__link--cta">Prueba gratis</a>
                    </li>
                </ul>
            </nav>

            <button class="header__hamburger" id="hamburger" aria-label="Abrir menu" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <!-- Contenido dinámico -->
    <main class="main">
        <?php echo $contenido; ?>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer__grid">
                <div class="footer__brand">
                    <img src="build/img/logo.png" alt="Zafiro">
                    <p>Plataforma moderna para la gestión integral de centros de entrenamiento. Socios, planes, asistencias y pagos en un solo lugar.</p>
                </div>
                <div>
                    <h4 class="footer__title">Producto</h4>
                    <ul class="footer__list">
                        <li><a href="#funcionalidades">Funcionalidades</a></li>
                        <li><a href="#planes">Planes</a></li>
                        <li><a href="#prueba">Prueba gratis</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="footer__title">Empresa</h4>
                    <ul class="footer__list">
                        <li><a href="#contacto">Contacto</a></li>
                        <li><a href="#inicio">Inicio</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="footer__title">Aplicación</h4>
                    <ul class="footer__list">
                        <li><a href="https://app.zafiro.fit" target="_blank" rel="noopener">Acceder</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer__bottom">
            <div class="flex">
                <p>© 2026 Zafiro. Todos los derechos reservados.</p>
                <a target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:8px;padding:8px 16px;border-radius:8px;text-decoration:none;font-family:system-ui,sans-serif;font-size:13px;font-weight:600;white-space:nowrap;background:#ffffff;color:#1f140e;border:1px solid #e8e0d4;" href="https://cazaproducto.com/productos/zafiro-fitness"><img alt="CazaProducto" width="20" height="20" style="width:20px;height:20px;" src="https://cazaproducto.com/images/jaguar.svg" /><span style="color:#8a6a50">Lanzado en</span><span>CazaProducto</span></a>
                <a href="https://saas.lat/directorio/zafiro-fitness/" title="Listado en saas.lat, el directorio de SaaS hecho en Latinoamérica" style="display:inline-flex;align-items:center;gap:8px;padding:5px 12px 5px 5px;background:#f5f2eb;border:1.5px solid #0f0e0b;border-radius:6px;text-decoration:none;color:#0f0e0b;line-height:1;"><svg width="24" height="24" viewBox="0 0 32 32" aria-hidden="true" style="display:block;flex-shrink:0;">
                        <rect width="32" height="32" rx="6" fill="#0f0e0b" /><text x="6" y="23" font-family="Georgia,'Times New Roman',serif" font-size="23" font-style="italic" fill="#f5f2eb">s</text>
                        <circle cx="21.5" cy="21.5" r="2.4" fill="#d4420a" />
                    </svg><span style="font-family:'Space Grotesk',-apple-system,'Segoe UI',Helvetica,Arial,sans-serif;font-size:10px;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:#3a3830;">Listado en</span><span style="font-family:'Fraunces',Georgia,'Times New Roman',serif;font-size:16px;font-weight:900;letter-spacing:-0.02em;color:#0f0e0b;">saas.lat</span></a>
                <a href="https://softwarecomoservicio.com">
                    <img
                        src="https://softwarecomoservicio.com/badge/badge-dark.svg"
                        alt="Featured on Software Como Servicio"
                        width="178"
                        height="40" />
                </a>
            </div>
            <div class="footer__bottom-links">
                <a href="https://app.zafiro.fit/privacidad" target="_blank">Privacidad</a>
                <a href="https://app.zafiro.fit/datospersonales">Tratamientos de datos personales</a>
                <a href="#" id="cookieSettings">Cookies</a>
            </div>
        </div>
    </footer>

    <!-- WhatsApp flotante -->
    <button class="whatsapp-float" id="whatsappFloat" aria-label="WhatsApp" aria-expanded="false">
        <svg viewBox="0 0 24 24" fill="currentColor" stroke="none">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
        </svg>
    </button>

    <div class="whatsapp-modal" id="whatsappModal" aria-hidden="true">
        <div class="whatsapp-modal__card">
            <div class="whatsapp-modal__header">
                <span class="whatsapp-modal__title">¡Hola! Qué gusto saludarte</span>
                <button class="whatsapp-modal__close" id="whatsappClose" aria-label="Cerrar">&times;</button>
            </div>
            <p class="whatsapp-modal__text">¿Con quién te gustaría hablar hoy? Estamos aquí para ayudarte.</p>
            <div class="whatsapp-modal__options">
                <a href="https://wa.me/51941434183?text=Hola%2C%20necesito%20que%20me%20brinden%20mayor%20informaci%C3%B3n" target="_blank" rel="noopener" class="whatsapp-modal__option">
                    <span class="whatsapp-modal__avatar"><img src="build/img/avatar1.png" alt="?rea comercial" class="whatsapp-modal__avatar-img"></span>
                    <span class="whatsapp-modal__option-text">
                        <strong>Área comercial</strong>
                        <small>Te ayudo con planes, precios y todo lo que necesitas para empezar.</small>
                    </span>
                </a>
                <a href="https://wa.me/51941434183?text=Hola%2C%20%C2%BFme%20podr%C3%ADan%20ayudar%3F" target="_blank" rel="noopener" class="whatsapp-modal__option">
                    <span class="whatsapp-modal__avatar"><img src="build/img/avatar2.png" alt="?rea de soporte" class="whatsapp-modal__avatar-img"></span>
                    <span class="whatsapp-modal__option-text">
                        <strong>Área de soporte</strong>
                        <small>Te asisto con dudas técnicas y el uso del sistema.</small>
                    </span>
                </a>
            </div>
        </div>
    </div>
    <!-- Banner de cookies -->
    <div class="cookie-banner" id="cookieBanner" aria-hidden="true">
        <div class="cookie-banner__content">
            <p class="cookie-banner__text">Usamos cookies para mejorar tu experiencia en Zafiro. Puedes aceptarlas o rechazarlas.</p>
            <div class="cookie-banner__actions">
                <button class="cookie-banner__btn cookie-banner__btn--accept" id="cookieAccept">Aceptar</button>
                <button class="cookie-banner__btn cookie-banner__btn--reject" id="cookieReject">Rechazar</button>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="build/js/bundle.min.js"></script>
</body>

</html>