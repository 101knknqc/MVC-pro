<?php
declare(strict_types=1);
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Auth.php';

class ControllerAuth extends Controller
{
    public function __construct(array $url)
    {
        $action = strtolower($url[1] ?? 'login');
        if ($action === 'logout') {
            $this->logout();
            return;
        }
        if (!in_array($action, ['login', 'register'], true)) {
            http_response_code(404);
            $action = 'login';
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
                $error = 'La session du formulaire a expiré. Réessaie.';
            } else {
                try {
                    $auth = new Auth();
                    if ($action === 'register') {
                        $username = trim((string)($_POST['username'] ?? ''));
                        $email = trim((string)($_POST['email'] ?? ''));
                        $password = (string)($_POST['password'] ?? '');
                        if (!preg_match('/^[a-zA-Z0-9_]{3,40}$/', $username)) {
                            throw new DomainException('Le nom d’utilisateur doit contenir de 3 à 40 lettres, chiffres ou tirets bas.');
                        }
                        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            throw new DomainException('Entre une adresse courriel valide.');
                        }
                        if (strlen($password) < 10) {
                            throw new DomainException('Ton mot de passe doit contenir au moins 10 caractères.');
                        }
                        $userId = $auth->register($username, $email, $password);
                        $_SESSION['user'] = ['id' => $userId, 'username' => $username, 'email' => mb_strtolower($email), 'role' => 'member'];
                    } else {
                        $user = $auth->authenticate(trim((string)($_POST['identity'] ?? '')), (string)($_POST['password'] ?? ''));
                        if (!$user) {
                            throw new DomainException('Identifiants incorrects.');
                        }
                        session_regenerate_id(true);
                        $_SESSION['user'] = $user;
                    }
                    header('Location: /fr/');
                    exit;
                } catch (DomainException $e) {
                    $error = $e->getMessage();
                } catch (Throwable $e) {
                    $error = 'Impossible de traiter ta demande pour le moment. Vérifie la connexion à la base de données.';
                }
            }
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        $view = new View(ucfirst($action));
        $view->generate([
            'error' => $error,
            'csrfToken' => $_SESSION['csrf_token'],
        ], true, $action === 'login' ? 'Connexion' : 'Créer un compte');
    }

    private function logout(): void
    {
        unset($_SESSION['user']);
        session_regenerate_id(true);
        header('Location: /fr/');
        exit;
    }
}
