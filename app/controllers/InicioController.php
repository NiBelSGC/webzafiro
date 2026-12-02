<?php

/**
 * ───────────────────────────────────────────────
 * ⚙️ NiBel Core - InicioController.php
 * ───────────────────────────────────────────────
 * Controlador genérico base para el framework NiBel Core.
 *
 * Esta plantilla define la estructura que deben seguir todos
 * los controladores del sistema. Está pensada para trabajar
 * con el patrón MVC y con los modelos basados en Active Record.
 *
 * © NiBel Core Framework | Desarrollado por Weimar — 2025
 * ───────────────────────────────────────────────
 */

use Model\ModeloEjemplo;
use PHPMailer\PHPMailer\PHPMailer;

class InicioController
{
    /**
     * 🧭 Método inicio()
     * ------------------------------------------------
     * Punto de entrada genérico para mostrar la página
     * principal del módulo. Cada controlador puede
     * sobrescribirlo o adaptarlo.
     *
     * @param Router $router Instancia del enrutador principal.
     */
    public static function inicio(Router $router)
    {

        $errores = [];
        $nombre = '';
        $email = '';
        $gimnasio = '';
        $mensaje = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

            $nombre = $_POST['nombre'] ?? null;
            $email = $_POST['email'] ?? null;
            $gimnasio = $_POST['gimnasio'] ?? null;
            $mensaje = $_POST['mensaje'] ?? null;
            $robot = $_POST['robot'] ?? null;
            $website = $_POST['website'] ?? null;

            if (!$nombre) {
                $errores[] = 'Debes indicar tu nombre';
            }

            if (!$email) {
                $errores[] = 'Debes registrar tu email';
            }

            if (!$gimnasio) {
                $errores[] = 'Registra por favor en nombre de tu centro de entrenamiento';
            }

            if (!$mensaje) {
                $errores[] = 'Debes colocar un mensaje';
            }

            if ($robot !== '1') {
                $errores[] = 'Debes confirmar que no eres un robot';
            }

            if (!empty($website)) {
                $errores[] = 'Error de validación';
            }

            if ($isAjax) {
                if (!empty($errores)) {
                    header('Content-Type: application/json; charset=UTF-8');
                    echo json_encode(['ok' => false, 'errores' => $errores, 'csrf' => Csrf::generarToken()]);
                    exit;
                }

                $mail = new PHPMailer();
                $mail->isSMTP();
                $mail->Host = $_ENV['EMAIL_HOST'];
                $mail->SMTPAuth = true;
                $mail->Username = $_ENV['EMAIL_USER'];
                $mail->Password = $_ENV['EMAIL_PASS'];
                $mail->SMTPSecure = 'tls';
                $mail->Port = $_ENV['EMAIL_PORT'];

                $mail->setFrom($_ENV['EMAIL_USER'], 'Zafiro Web');
                $mail->addAddress('wmuroa@gmail.com', 'Weimar Muro');
                $mail->addReplyTo($email, $nombre);

                $nombreEsc = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');
                $emailEsc = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
                $gimnasioEsc = htmlspecialchars($gimnasio, ENT_QUOTES, 'UTF-8');
                $mensajeEsc = nl2br(htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'));

                $contenido = '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Nuevo mensaje de contacto</title></head>'
                    . '<body style="margin:0;padding:0;background-color:#0f172a;font-family:Inter,Arial,Helvetica,sans-serif;">'
                    . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#0f172a;padding:32px 16px;"><tr><td align="center">'
                    . '<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:linear-gradient(160deg,rgba(30,41,59,0.95),rgba(15,23,42,0.98));border:1px solid rgba(255,255,255,0.1);border-radius:16px;overflow:hidden;">'
                    . '<tr><td style="padding:24px 32px;background:linear-gradient(135deg,#3b82f6,#22d3ee);">'
                    . '<h1 style="margin:0;color:#ffffff;font-size:20px;font-weight:700;letter-spacing:-0.01em;">Zafiro &middot; Nuevo mensaje de contacto</h1>'
                    . '<p style="margin:6px 0 0;color:rgba(255,255,255,0.85);font-size:13px;">Recibido desde el formulario web</p>'
                    . '</td></tr>'
                    . '<tr><td style="padding:28px 32px;">'
                    . '<p style="margin:0 0 16px;color:#94a3b8;font-size:14px;">Tienes un nuevo mensaje enviado desde la web de Zafiro.</p>'
                    . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">'
                    . '<tr><td style="padding:10px 0;color:#64748b;font-size:12px;text-transform:uppercase;letter-spacing:0.08em;width:120px;vertical-align:top;">Nombre</td><td style="padding:10px 0;color:#ffffff;font-size:14px;font-weight:600;">' . $nombreEsc . '</td></tr>'
                    . '<tr><td style="padding:10px 0;color:#64748b;font-size:12px;text-transform:uppercase;letter-spacing:0.08em;vertical-align:top;">Email</td><td style="padding:10px 0;color:#60a5fa;font-size:14px;"><a href="mailto:' . $emailEsc . '" style="color:#60a5fa;text-decoration:none;">' . $emailEsc . '</a></td></tr>'
                    . '<tr><td style="padding:10px 0;color:#64748b;font-size:12px;text-transform:uppercase;letter-spacing:0.08em;vertical-align:top;">Centro</td><td style="padding:10px 0;color:#ffffff;font-size:14px;">' . $gimnasioEsc . '</td></tr>'
                    . '</table>'
                    . '<div style="margin:20px 0 8px;color:#64748b;font-size:12px;text-transform:uppercase;letter-spacing:0.08em;">Mensaje</div>'
                    . '<div style="background:rgba(15,23,42,0.6);border:1px solid rgba(255,255,255,0.1);border-radius:12px;padding:16px;color:#e2e8f0;font-size:14px;line-height:1.6;">' . $mensajeEsc . '</div>'
                    . '<div style="margin-top:24px;text-align:center;">'
                    . '<a href="mailto:' . $emailEsc . '?subject=Re:%20Contacto%20Zafiro" style="display:inline-block;padding:12px 24px;border-radius:10px;background:linear-gradient(135deg,#3b82f6,#22d3ee);color:#ffffff;font-size:14px;font-weight:600;text-decoration:none;">Responder al cliente</a>'
                    . '</div>'
                    . '</td></tr>'
                    . '<tr><td style="padding:16px 32px;border-top:1px solid rgba(255,255,255,0.1);text-align:center;">'
                    . '<p style="margin:0;color:#64748b;font-size:12px;">&copy; 2026 Zafiro &middot; Gestión de gimnasios</p>'
                    . '</td></tr>'
                    . '</table>'
                    . '</td></tr></table>'
                    . '</body></html>';

                $mail->isHTML(true);
                $mail->CharSet = 'UTF-8';
                $mail->Subject = 'Nuevo mensaje de contacto - ' . $nombre;
                $mail->Body    = $contenido;
                $mail->AltBody = "Tienes un nuevo mensaje de {$nombre} ({$email}) del centro {$gimnasio}:\n\n{$mensaje}";

                if ($mail->send()) {
                    header('Content-Type: application/json; charset=UTF-8');
                    echo json_encode(['ok' => true, 'csrf' => Csrf::generarToken()]);
                } else {
                    header('Content-Type: application/json; charset=UTF-8');
                    echo json_encode(['ok' => false, 'errores' => ['No se pudo enviar el mensaje. Inténtalo de nuevo.'], 'debug' => $mail->ErrorInfo, 'csrf' => Csrf::generarToken()]);
                }
                exit;
            }

            if (empty($errores)) {
                $mail = new PHPMailer();
                $mail->isSMTP();
                $mail->Host = $_ENV['EMAIL_HOST'];
                $mail->SMTPAuth = true;
                $mail->Username = $_ENV['EMAIL_USER'];
                $mail->Password = $_ENV['EMAIL_PASS'];
                $mail->SMTPSecure = 'tls';
                $mail->Port = $_ENV['EMAIL_PORT'];

                $mail->setFrom($_ENV['EMAIL_USER'], 'Zafiro Web');
                $mail->addAddress('wmuroa@gmail.com', 'Weimar Muro');
                $mail->addReplyTo($email, $nombre);

                $nombreEsc = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');
                $emailEsc = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
                $gimnasioEsc = htmlspecialchars($gimnasio, ENT_QUOTES, 'UTF-8');
                $mensajeEsc = nl2br(htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'));

                $contenido = '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"></head><body>'
                    . '<p>Tienes un nuevo mensaje</p>'
                    . '<p>De: ' . $nombreEsc . ' del centro de entrenamiento: ' . $gimnasioEsc . '</p>'
                    . '<p>Mensaje: ' . $mensajeEsc . '</p>'
                    . '</body></html>';

                $mail->isHTML(true);
                $mail->CharSet = 'UTF-8';
                $mail->Subject = 'Nuevo mensaje de contacto - ' . $nombre;
                $mail->Body    = $contenido;
                $mail->AltBody = "Tienes un nuevo mensaje de {$nombre} ({$email}) del centro {$gimnasio}:\n\n{$mensaje}";

                if ($mail->send()) {
                    echo 'Mensaje enviado correctamente';
                } else {
                    echo 'Mensaje no enviado: ' . $mail->ErrorInfo;
                }
            }
        }
        $router->render('inicio', [
            'errores' => $errores,
            'seo' => [
                'titulo' => 'Software de Gestión para Centros de Entrenamiento | Zafiro',
                'descripcion' => 'Administra socios, membresías, asistencias, entrenadores y pagos de tu centro de entrenamiento con Zafiro. Una plataforma diseñada para gimnasios, boxes y estudios deportivos',
                'canonical' => 'https://zafiro.fit/',
                'robots' => 'index, follow'
            ]
        ]);
    }

    public static function sitemap(Router $router)
    {

        $router->renderXML('sitemap', []);
    }
}

