<?php
/**
 * ───────────────────────────────────────────────
 * 🗺️ NiBel Core - routes_modulo.php
 * ───────────────────────────────────────────────
 * Definición de rutas específicas del módulo base.
 * 
 * Cada archivo de rutas debe corresponder a un solo
 * controlador. Esto mantiene el proyecto ordenado y
 * modular.
 *
 * Ejemplo:
 *  /routes_modulo.php  → InicioController
 *
 * © NiBel Core Framework | Desarrollado por NiBel — 2026
 * ───────────────────────────────────────────────
 */

// Página inicial del módulo
$router->get('/', [InicioController::class, 'inicio']);
$router->get('/inicio', [InicioController::class, 'inicio']);
$router->post('/inicio', [InicioController::class, 'inicio']);
$router->get('/sitemap', [InicioController::class, 'sitemap']);



