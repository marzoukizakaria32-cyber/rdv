<?php
require_once __DIR__ . '/includes/config.php';
startSession();

// Rediriger si déjà connecté
if (isLoggedIn()) {
    $role = $_SESSION['role'];
    if ($role === 'patient') header('Location: ' . url('pages/patient/dashboard.php'));
    elseif ($role === 'medecin') header('Location: ' . url('pages/medecin/dashboard.php'));
    elseif ($role === 'admin') header('Location: ' . url('pages/admin/dashboard.php'));
    exit;
}

$pageTitle = 'Accueil';
require_once __DIR__ . '/includes/header.php';
?>

<div class="hero">
    <h1>🏥 Gestion des Rendez-vous Médicaux</h1>
    <p>Prenez rendez-vous avec vos médecins en quelques clics, simplement et rapidement.</p>
    <div class="hero-actions">
        <a href="<?= url('register.php') ?>" class="btn btn-primary">Créer un compte</a>
        <a href="<?= url('login.php') ?>" class="btn btn-outline">Se connecter</a>
    </div>
</div>

<div class="grid-3" style="margin-top:2rem;">
    <div class="card" style="text-align:center;">
        <div style="font-size:2.5rem;margin-bottom:.5rem;">🔍</div>
        <h3>Recherche</h3>
        <p style="color:var(--muted);font-size:.9rem;">Trouvez un médecin par spécialité ou par nom.</p>
    </div>
    <div class="card" style="text-align:center;">
        <div style="font-size:2.5rem;margin-bottom:.5rem;">📅</div>
        <h3>Réservation</h3>
        <p style="color:var(--muted);font-size:.9rem;">Réservez un créneau disponible en ligne.</p>
    </div>
    <div class="card" style="text-align:center;">
        <div style="font-size:2.5rem;margin-bottom:.5rem;">🔔</div>
        <h3>Suivi</h3>
        <p style="color:var(--muted);font-size:.9rem;">Consultez et gérez vos rendez-vous à tout moment.</p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
