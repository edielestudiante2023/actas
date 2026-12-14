<?php

namespace App\Controllers;

use App\Libraries\EmailService;
use App\Models\PasswordResetModel;
use App\Models\UsuarioModel;
use Throwable;

class PasswordReset extends BaseController
{
    private UsuarioModel $usuarios;
    private PasswordResetModel $resets;

    public function __construct()
    {
        $this->usuarios = new UsuarioModel();
        $this->resets = new PasswordResetModel();
    }

    public function requestForm()
    {
        return view('auth/forgot');
    }

    /** Mensaje único: no revela si el correo existe ni si el envío falló. */
    public const GENERIC_SENT = 'Si el correo está registrado, te enviamos un enlace para crear una nueva contraseña. Revisa también la carpeta de spam.';

    /** Límite de solicitudes por IP y por correo (ventana en segundos). */
    private const IP_LIMIT = 5;
    private const EMAIL_LIMIT = 3;
    private const WINDOW = 900;

    public function send()
    {
        if (! $this->validate(['email' => 'required|valid_email|max_length[190]'])) {
            return redirect()->back()->withInput()->with('error', 'Escribe un correo válido, por ejemplo nombre@dominio.com.');
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));

        // Se limita antes de consultar el usuario para no revelar si la cuenta existe.
        $throttler = service('throttler');
        $ip = (string) $this->request->getIPAddress();
        if (! $throttler->check(self::throttleKey('ip', $ip), self::IP_LIMIT, self::WINDOW)
            || ! $throttler->check(self::throttleKey('email', $email), self::EMAIL_LIMIT, self::WINDOW)) {
            return redirect()->back()->withInput()->with('error', 'Hiciste demasiadas solicitudes. Espera unos minutos e inténtalo de nuevo.');
        }

        $usuario = $this->usuarios->findByEmail($email);

        if ($usuario === null || $usuario['estado'] !== 'activo') {
            return redirect()->to('/login')->with('success', self::GENERIC_SENT);
        }

        $token = $this->resets->crear((int) $usuario['id_usuario'], $ip);
        $resetUrl = base_url('password/reset/' . $token);
        $html = view('emails/password_reset', [
            'usuario'  => $usuario,
            'resetUrl' => $resetUrl,
            'expira'   => date('d/m/Y H:i', time() + 3600),
        ]);

        try {
            (new EmailService())->sendHtml($email, (string) $usuario['nombre_completo'], 'Recuperar contraseña - Actas', $html);
        } catch (Throwable $e) {
            // El detalle va al log; al usuario se le muestra lo mismo que si no existiera la cuenta.
            log_message('error', 'Recuperar contraseña: falló el envío al usuario {id}: {msg}', [
                'id'  => $usuario['id_usuario'],
                'msg' => $e->getMessage(),
            ]);
        }

        return redirect()->to('/login')->with('success', self::GENERIC_SENT);
    }

    /**
     * Llave del throttler. Se hashea porque el caché rechaza caracteres reservados
     * ({}()/\@:), presentes en correos e IPv6.
     */
    public static function throttleKey(string $scope, string $value): string
    {
        return 'pwreset-' . $scope . '-' . hash('sha256', $value);
    }

    public function resetForm(string $token)
    {
        $reset = $this->resets->findValid($token);
        if ($reset === null) {
            return view('auth/reset_invalid');
        }

        return view('auth/reset', ['token' => $token]);
    }

    public function update(string $token)
    {
        $reset = $this->resets->findValid($token);
        if ($reset === null) {
            return view('auth/reset_invalid');
        }

        $rules = [
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->usuarios->update($reset['id_usuario'], [
            'password'   => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $this->resets->marcarUsado((int) $reset['id_reset']);

        return redirect()->to('/login')->with('success', 'Contraseña actualizada. Ya puedes ingresar.');
    }
}
