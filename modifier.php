<?php
require 'config.php';

if (!isset($_GET['id'])) {
    die("ID introuvable");
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM vehicule WHERE id = ?");
$stmt->execute([$id]);
$v = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$v) {
    die("Véhicule non trouvé");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matricule = $_POST['matricule'];
    $modele = $_POST['modele'];
    $pf = $_POST['pf'];
    $km = $_POST['km'];
    $dateAchat = $_POST['dateAchat'];

    $sql = "UPDATE vehicule
            SET matricule = ?, modele = ?, puissance_fiscale = ?, kilometrage = ?, dateAchat = ?
            WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$matricule, $modele, $pf, $km, $dateAchat, $id]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier véhicule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h2 class="mb-4">Modifier véhicule</h2>

    <form method="POST">
        <input type="text" name="matricule" value="<?= htmlspecialchars($v['matricule']) ?>" class="form-control mb-3" required>
        <input type="text" name="modele" value="<?= htmlspecialchars($v['modele']) ?>" class="form-control mb-3" required>
        <input type="number" name="pf" value="<?= htmlspecialchars($v['puissance_fiscale']) ?>" class="form-control mb-3">
        <input type="number" name="km" value="<?= htmlspecialchars($v['kilometrage']) ?>" class="form-control mb-3">
        <input type="date" name="dateAchat" value="<?= htmlspecialchars($v['dateAchat']) ?>" class="form-control mb-3">

        <button type="submit" class="btn btn-primary">Modifier</button>
        <a href="index.php" class="btn btn-secondary">Retour</a>
    </form>

</body>
</html>