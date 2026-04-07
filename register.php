<?php
// US-01 : Inscription patient ou médecin
require_once __DIR__ . '/includes/config.php';
startSession();

if (isLoggedIn()) { header('Location: ' . url('index.php')); exit; }

$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom        = trim($_POST['nom']        ?? '');
    $prenom     = trim($_POST['prenom']     ?? '');
    $email      = trim($_POST['email']      ?? '');
    $password   = $_POST['password']         ?? '';
    $password2  = $_POST['password2']        ?? '';
    $role       = $_POST['role']             ?? 'patient';
    $specialite = trim($_POST['specialite'] ?? '');
    $telephone  = trim($_POST['telephone']  ?? '');
    $adresse    = trim($_POST['adresse']    ?? '');

    // Validation
    if (empty($nom))     $errors[] = 'Le nom est requis.';
    if (empty($prenom))  $errors[] = 'Le prénom est requis.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';
    if (strlen($password) < 6) $errors[] = 'Mot de passe : 6 caractères minimum.';
    if ($password !== $password2) $errors[] = 'Les mots de passe ne correspondent pas.';
    if (!in_array($role, ['patient', 'medecin'])) $errors[] = 'Rôle invalide.';
    if ($role === 'medecin' && empty($specialite)) $errors[] = 'La spécialité est requise.';

    if (empty($errors)) {
        try {
            $db = getDB();

            // Vérifier unicité email
            $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $errors[] = 'Cet email est déjà utilisé.';
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $db->prepare(
                    'INSERT INTO users (nom, prenom, email, mot_de_passe, role) VALUES (?,?,?,?,?)'
                );
                $stmt->execute([$nom, $prenom, $email, $hash, $role]);
                $userId = $db->lastInsertId();

                if ($role === 'medecin') {
                    $stmt = $db->prepare(
                        'INSERT INTO medecins (user_id, specialite, telephone, adresse) VALUES (?,?,?,?)'
                    );
                    $stmt->execute([$userId, $specialite, $telephone, $adresse]);
                }

                $success = 'Compte créé avec succès ! <a href="' . url('login.php') . '">Se connecter</a>';
            }
        } catch (PDOException $e) {
            $errors[] = 'Erreur base de données.';
        }
    }
}

$pageTitle = 'Inscription';
require_once __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-box">
        <h2>📋 Créer un compte</h2>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        <?php foreach ($errors as $e): ?>
            <div class="alert alert-error"><?= e($e) ?></div>
        <?php endforeach; ?>

        <form method="post" action="">
            <div class="grid-2">
                <div class="form-group">
                    <label>Nom</label>
                    <input type="text" name="nom" class="form-control" value="<?= e($_POST['nom'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Prénom</label>
                    <input type="text" name="prenom" class="form-control" value="<?= e($_POST['prenom'] ?? '') ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label>Rôle</label>
                <select name="role" id="role-select" class="form-control">
                    <option value="patient"  <?= (($_POST['role'] ?? '') === 'patient')  ? 'selected' : '' ?>>Patient</option>
                    <option value="medecin"  <?= (($_POST['role'] ?? '') === 'medecin')  ? 'selected' : '' ?>>Médecin</option>
                </select>
            </div>

            <!-- Champs médecin (affichés dynamiquement) -->
            <div id="medecin-fields" style="display:none;">
                <div class="form-group">
                    <label>Spécialité</label>
                    <input type="text" name="specialite" class="form-control" value="<?= e($_POST['specialite'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="text" name="telephone" class="form-control" value="<?= e($_POST['telephone'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Adresse du cabinet</label>
                    <input type="text" name="adresse" class="form-control" value="<?= e($_POST['adresse'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="password2" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;">Créer mon compte</button>
        </form>

        <p style="text-align:center;margin-top:1rem;font-size:.9rem;">
            Déjà inscrit ? <a href="<?= url('login.php') ?>">Se connecter</a>
        </p>
    </div>
</div>

<script>
const roleSelect = document.getElementById('role-select');
const medecinFields = document.getElementById('medecin-fields');
function toggleMedecin() {
    medecinFields.style.display = roleSelect.value === 'medecin' ? 'block' : 'none';
}
roleSelect.addEventListener('change', toggleMedecin);
toggleMedecin(); // init
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
