<?php
// Données : tableau associatif des serveurs (nom => cpu %, ram %, status "1" online / "0" offline)
$serveurs = [
    "api-01"   => ["cpu" => 45, "ram" => 60, "status" => "1"],
    "api-02"   => ["cpu" => 92, "ram" => 78, "status" => "1"],
    "db-prod"  => ["cpu" => 70, "ram" => 95, "status" => "1"],
    "web-01"   => ["cpu" => 30, "ram" => 40, "status" => "1"],
    "web-02"   => ["cpu" => 55, "ram" => 65, "status" => "0"],
    "cache-01" => ["cpu" => 88, "ram" => 92, "status" => "1"]
];

// calculerScore : score = 100 - (cpu + ram) / 2
function calculerScore($cpu, $ram)
{
    return 100 - ($cpu + $ram) / 2;
}

// Variables du résumé et contenu HTML des lignes du tableau
$totalOnline = 0;
$sommeScores = 0;
$meilleurScore = -1;
$meilleurServeur = "";
$lignes = "";

// Parcours des serveurs : calcul du score, de l'état et de la couleur, puis construction de la ligne
foreach ($serveurs as $nom => $infos) {
    $cpu = $infos["cpu"];
    $ram = $infos["ram"];
    $score = calculerScore($cpu, $ram);

    // Statut online / offline et comptage des serveurs en ligne
    if ($infos["status"] == "1") {
        $statusTexte = "online";
        $totalOnline++;
    } else {
        $statusTexte = "offline";
    }

    // Couleur et état : offline (gris) > critique (rouge) > score >= 50 (vert) > sinon (orange)
    $critique = ($cpu > 85 || $ram > 90);
    if ($statusTexte == "offline") {
        $couleur = "rgb(200,200,200)";
        $etat = "ATTENTION";
    } elseif ($critique) {
        $couleur = "rgb(255,180,180)";
        $etat = "CRITIQUE";
    } elseif ($score >= 50) {
        $couleur = "rgb(180,255,180)";
        $etat = "OK";
    } else {
        $couleur = "rgb(255,220,150)";
        $etat = "ATTENTION";
    }

    // Somme des scores et recherche du meilleur serveur
    $sommeScores += $score;
    if ($score > $meilleurScore) {
        $meilleurScore = $score;
        $meilleurServeur = $nom;
    }

    // Construction de la ligne HTML du serveur
    $lignes .= '<tr class="row" style="background-color: ' . $couleur . ';">';
    $lignes .= '<td class="serveur">' . $nom . '</td>';
    $lignes .= '<td class="cpu">' . $cpu . '</td>';
    $lignes .= '<td class="ram">' . $ram . '</td>';
    $lignes .= '<td class="status">' . $statusTexte . '</td>';
    $lignes .= '<td class="score">' . $score . '</td>';
    $lignes .= '<td class="etat">' . $etat . '</td>';
    $lignes .= '</tr>';
}

// Score moyen de tous les serveurs
$moyScores = $sommeScores / count($serveurs);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>
<body>
    <!-- Tableau HTML des serveurs -->
    <table id="table1" border="1">
        <tr>
            <th>Serveur</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <th>Status</th>
            <th>Score</th>
            <th>État</th>
        </tr>
        <?php echo $lignes; ?>
    </table>

    <!-- Résumé : serveurs en ligne, score moyen et meilleur serveur -->
    <h3>Résumé</h3>
    <p>Serveurs online: <span id="total_online_servers"><?php echo $totalOnline; ?></span></p>
    <p>Score moyen: <span id="moy_scores"><?php echo $moyScores; ?></span></p>
    <p>Meilleur serveur: <span id="best_serv"><?php echo $meilleurServeur . " (" . $meilleurScore . ")"; ?></span></p>
</body>
</html>
