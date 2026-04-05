<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des véhicules</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h2 class="mb-4">Liste des véhicules</h2>

    <a href="ajouter.php" class="btn btn-primary mb-3">Ajouter un véhicule</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Matricule</th>
                <th>Modèle</th>
                <th>Puissance fiscale</th>
                <th>Kilométrage</th>
                <th>Date Achat</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT * FROM vehicule");
            while ($v = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                        <td>{$v['id']}</td>
                        <td>{$v['matricule']}</td>
                        <td>{$v['modele']}</td>
                        <td>{$v['puissance_fiscale']}</td>
                        <td>{$v['kilometrage']}</td>
                        <td>{$v['dateAchat']}</td>
                        <td>
                            <a href='modifier.php?id={$v['id']}' class='btn btn-warning btn-sm'>Modifier</a>
                            <a href='supprimer.php?id={$v['id']}' class='btn btn-danger btn-sm'
                               onclick='return confirm(\"Voulez-vous vraiment supprimer ce véhicule ?\")'>
                               Supprimer
                            </a>
                        </td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>