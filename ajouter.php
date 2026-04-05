<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matricule = $_POST['matricule'];
    $modele = $_POST['modele'];
    $pf = $_POST['pf'];
    $km = $_POST['km'];
    $dateAchat = $_POST['dateAchat'];

    $sql = "INSERT INTO vehicule (matricule, modele, puissance_fiscale, kilometrage, dateAchat)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$matricule, $modele, $pf, $km, $dateAchat]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter véhicule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h2 class="mb-4">Ajouter un véhicule</h2>

    <form method="POST">
        <input type="text" name="matricule" placeholder="Matricule" class="form-control mb-3" required>
        <input type="text" name="modele" placeholder="Modèle" class="form-control mb-3" required>
        <input type="number" name="pf" placeholder="Puissance fiscale" class="form-control mb-3">
        <input type="number" name="km" placeholder="Kilométrage" class="form-control mb-3">
        <input type="date" name="dateAchat" class="form-control mb-3">

        <button type="submit" class="btn btn-success">Ajouter</button>
        <a href="index.php" class="btn btn-secondary">Retour</a>
    </form>

</body>
</html>