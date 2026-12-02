<?php
// -----------------------------------------------------------------------------
// NiBel Core (Framework) - Clase Router
// -----------------------------------------------------------------------------
// Se encarga de:
// - Registrar las rutas GET y POST.
// - Detectar la URL actual solicitada.
// - Proteger rutas privadas mediante sesión.
// - Llamar al controlador o vista correspondiente.
// - Renderizar vistas con distintos layouts (Login, Principal, Interior).
// -----------------------------------------------------------------------------

class Router
{
    // -------------------------------------------------------------------------
    // Propiedades
    // -------------------------------------------------------------------------
    public $rutasGET = [];
    public $rutasPOST = [];
    public $urlActual = '';

    // -------------------------------------------------------------------------
    // Registro de rutas
    // -------------------------------------------------------------------------

    public function get($url, $fn)
    {
        $url = rtrim($url, '/');
        if ($url === '') {
            $url = '/';
        }

        $this->rutasGET[$url] = $fn;
    }

    public function post($url, $fn)
    {
        $url = rtrim($url, '/');
        if ($url === '') {
            $url = '/';
        }

        $this->rutasPOST[$url] = $fn;
    }

    // -------------------------------------------------------------------------
    // Verificación y ejecución de rutas
    // -------------------------------------------------------------------------

    public function comprobarRutas()
    {
        // Crear instancia Request
        $request = new Request();

        // Obtener URL y método
        $urlActual = $request->url();
        $metodo = $request->method();

        // Guardar URL actual
        $this->urlActual = $urlActual;

        // Buscar ruta registrada
        if ($metodo === 'GET') {

            $fn = $this->rutasGET[$urlActual] ?? null;

        } else {

            // Mantener validación CSRF para formularios POST
            Csrf::validarToken($request->post('csrf_token'));

            $fn = $this->rutasPOST[$urlActual] ?? null;
        }

        // Ejecutar ruta o mostrar error 404
        if ($fn) {

            call_user_func($fn, $this, $request);

        } else {

            http_response_code(404);

            $errorPage = __DIR__ . '/public/404.html';

            if (file_exists($errorPage)) {

                readfile($errorPage);

            } else {

                echo '<h1>404 - Página no encontrada</h1>';

            }
        }
    }

    // -------------------------------------------------------------------------
    // Renderizado
    // -------------------------------------------------------------------------

    public function render($view, $datos = [])
    {
        foreach ($datos as $key => $value) {
            $$key = $value;
        }

        ob_start();

        include __DIR__ . "/app/views/$view.php";

        $contenido = ob_get_clean();

        include __DIR__ . "/app/views/layout.php";
    }

    public function renderXML($view, $datos = [])
    {
        foreach ($datos as $key => $value) {
            $$key = $value;
        }

        ob_start();

        include __DIR__ . "/app/views/$view.php";

        $contenido = ob_get_clean();
    }
}