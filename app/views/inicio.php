<?php

/**
 * ───────────────────────────────────────────────
 * 🌌 Zafiro - Página de Inicio
 * ───────────────────────────────────────────────
 * Landing principal de la aplicación Zafiro.
 *
 * © Zafiro | Desarrollado por Weimar — 2025
 * ───────────────────────────────────────────────
 */

/** @var array $errores */

?>
<!-- Hero / Banner principal -->
<section class="hero" id="inicio">
    <canvas class="hero__canvas" id="heroCanvas"></canvas>
    <div class="hero__glow"></div>

    <div class="hero__container">
        <div class="hero__content">
            <span class="hero__badge">Gestión de Centros de Entrenamiento</span>
            <h1 class="hero__title">
                El software que optimiza la gestión de tu centro de entrenamiento con <span class="hero__title-accent">precisión</span>
            </h1>
            <p class="hero__subtitle">
                Administra socios, planes, asistencias y pagos desde una sola plataforma moderna, rápida y pensada para tu negocio.
            </p>
            <div class="hero__actions">
                <a href="#prueba" class="btn btn--primary btn--large">Prueba gratis</a>
                <a href="#funcionalidades" class="btn btn--ghost btn--large">Ver funcionalidades</a>
            </div>
            <div class="hero__stats">
                <div class="hero__stat">
                    <strong>0</strong>
                    <span>Costo de instalación</span>
                </div>
                <div class="hero__stat">
                    <strong>3</strong>
                    <span>Planes disponibles</span>
                </div>
                <div class="hero__stat">
                    <strong>24/7</strong>
                    <span>Soporte</span>
                </div>
            </div>
            <!--
            Estadísticas reales para activar cuando haya clientes:
            <div class="hero__stats">
                <div class="hero__stat">
                    <strong>+500</strong>
                    <span>Gimnasios activos</span>
                </div>
                <div class="hero__stat">
                    <strong>+10k</strong>
                    <span>Socios gestionados</span>
                </div>
                <div class="hero__stat">
                    <strong>99.9%</strong>
                    <span>Disponibilidad</span>
                </div>
            </div>
            -->
        </div>
    </div>
</section>

<!-- Video / Demo -->
<section class="video" id="video">
    <div class="container">
        <div class="section__header reveal">
            <span class="section__eyebrow">Video demo</span>
            <h2 class="section__title">Así transforma Zafiro tu centro de entrenamiento</h2>
            <p class="section__desc">
                Un gimnasio caótico, sin control de asistencias ni pagos, se convierte en un negocio organizado y rentable usando Zafiro. Mira cómo automatizamos socios, membresías, asistencias, entrenadores y reservas en una sola plataforma.
            </p>
        </div>

        <div class="video__wrap reveal">
            <div class="video__container">
                <iframe class="video__iframe" src="https://www.youtube.com/embed/mR_51oBW2n0" title="Zafiro - Demo de gestión de gimnasios" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>

<!-- Prueba gratuita -->
<section class="trial" id="prueba">
    <div class="container">
        <div class="trial__grid">
            <div class="trial__content reveal">
                <span class="section__eyebrow">Prueba gratuita</span>
                <h2 class="trial__title">
                    Prueba gratis este software de gestión para gimnasios, boxes, centros deportivos y centros de alto rendimiento. Crea tu cuenta en menos de 2 minutos y comienza a gestionar tu negocio
                </h2>
                <a href="https://app.zafiro.fit/formalta?id_plan=1" class="btn btn--primary btn--large margin-bottom">Crear cuenta gratis</a>
                <p class="trial__text">Registra tu gimnasio, box o centro deportivo en pocos minutos y comienza a utilizar Zafiro. Durante 15 días tendrás acceso gratuito a todas las funcionalidades del plan más completo: gestión de socios, membresías, asistencias, entrenadores, reservas y reportes. Sin compromisos ni tarjeta de crédito.</p>

                <ul class="trial__steps">
                    <li>
                        <span class="trial__step-num">1</span>
                        <div>
                            <strong>Regístrate</strong>
                            <span>Completa un formulario corto, sin datos innecesarios.</span>
                        </div>
                    </li>
                    <li>
                        <span class="trial__step-num">2</span>
                        <div>
                            <strong>Accede al sistema</strong>
                            <span>Tu cuenta se crea al instante, lista para usar.</span>
                        </div>
                    </li>
                    <li>
                        <span class="trial__step-num">3</span>
                        <div>
                            <strong>Explora todo</strong>
                            <span>Disfruta 15 días con todas las funcionalidades activas.</span>
                        </div>
                    </li>
                </ul>

                <a href="https://app.zafiro.fit/formalta?id_plan=1" class="btn btn--primary btn--large">Crear cuenta gratis</a>
            </div>

            <div class="trial__aside reveal">
                <div class="trial__card">
                    <div class="trial__card-top">
                        <div class="trial__badge">15 días gratis</div>
                    </div>
                    <h3 class="trial__card-title">Todo el poder de Zafiro</h3>
                    <p class="trial__card-text">Durante la prueba tendrás acceso completo al plan mayor, sin restricciones, para que evalúes la plataforma con tu propio gimnasio.</p>
                    <ul class="trial__card-list">
                        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>Socios, asistencias y pagos</li>
                        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>Entrenadores, WODs y reservas</li>
                        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>Reportes con IA</li>
                        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>Sin tarjeta de crédito</li>
                    </ul>
                </div>
                <div class="trial__visual">
                    <img src="build/img/img5.png" alt="Experiencia Zafiro" class="trial__visual-img">
                    <div class="trial__visual-overlay"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Funcionalidades -->
<section class="features" id="funcionalidades">
    <div class="container">
        <div class="section__header reveal">
            <span class="section__eyebrow">Funcionalidades</span>
            <h2 class="section__title">Todas las herramientas para gestionar tu gimnasio o centro de entrenamiento</h2>
            <p class="section__desc">Gestiona socios, membresías, entrenamientos, asistencias, reservas y pagos desde una sola plataforma. Optimiza la administración de tu gimnasio, box o centro deportivo y dedica más tiempo a hacer crecer tu negocio.</p>
        </div>

        <div class="features__banner reveal">
            <img src="build/img/img1.png" alt="Panel de gestión de Zafiro" class="features__banner-img">
            <div class="features__banner-overlay"></div>
        </div>

        <div class="features__grid">
            <article class="features__card reveal">
                <div class="features__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
                <h3 class="features__card-title">Gestión de socios</h3>
                <p class="features__card-text">Registra socios, consulta su historial de entrenamiento y visualiza su estado de cuenta con el detalle de sus pagos y deudas.</p>
            </article>

            <article class="features__card reveal">
                <div class="features__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                        <path d="M9 16l2 2 4-4" />
                    </svg>
                </div>
                <h3 class="features__card-title">Control de asistencia</h3>
                <p class="features__card-text">Registra asistencias mediante código QR o de forma manual y consulta el historial completo de asistencia de tus socios.</p>
            </article>

            <article class="features__card reveal">
                <div class="features__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
                <h3 class="features__card-title">Gestión de entrenadores</h3>
                <p class="features__card-text">Registra entrenadores, consulta las clases que imparten y revisa los programas de entrenamiento que crean y asignan a sus socios.</p>
            </article>

            <article class="features__card reveal">
                <div class="features__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6.5 6.5h11v11h-11z" />
                        <path d="M4 4l4 4" />
                        <path d="M20 4l-4 4" />
                        <path d="M4 20l4-4" />
                        <path d="M20 20l-4-4" />
                    </svg>
                </div>
                <h3 class="features__card-title">Entrenamientos y WODs</h3>
                <p class="features__card-text">Diseña programas de entrenamiento, organiza ejercicios y crea WODs para planificar las sesiones de tus socios.</p>
            </article>

            <article class="features__card reveal">
                <div class="features__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                        <circle cx="12" cy="15" r="2" />
                    </svg>
                </div>
                <h3 class="features__card-title">Reservas</h3>
                <p class="features__card-text">Gestiona las reservas de clases, organiza horarios y administra los cupos disponibles para cada sesión.</p>
            </article>

            <article class="features__card reveal">
                <div class="features__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z" />
                        <line x1="7" y1="7" x2="7.01" y2="7" />
                    </svg>
                </div>
                <h3 class="features__card-title">Planes y membresías</h3>
                <p class="features__card-text">Crea planes y membresías con distintas vigencias, precios y beneficios. Asigna membresías y gestiona sus cambios para cada socio.</p>
            </article>

            <article class="features__card reveal">
                <div class="features__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="1" x2="12" y2="23" />
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                </div>
                <h3 class="features__card-title">Control de pagos</h3>
                <p class="features__card-text">Registra los pagos de membresías, consulta su estado (pendiente, vencido o pagado) y gestiona acuerdos de pago para socios con cuotas vencidas.</p>
            </article>

            <article class="features__card reveal">
                <div class="features__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 3v18h18" />
                        <path d="M7 14l4-4 3 3 5-6" />
                    </svg>
                </div>
                <h3 class="features__card-title">Cartera e indicadores</h3>
                <p class="features__card-text">Analiza tus cobranzas, ingresos proyectados y niveles de morosidad. Consulta indicadores, identifica deudores y realiza seguimiento a los acuerdos de pago.</p>
            </article>

            <article class="features__card reveal">
                <div class="features__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2a4 4 0 0 1 4 4c0 1.5-.8 2.8-2 3.5V11h-4V9.5C8.8 8.8 8 7.5 8 6a4 4 0 0 1 4-4z" />
                        <path d="M9 11v4a3 3 0 0 0 6 0v-4" />
                        <line x1="9" y1="14" x2="15" y2="14" />
                    </svg>
                </div>
                <h3 class="features__card-title">Reportes con IA</h3>
                <p class="features__card-text">Haz preguntas sobre tu negocio en lenguaje natural y deja que la IA consulte tus datos, genere análisis e identifique información clave para entender tu operación y tomar mejores decisiones.</p>
            </article>
        </div>
    </div>
</section>
</div>
</section>

<!-- Planes -->
<section class="plans" id="planes">
    <img src="build/img/img2.png" alt="" class="plans__bg" aria-hidden="true">
    <div class="plans__bg-overlay"></div>
    <div class="container">
        <div class="section__header reveal">
            <span class="section__eyebrow">Planes</span>
            <h2 class="section__title">Encuentra el plan ideal para tu gimnasio, box o centro deportivo</h2>
            <p class="section__desc">Elige las funcionalidades y la capacidad que mejor se adapten al tamaño y las necesidades de tu gimnasio, box o centro de entrenamiento.</p>
        </div>

        <div class="plans__grid">
            <div class="plans__card reveal">
                <img src="build/img/pulse.png" alt="Zafiro Pulse" class="plans__card-img">
                <h3 class="plans__name">Zafiro Pulse</h3>
                <p class="plans__desc">Para gimnasios, boxes y centros de entrenamiento que buscan organizar su gestión y dar el primer paso hacia una administración digital.</p>
                <div class="plans__prices">
                    <div class="plans__price-row">
                        <div class="plans__price-values">
                            <span class="plans__price-amount">USD 11.99</span>
                            <span class="plans__price-ref">S/ 39</span>
                        </div>
                        <span class="plans__price-label">Mensual</span>
                    </div>
                    <div class="plans__price-row plans__price-row--annual">
                        <div class="plans__price-values">
                            <span class="plans__price-amount">USD 119.90</span>
                            <span class="plans__price-ref">S/ 390</span>
                        </div>
                        <span class="plans__price-label">Anual <small>(paga 10, usa 12)</small></span>
                    </div>
                </div>
                <ul class="plans__features">
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Máximo 2 usuarios</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Máximo 50 miembros</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Gestión de miembros</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Carnet QR digital</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Control de asistencia</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Gestión de planes de membresía</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Control de pagos</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Soporte vía email (48h)</li>
                </ul>
                <a href="https://app.zafiro.fit/formalta?id_plan=2" class="btn btn--ghost plans__cta">Comenzar</a>
            </div>

            <div class="plans__card plans__card--featured reveal">
                <span class="plans__badge">Más popular</span>
                <img src="build/img/momentum.png" alt="Zafiro Momentum" class="plans__card-img">
                <h3 class="plans__name">Zafiro Momentum</h3>
                <p class="plans__desc">Ideal para negocios en crecimiento que necesitan más capacidad, herramientas y control para optimizar su gestión.</p>
                <div class="plans__prices">
                    <div class="plans__price-row">
                        <div class="plans__price-values">
                            <span class="plans__price-amount">USD 29.99</span>
                            <span class="plans__price-ref">S/ 99</span>
                        </div>
                        <span class="plans__price-label">Mensual</span>
                    </div>
                    <div class="plans__price-row plans__price-row--annual">
                        <div class="plans__price-values">
                            <span class="plans__price-amount">USD 299.90</span>
                            <span class="plans__price-ref">S/ 990</span>
                        </div>
                        <span class="plans__price-label">Anual <small>(paga 10, usa 12)</small></span>
                    </div>
                </div>
                <ul class="plans__features">
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Máximo 5 usuarios</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Máximo 300 miembros</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Todo lo de Zafiro Pulse</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Ficha (EECC) por miembro</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Gestión de entrenadores</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Biblioteca de ejercicios</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Programas de entrenamiento y WODs</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Gestión de reservas</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Soporte vía email (24h)</li>
                </ul>
                <a href="https://app.zafiro.fit/formalta?id_plan=3" class="btn btn--primary plans__cta">Comenzar</a>
            </div>

            <div class="plans__card reveal">
                <img src="build/img/zenith.png" alt="Zafiro Zenith" class="plans__card-img">
                <h3 class="plans__name">Zafiro Zenith</h3>
                <p class="plans__desc">Para organizaciones que necesitan gestionar operaciones de mayor escala con capacidad ilimitada y herramientas avanzadas.</p>
                <div class="plans__prices">
                    <div class="plans__price-row">
                        <div class="plans__price-values">
                            <span class="plans__price-amount">USD 44.99</span>
                            <span class="plans__price-ref">S/ 149</span>
                        </div>
                        <span class="plans__price-label">Mensual</span>
                    </div>
                    <div class="plans__price-row plans__price-row--annual">
                        <div class="plans__price-values">
                            <span class="plans__price-amount">USD 449.90</span>
                            <span class="plans__price-ref">S/ 1,490</span>
                        </div>
                        <span class="plans__price-label">Anual <small>(paga 10, usa 12)</small></span>
                    </div>
                </div>
                <ul class="plans__features">
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Usuarios ilimitados</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Miembros ilimitados</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Todo lo de Zafiro Momentum</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Reportes con IA</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Exportación a PDF y Excel</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Historial de asistencia</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>Soporte vía WhatsApp y email (4h)</li>
                </ul>
                <a href="https://app.zafiro.fit/formalta?id_plan=4" class="btn btn--ghost plans__cta">Comenzar</a>
            </div>
        </div>
    </div>
</section>

<!-- Contacto -->
<section class="contact" id="contacto">
    <div class="container">
        <div class="contact__grid">
            <div class="contact__info reveal">
                <img src="build/img/img4.png" alt="" class="contact__info-bg" aria-hidden="true">
                <div class="contact__info-bg-overlay"></div>
                <span class="section__eyebrow">Contacto</span>
                <h2 class="contact__title">Hablemos sobre cómo mejorar la gestión de tu negocio</h2>
                <p class="contact__text">¿Tienes dudas sobre Zafiro o necesitas más información? Escríbenos y nuestro equipo te responderá en menos de 24 horas.</p>

                <div class="contact__items">
                    <div class="contact__item">
                        <div class="contact__item-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                        </div>
                        <div>
                            <div class="contact__item-label">Email</div>
                            <div class="contact__item-value">hola@zafiro.fit</div>
                        </div>
                    </div>
                    <div class="contact__item">
                        <div class="contact__item-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor" stroke="none">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                            </svg>
                        </div>
                        <div>
                            <div class="contact__item-label">WhatsApp</div>
                            <div class="contact__item-value">+51 941 434 183</div>
                        </div>
                    </div>
                    <div class="contact__item">
                        <div class="contact__item-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                        </div>
                        <div>
                            <div class="contact__item-label">Ubicación</div>
                            <div class="contact__item-value">Lima, Perú</div>
                        </div>
                    </div>
                </div>
            </div>

            <form class="contact__form reveal" method="POST" action="/inicio" novalidate>
                <?php Csrf::campo(); ?>
                <?php if (!empty($errores)): ?>
                    <div class="alertas">
                        <?php foreach ($errores as $error): ?>
                            <div class="alerta alerta--error">
                                <span><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <div class="contact__field">
                    <label for="nombre">Nombre completo *</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" value="<?php echo htmlspecialchars($nombre ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="contact__field">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" placeholder="tu@email.com" value="<?php echo htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="contact__field">
                    <label for="gimnasio">Nombre del gimnasio</label>
                    <input type="text" id="gimnasio" name="gimnasio" placeholder="Mi Gimnasio" value="<?php echo htmlspecialchars($gimnasio ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="contact__field">
                    <label for="mensaje">Mensaje *</label>
                    <textarea id="mensaje" name="mensaje" placeholder="Cuéntanos sobre tu gimnasio..." required></textarea>
                </div>
                <p class="contact__required-hint">Los campos con * son obligatorios.</p>
                <div class="contact__field contact__field--checkbox">
                    <label class="contact__checkbox" for="robot">
                        <input type="checkbox" id="robot" name="robot" value="1" required>
                        <span>No soy un robot</span>
                    </label>
                </div>
                <div class="contact__honeypot" aria-hidden="true">
                    <label for="website">Sitio web</label>
                    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                </div>
                <button type="submit" class="btn btn--primary contact__submit" id="contactSubmit">Enviar mensaje</button>
            </form>

            <!-- Modal de confirmación -->
            <div class="contact__modal" id="contactModal" aria-hidden="true">
                <div class="contact__modal-card">
                    <div class="contact__modal-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>
                    </div>
                    <p class="contact__modal-title">¡Mensaje enviado!</p>
                    <p class="contact__modal-text">En breve nuestro equipo se pondrá en contacto contigo. Gracias por escribirnos.</p>
                    <button type="button" class="btn btn--primary contact__modal-close" id="contactModalClose">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</section>