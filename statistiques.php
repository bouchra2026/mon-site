<?php
$conn = new mysqli("localhost", "root", "", "don_de_sang");
if ($conn->connect_error) {
    die("Erreur de connexion: " . $conn->connect_error);
}

/* عدد المتبرعين */
$resDonneurs = $conn->query("SELECT COUNT(*) AS total FROM donneurs");
$donneurs = $resDonneurs->fetch_assoc()['total'];

/* عدد الطلبات */
$resDemandes = $conn->query("SELECT COUNT(*) AS total FROM demandes");
$demandes = $resDemandes->fetch_assoc()['total'];

/* فصائل الدم وعدد الطلبات لكل فصيلة */
$resBlood = $conn->query("
    SELECT d.blood, COUNT(DISTINCT d.id) AS total_donneurs,
           COUNT(DISTINCT req.id) AS total_demandes
    FROM donneurs d
    LEFT JOIN demandes req ON d.blood = req.blood
    GROUP BY d.blood
");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques - Don de Sang</title>
    <link rel="stylesheet" href="css/style.css">
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
</head>
<body>

<nav class="navbar">
    <a href="index.html"><i class="fas fa-home"></i> Accueil</a>
    <a href="inscription.html"><i class="fas fa-user-plus"></i> S'inscrire</a>
    <a href="formulaire.html"><i class="fas fa-file-alt"></i> Formulaire</a>
    <a href="hopitaux.html"><i class="fas fa-hospital"></i> Hôpitaux</a>
    <a href="demandes.php"><i class="fas fa-list"></i> Demandes</a>
    <a href="statistiques.php"><i class="fas fa-chart-bar"></i> Statistiques</a>
    <a href="apropos.html"><i class="fas fa-info-circle"></i> À propos</a>
</nav>

<section class="statistics">
    <h1>Statistiques générales</h1>

    <div class="stats-box">
        <p><strong>Nombre total de donneurs :</strong> <?php echo $donneurs; ?></p>
        <p><strong>Nombre total de demandes :</strong> <?php echo $demandes; ?></p>
    </div>

    <h2>Répartition des groupes sanguins</h2>

    <table class="requests-list">
        <tr>
            <th>Groupe sanguin</th>
            <th>Nombre de donneurs</th>
            <th>Nombre de demandes</th>
            <th>Pourcentage de donneurs</th>
        </tr>

        <?php while ($row = $resBlood->fetch_assoc()) { 
            $pourcentage = ($donneurs > 0)
                ? round(($row['total_donneurs'] / $donneurs) * 100, 1)
                : 0;
        ?>
        <tr>
            <td><?php echo $row['blood']; ?></td>
            <td><?php echo $row['total_donneurs']; ?></td>
            <td><?php echo $row['total_demandes']; ?></td>
            <td><?php echo $pourcentage; ?> %</td>
        </tr>
        <?php } ?>
    </table>
</section>

<footer class="footer">
    <p>&copy; 2026 Don de Sang. Tous droits réservés.</p>
    <p>Contact: contact@dondesang.com | Téléphone: 0555 123 456</p>
</footer>

<script src="js/main.js"></script>
</body>
</html>