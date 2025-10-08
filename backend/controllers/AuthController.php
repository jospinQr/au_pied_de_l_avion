<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../utils/Validator.php';
require_once __DIR__ . '/../utils/Security.php';
require_once __DIR__ . '/../utils/Response.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function login($payload) {
        $validator = new Validator();
        if (!$validator->validateLogin($payload) || $validator->fails()) {
            return Response::validationError($validator->errors());
        }
        Security::checkRateLimit('login:' . ($_SERVER['REMOTE_ADDR'] ?? 'cli'));

        $user = $this->userModel->authenticate($payload['username'], $payload['password']);
        if (!$user) {
            Security::logFailedLogin($payload['username'] ?? 'unknown', $_SERVER['REMOTE_ADDR'] ?? 'cli');
            return Response::unauthorized('Identifiants invalides');
        }

        Security::login($user['id'], $user['role']);
        unset($user['password_hash']);
        return Response::success(['user' => $user], 'Connexion réussie');
    }

    public function logout() {
        Security::logout();
        return Response::success(null, 'Déconnexion réussie');
    }

    public function me() {
        if (!Security::isLoggedIn()) {
            return Response::success(['user' => null]);
        }
        $user = $this->userModel->findById(Security::getUserId());
        if ($user) { unset($user['password_hash']); }
        return Response::success(['user' => $user]);
    }
}
