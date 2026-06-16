<?php
class AuthController {
    public function login(array $body): void {
        $email    = trim($body['email']    ?? '');
        $password = $body['password'] ?? '';
        if (!$email || !$password) { Response::error('Email et mot de passe requis.'); return; }

        $db   = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM utilisateur WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if (!$user) { Response::error('Email ou mot de passe incorrect.'); return; }

        // Supporte hash bcrypt ET mot de passe en clair (dev)
        $ok = password_verify($password, $user['password']) || $password === $user['password'];
        if (!$ok) { Response::error('Email ou mot de passe incorrect.'); return; }

        Response::success([
            'id'    => $user['numUtilisateur'],
            'nom'   => $user['nom'],
            'tell'  => $user['tell'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ], 'Connexion réussie.');
    }
}
