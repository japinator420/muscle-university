<?php

class AuthController
{
    private UsuarioModel $usuarioModel;
    private const LONGITUD_MINIMA_PASSWORD = 8;

    public function __construct(UsuarioModel $usuarioModel)
    {
        $this->usuarioModel = $usuarioModel;
        $this->iniciarSesionSiNoExiste();
    }

    public function register(array $entrada): void
    {
        $nombre = trim((string) ($entrada['nombre'] ?? ''));
        $correo = strtolower(trim((string) ($entrada['correo'] ?? '')));
        $password = (string) ($entrada['password'] ?? '');

        $edad = null;
        if (array_key_exists('edad', $entrada) && $entrada['edad'] !== null && $entrada['edad'] !== '') {
            if (!is_numeric($entrada['edad']) || (int) $entrada['edad'] != $entrada['edad']) {
                $this->responderJson(400, [
                    'ok' => false,
                    'mensaje' => 'La edad debe ser un número entero.',
                ]);
                return;
            }
            $edad = (int) $entrada['edad'];
            if ($edad < 14 || $edad > 120) {
                $this->responderJson(400, [
                    'ok' => false,
                    'mensaje' => 'La edad debe estar entre 14 y 120 años.',
                ]);
                return;
            }
        }

        if ($nombre === '' || mb_strlen($nombre) > 50) {
            $this->responderJson(400, [
                'ok' => false,
                'mensaje' => 'El nombre es obligatorio y debe tener máximo 50 caracteres.',
            ]);
            return;
        }

        if ($correo === '' || mb_strlen($correo) > 100 || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $this->responderJson(400, [
                'ok' => false,
                'mensaje' => 'Debe proporcionar un correo electrónico válido.',
            ]);
            return;
        }

        if (mb_strlen($password) < self::LONGITUD_MINIMA_PASSWORD) {
            $this->responderJson(400, [
                'ok' => false,
                'mensaje' => 'La contraseña debe tener al menos ' . self::LONGITUD_MINIMA_PASSWORD . ' caracteres.',
            ]);
            return;
        }

        if ($this->usuarioModel->correoExiste($correo)) {
            $this->responderJson(409, [
                'ok' => false,
                'mensaje' => 'Ya existe una cuenta registrada con ese correo.',
            ]);
            return;
        }

        try {
            // Registro público entra como 'cliente' y activo (1)
            $nuevoId = $this->usuarioModel->crear([
                'nombre' => $nombre,
                'correo' => $correo,
                'password' => $password,
                'rol' => 'cliente',
                'edad' => $edad,
                'inicio_contrato' => null,
                'estado' => 1,
            ]);

            $usuarioCreado = $this->usuarioModel->obtenerPorId($nuevoId);
            if ($usuarioCreado) {
                $this->guardarSesionUsuario($usuarioCreado);
            }

            $this->responderJson(201, [
                'ok' => true,
                'mensaje' => 'Registro completado e inicio de sesión automático.',
                'data' => $usuarioCreado,
            ]);
        } catch (PDOException $e) {
            $esDuplicado = $e->getCode() === '23000' || $e->getCode() === '23505';
            $this->responderJson($esDuplicado ? 409 : 400, [
                'ok' => false,
                'mensaje' => $esDuplicado
                    ? 'Ya existe una cuenta registrada con ese correo.'
                    : 'No se pudo completar el registro.',
            ]);
        }

    }

    public function login(array $entrada): void
    {
        $correo = strtolower(trim((string) ($entrada['correo'] ?? '')));
        $password = (string) ($entrada['password'] ?? '');

        if ($correo === '' || $password === '') {
            $this->responderJson(400, [
                'ok' => false,
                'mensaje' => 'Debe ingresar correo y contraseña.',
            ]);
            return;
        }

        $usuario = $this->usuarioModel->obtenerPorCorreoConHash($correo);
        $hash = $usuario['password_hash'] ?? '';

        if (!$usuario || !is_string($hash) || $hash === '' || !password_verify($password, $hash)) {
            $this->responderJson(401, [
                'ok' => false,
                'mensaje' => 'Correo o contraseña incorrectos.',
            ]);
            return;
        }

        if ((int) ($usuario['estado'] ?? 0) !== 1) {
            $this->responderJson(403, [
                'ok' => false,
                'mensaje' => 'Esta cuenta se encuentra inactiva.',
            ]);
            return;
        }

        $this->guardarSesionUsuario($usuario);

        // Nunca devolver password_hash al cliente
        unset($usuario['password_hash']);

        $this->responderJson(200, [
            'ok' => true,
            'mensaje' => 'Inicio de sesión exitoso.',
            'data' => $usuario,
        ]);
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        $this->responderJson(200, [
            'ok' => true,
            'mensaje' => 'Sesión cerrada correctamente.',
        ]);
    }

    public function me(): void
    {
        if (empty($_SESSION['usuario'])) {
            $this->responderJson(401, [
                'ok' => false,
                'mensaje' => 'No hay sesión activa.',
            ]);
            return;
        }

        $this->responderJson(200, [
            'ok' => true,
            'data' => $_SESSION['usuario'],
        ]);
    }

    private function iniciarSesionSiNoExiste(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    private function guardarSesionUsuario(array $usuario): void
    {
        session_regenerate_id(true);
        $_SESSION['usuario'] = [
            'id_usuario' => (int) $usuario['id_usuario'],
            'nombre' => (string) $usuario['nombre'],
            'correo' => (string) $usuario['correo'],
            'rol' => (string) $usuario['rol'],
        ];
    }

    private function responderJson(int $codigoHttp, array $payload): void
    {
        http_response_code($codigoHttp);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    }
}