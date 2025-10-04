<?php
session_start();
include "inclu/functions.php";

$est_connecte = isset($_SESSION['Id_Part']);
$nom_participant = $est_connecte ? $_SESSION['Nom_Part'] : '';
$email_participant = $est_connecte ? $_SESSION['email_Part'] : '';

if (!isset($_GET['id'])) {
    die("Formation non spécifiée.");
}

$id_formation = (int)$_GET['id'];
$formation = getFormation($id_formation);
if (!$formation) {
    die("Formation introuvable.");
}

$success = false;
$error = '';
$mode = $adresse = $niveau = $tel = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $mode = $_POST['mode'] ?? '';
    $adresse = $_POST['adresse'] ?? '';
    $niveau = $_POST['niveau'] ?? '';
    $tel = $_POST['tel'] ?? '';

    if ($nom && $email && $mode && $adresse && $niveau && $tel) {
        try {
            $pdo = connect();
            $sql = "INSERT INTO participant_formation 
                    (Titre_F, mode, adresse, Nom_Part, email_Part, tel_Part, date_inscription, Niveau_d’étude)
                    VALUES (:titre, :mode, :adresse, :nom, :email, :tel, NOW(), :niveau)";
            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':titre'   => $formation['Titre_F'],
                ':mode'    => $mode,
                ':adresse' => $adresse,
                ':nom'     => $est_connecte ? $nom_participant : $nom,
                ':email'   => $est_connecte ? $email_participant : $email,
                ':tel'     => $tel,
                ':niveau'  => $niveau,
            ]);

            $success = true;
        } catch (PDOException $e) {
            $error = "Erreur d'enregistrement : " . $e->getMessage();
        }
    } else {
        $error = "Tous les champs requis doivent être remplis.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription à la formation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 30px;
        }
        .card {
            max-width: 1000px;
            margin: 0 auto;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        .card-header {
            background-color: #007bff;
            color: white;
        }
        .card-header .title-area {
            background: rgba(0, 0, 0, 0.3);
            padding: 20px;
            border-radius: 10px;
        }
        .form-label {
            font-weight: 500;
        }
        .info-box {
            background-color: #eaf4ff;
            border-left: 5px solid #007bff;
            padding: 15px 20px;
            border-radius: 12px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<?php if ($success): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Inscription réussie',
            text: 'Vous avez été inscrit avec succès à la formation.',
            confirmButtonText: 'Retour aux formations'
        }).then(() => {
            window.location.href = 'Catégorieformations.php';
        });
    </script>
<?php elseif ($error): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Erreur',
            text: <?= json_encode($error) ?>,
        });
    </script>
<?php endif; ?>

<div class="container">
    <div class="card">
        <div class="card-header text-center">
            <div class="title-area">
                <img src="images-produits/inscrire.png" alt="Inscription" class="img-fluid mb-3" style="max-height: 80px;">
                <h4><i class="fas fa-user-plus me-2"></i>Inscription à la formation</h4>
                <p class="fs-5 fst-italic mb-0"><?= htmlspecialchars($formation['Titre_F']) ?></p>
                <small class="text-white-50">Votre avenir commence ici</small>
            </div>
        </div>

        <div class="card-body p-4">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Nom complet <span class="text-danger">*</span></label>
                    <input type="text" name="nom" class="form-control" 
                        value="<?= htmlspecialchars($est_connecte ? $nom_participant : ($_POST['nom'] ?? '')) ?>" 
                        <?= $est_connecte ? 'readonly' : '' ?> required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Adresse email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" 
                        value="<?= htmlspecialchars($est_connecte ? $email_participant : ($_POST['email'] ?? '')) ?>" 
                        <?= $est_connecte ? 'readonly' : '' ?> required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mode de formation <span class="text-danger">*</span></label>
                    <select name="mode" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <option value="Présentiel" <?= $mode === 'Présentiel' ? 'selected' : '' ?>>Présentiel</option>
                        <option value="En ligne" <?= $mode === 'En ligne' ? 'selected' : '' ?>>En ligne</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Adresse <span class="text-danger">*</span></label>
                    <input type="text" name="adresse" class="form-control" value="<?= htmlspecialchars($adresse) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Niveau d’étude <span class="text-danger">*</span></label>
                    <select name="niveau" class="form-select" required>
                        <option value="">-- Sélectionner --</option>
                        <?php foreach (['Bac', 'Bac+2', 'Licence', 'Master', 'Autre'] as $opt): ?>
                            <option value="<?= $opt ?>" <?= $niveau === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Téléphone <span class="text-danger">*</span></label>
                    <input type="text" name="tel" class="form-control" value="<?= htmlspecialchars($tel) ?>" required>
                </div>

               <div class="row mt-4">
                    <div class="col-6">
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-paper-plane me-2"></i> S'inscrire
                        </button>
                    </div>
                    <div class="col-6">
                        <a href="Catégorieformations.php" class="btn btn-outline-secondary btn-lg w-100">
                            <i class="fas fa-arrow-left me-2"></i> Retour
                        </a>
                    </div>
                </div>
            </form>

            <div class="info-box mt-5">
                <div class="d-flex align-items-start">
                    <i class="fas fa-info-circle text-primary fs-4 me-3 mt-1"></i>
                    <div>
                        <h5 class="mb-1">Informations importantes</h5>
                        <p class="mb-0 text-muted">
                            Votre inscription sera confirmée par email dans les 24 heures. <br>
                            Pour toute question, contactez-nous à <a href="mailto:contact@formations.com">contact@formations.com</a>.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
