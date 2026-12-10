<?php

namespace app\services;

use app\models\UserModel;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailerException;

/**
 * Servicio compartido para la recuperación de contraseña en 2 pasos (OTP por correo).
 */
class PasswordRecoveryService
{
    private const OTP_TTL_SECONDS = 900; // 15 minutos
    private const MAX_OTP_INTENTOS = 5;
    private const PASSWORD_REGEX = '/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';

    /**
     * Crea una instancia configurada de PHPMailer usando las variables de entorno SMTP.
     */
    private static function crearMailer(): PHPMailer
    {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host       = $_ENV['MAIL_HOST'] ?? 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $_ENV['MAIL_USER'] ?? 'voidnova04@gmail.com';
        $mail->Password   = $_ENV['MAIL_PASS'] ?? 'kjrybizdawrdfjdc';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = (int)($_ENV['MAIL_PORT'] ?? 587);
        $mail->CharSet    = 'UTF-8';
        $mail->Timeout    = 10;
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true
            ]
        ];

        $fromEmail = $_ENV['MAIL_FROM_EMAIL'] ?? ($_ENV['MAIL_USER'] ?? 'voidnova04@gmail.com');
        $fromName  = $_ENV['MAIL_FROM_NAME'] ?? 'Nova Void Store';
        $mail->setFrom($fromEmail, $fromName);

        return $mail;
    }

    /**
     * Busca la cuenta respetando el filtro de rol configurado (solo admin, solo cliente o general).
     */
    private static function buscarUsuarioPorAlcance(string $email, bool $onlyAdmin, bool $onlyClient)
    {
        if ($onlyAdmin) {
            return UserModel::findAdminByEmail($email);
        }
        if ($onlyClient) {
            return UserModel::findClientByEmail($email);
        }
        return UserModel::findEmail($email);
    }

    /**
     * Procesa el flujo de recuperación de contraseña de 2 pasos para clientes o administradores.
     *
     * @param array $opciones ['sessionKey' => string, 'onlyAdmin' => bool, 'onlyClient' => bool, 'contextLabel' => string]
     * @return array ['paso' => int, 'error' => ?string, 'mensajeExito' => ?string, 'emailRecuperar' => string, 'completado' => bool]
     */
    public static function procesar(array $opciones = []): array
    {
        $sessionKey   = $opciones['sessionKey'] ?? 'recuperar_codigo';
        $onlyAdmin    = !empty($opciones['onlyAdmin']);
        $onlyClient   = !$onlyAdmin && !empty($opciones['onlyClient']);
        $contextLabel = $opciones['contextLabel'] ?? ($onlyAdmin ? 'Recuperación de Contraseña - Panel Administrador' : 'Recuperación de Contraseña');

        $error          = null;
        $mensajeExito   = null;
        $paso           = 1;
        $emailRecuperar = '';
        $completado     = false;

        if (!empty($_SESSION[$sessionKey]['email'])) {
            if (time() > ($_SESSION[$sessionKey]['expira'] ?? 0)) {
                unset($_SESSION[$sessionKey]);
                $error = "El código de verificación ha expirado. Por favor solicita uno nuevo.";
            } else {
                $paso           = 2;
                $emailRecuperar = $_SESSION[$sessionKey]['email'];
            }
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            return compact('paso', 'error', 'mensajeExito', 'emailRecuperar', 'completado');
        }

        $accion = $_POST['accion'] ?? '';

        if ($accion === 'solicitar_codigo' || (isset($_POST['email']) && !isset($_POST['codigo']))) {
            $email = trim($_POST['email'] ?? '');

            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return [
                    'paso'           => 1,
                    'error'          => "Por favor ingresa un correo electrónico válido.",
                    'mensajeExito'   => null,
                    'emailRecuperar' => '',
                    'completado'     => false
                ];
            }

            $usuario = self::buscarUsuarioPorAlcance($email, $onlyAdmin, $onlyClient);
            if (!$usuario) {
                $mensajeNoEncontrado = $onlyAdmin
                    ? "No existe ninguna cuenta de administrador registrada con ese correo electrónico."
                    : ($onlyClient
                        ? "No existe ninguna cuenta de cliente registrada con ese correo electrónico."
                        : "No existe ninguna cuenta registrada con ese correo electrónico.");

                return [
                    'paso'           => 1,
                    'error'          => $mensajeNoEncontrado,
                    'mensajeExito'   => null,
                    'emailRecuperar' => '',
                    'completado'     => false
                ];
            }

            $codigo = str_pad((string)random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
            $_SESSION[$sessionKey] = [
                'email'    => $email,
                'codigo'   => $codigo,
                'expira'   => time() + self::OTP_TTL_SECONDS,
                'intentos' => 0
            ];

            if (self::enviarCorreoCodigo($email, $codigo, $contextLabel)) {
                $mensajeExito   = "Se ha enviado un código de verificación de 6 dígitos a tu correo.";
                $paso           = 2;
                $emailRecuperar = $email;
            } else {
                unset($_SESSION[$sessionKey]);
                $error = "No se pudo enviar el correo de verificación. Por favor intenta nuevamente.";
                $paso  = 1;
            }

            return compact('paso', 'error', 'mensajeExito', 'emailRecuperar', 'completado');
        }

        if ($accion === 'confirmar_codigo' || isset($_POST['codigo'])) {
            $sesion = $_SESSION[$sessionKey] ?? null;

            if (empty($sesion) || empty($sesion['codigo'])) {
                return [
                    'paso'           => 1,
                    'error'          => "La sesión de recuperación no es válida o expiró. Por favor solicita un nuevo código.",
                    'mensajeExito'   => null,
                    'emailRecuperar' => '',
                    'completado'     => false
                ];
            }

            if (time() > ($sesion['expira'] ?? 0)) {
                unset($_SESSION[$sessionKey]);
                return [
                    'paso'           => 1,
                    'error'          => "El código ha expirado. Por favor solicita uno nuevo.",
                    'mensajeExito'   => null,
                    'emailRecuperar' => '',
                    'completado'     => false
                ];
            }

            $emailRecuperar    = $sesion['email'];
            $paso              = 2;
            $codigoIngresado   = trim($_POST['codigo'] ?? '');
            $nuevaPassword     = $_POST['nueva_password'] ?? '';
            $confirmarPassword = $_POST['confirmar_password'] ?? '';

            if (!hash_equals((string)$sesion['codigo'], $codigoIngresado)) {
                $intentos = (int)($sesion['intentos'] ?? 0) + 1;
                if ($intentos >= self::MAX_OTP_INTENTOS) {
                    unset($_SESSION[$sessionKey]);
                    return [
                        'paso'           => 1,
                        'error'          => "Superaste el máximo de intentos permitidos. Por seguridad, solicita un nuevo código.",
                        'mensajeExito'   => null,
                        'emailRecuperar' => '',
                        'completado'     => false
                    ];
                }

                $_SESSION[$sessionKey]['intentos'] = $intentos;
                $error = "El código de verificación ingresado es incorrecto.";
                return compact('paso', 'error', 'mensajeExito', 'emailRecuperar', 'completado');
            }

            if ($nuevaPassword !== $confirmarPassword) {
                $error = "Las contraseñas no coinciden.";
                return compact('paso', 'error', 'mensajeExito', 'emailRecuperar', 'completado');
            }

            if (!preg_match(self::PASSWORD_REGEX, $nuevaPassword)) {
                $error = "La nueva contraseña debe tener al menos 8 caracteres, una mayúscula, un número y un símbolo especial.";
                return compact('paso', 'error', 'mensajeExito', 'emailRecuperar', 'completado');
            }

            // Revalidar que la cuenta siga cumpliendo el criterio de rol antes de actualizar
            $usuarioActual = self::buscarUsuarioPorAlcance($emailRecuperar, $onlyAdmin, $onlyClient);

            if (!$usuarioActual) {
                unset($_SESSION[$sessionKey]);
                return [
                    'paso'           => 1,
                    'error'          => "No se encontró la cuenta asociada para actualizar la contraseña.",
                    'mensajeExito'   => null,
                    'emailRecuperar' => '',
                    'completado'     => false
                ];
            }

            $passwordHash = password_hash($nuevaPassword, PASSWORD_DEFAULT);
            UserModel::actualizarPasswordPorEmail($emailRecuperar, $passwordHash);
            unset($_SESSION[$sessionKey]);

            self::enviarCorreoConfirmacion($emailRecuperar, $contextLabel);
            $completado = true;
        }

        return compact('paso', 'error', 'mensajeExito', 'emailRecuperar', 'completado');
    }

    private static function enviarCorreoCodigo(string $email, string $codigo, string $contextLabel): bool
    {
        try {
            $mail = self::crearMailer();
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Código de verificación - Nova Void Store';
            $tituloHtml    = htmlspecialchars($contextLabel);
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; max-width: 500px; margin: 0 auto; padding: 25px; border: 1px solid #e5e7eb; border-radius: 12px; background-color: #ffffff;'>
                    <h2 style='color: #111827; text-align: center; margin-bottom: 10px;'>Nova Void Store</h2>
                    <h3 style='color: #374151; text-align: center; font-weight: normal; margin-top: 0;'>{$tituloHtml}</h3>
                    <p style='color: #4b5563; font-size: 14px;'>Hola,</p>
                    <p style='color: #4b5563; font-size: 14px;'>Has solicitado restablecer tu contraseña. Utiliza el siguiente código de 6 dígitos para verificar tu identidad y crear tu nueva clave:</p>
                    <div style='text-align: center; margin: 25px 0;'>
                        <span style='font-size: 32px; font-weight: bold; letter-spacing: 8px; background-color: #f3f4f6; padding: 12px 24px; border-radius: 8px; display: inline-block; color: #111827; font-family: monospace;'>{$codigo}</span>
                    </div>
                    <p style='color: #6b7280; font-size: 13px;'>Este código expirará en <strong>15 minutos</strong>. Si no solicitaste este cambio, puedes ignorar este mensaje.</p>
                    <hr style='border: none; border-top: 1px solid #e5e7eb; margin: 20px 0;'>
                    <p style='color: #9ca3af; font-size: 11px; text-align: center; margin: 0;'>Nova Void Store - Todos los derechos reservados.</p>
                </div>
            ";
            $mail->AltBody = "Tu código de verificación para Nova Void Store es: {$codigo}. Válido por 15 minutos.";

            $mail->send();
            return true;
        } catch (MailerException $e) {
            return false;
        }
    }

    private static function enviarCorreoConfirmacion(string $email, string $contextLabel): void
    {
        try {
            $mail = self::crearMailer();
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Contraseña actualizada - Nova Void Store';
            $tituloHtml    = htmlspecialchars($contextLabel);
            $mail->Body    = "
                <h2>Contraseña Actualizada</h2>
                <p style='color: #6b7280; font-size: 13px;'>{$tituloHtml}</p>
                <p>Hola, tu contraseña en <strong>Nova Void Store</strong> fue actualizada exitosamente mediante el código de verificación.</p>
                <p>Si no realizaste este cambio, comunícate con nosotros de inmediato.</p>
            ";
            $mail->AltBody = 'Tu contraseña en Nova Void Store fue actualizada exitosamente.';

            $mail->send();
        } catch (MailerException $e) {
            // Continuar si falla el correo informativo secundario
        }
    }
}
