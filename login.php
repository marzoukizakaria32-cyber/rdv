<?php
// US-02 : Connexion
require_once __DIR__ . '/includes/config.php';
startSession();

if (isLoggedIn()) { header('Location: ' . url('index.php')); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        try {
            $db   = getDB();
            $stmt = $db->prepare('SELECT * FROM users WHERE email = ? AND actif = 1 LIMIT 1');
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['mot_de_passe'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nom']     = $user['nom'];
                $_SESSION['prenom']  = $user['prenom'];
                $_SESSION['role']    = $user['role'];

                // Rediriger selon le rôle
                if ($user['role'] === 'patient')  header('Location: ' . url('pages/patient/dashboard.php'));
                elseif ($user['role'] === 'medecin') header('Location: ' . url('pages/medecin/dashboard.php'));
                elseif ($user['role'] === 'admin')   header('Location: ' . url('pages/admin/dashboard.php'));
                exit;
            } else {
                $error = 'Email ou mot de passe incorrect.';
            }
        } catch (PDOException $e) {
            $error = 'Erreur base de données.';
        }
    }
}

$pageTitle = 'Connexion';
require_once __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-box">
        <h2>🔐 Connexion</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control"
                       value="<?= e($_POST['email'] ?? '') ?>" required autofocus>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Se connecter</button>
        </form>

        <p style="text-align:center;margin-top:1rem;font-size:.9rem;">
            Pas encore de compte ? <a href="<?= url('register.php') ?>">S'inscrire</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
