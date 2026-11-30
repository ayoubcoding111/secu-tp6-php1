<?php
// Tableau associatif de tableaux : nom => cpu, ram, status (slides 63, 64)
$serveurs = [
    "api-01"   => ["cpu" => 45, "ram" => 60, "status" => "1"],
    "api-02"   => ["cpu" => 92, "ram" => 78, "status" => "1"],
    "db-prod"  => ["cpu" => 70, "ram" => 95, "status" => "1"],
    "web-01"   => ["cpu" => 30, "ram" => 40, "status" => "1"],
    "web-02"   => ["cpu" => 55, "ram" => 65, "status" => "0"],
    "cache-01" => ["cpu" => 88, "ram" => 92, "status" => "1"]
];

// Fonction : score = 100 - (cpu + ram) / 2 (slides 66, 71)
function calculerScore($cpu, $ram)
{
    return 100 - ($cpu + $ram) / 2;
}

// Variables du résumé (slide 60)
$totalOnline = 0;
$sommeScores = 0;
$meilleurScore = -1;
$meilleurServeur = "";
$lignes = "";

// Boucle foreach sur les serveurs (slide 69)
foreach ($serveurs as $nom => $infos) {
    $cpu = $infos["cpu"];
    $ram = $infos["ram"];
    $score = calculerScore($cpu, $ram);

    // Condition if/else : online ou offline (slide 67)
    if ($infos["status"] == "1") {
        $statusTexte = "online";
        $totalOnline++;
    } else {
        $statusTexte = "offline";
    }

    // Opérateur logique OU : critique si cpu > 85 ou ram > 90 (slide 66)
    $critique = ($cpu > 85 || $ram > 90);

    // Condition if/elseif/else : couleur et état de la ligne (slide 67)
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

    // Somme des scores et meilleur serveur (slides 66, 67)
    $sommeScores += $score;
    if ($score > $meilleurScore) {
        $meilleurScore = $score;
        $meilleurServeur = $nom;
    }

    // Construction de la ligne par concaténation (slide 61)
    $lignes .= '<tr class="row" style="background-color: ' . $couleur . ';">';
    $lignes .= '<td class="serveur">' . $nom . '</td>';
    $lignes .= '<td class="cpu">' . $cpu . '</td>';
    $lignes .= '<td class="ram">' . $ram . '</td>';
    $lignes .= '<td class="status">' . $statusTexte . '</td>';
    $lignes .= '<td class="score">' . $score . '</td>';
    $lignes .= '<td class="etat">' . $etat . '</td>';
    $lignes .= '</tr>';
}

// Score moyen avec la fonction count() (slide 65)
$moyScores = $sommeScores / count($serveurs);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>
<body>
    <!-- PHP mélangé avec du HTML (slide 58) -->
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

    <!-- Résumé affiché avec echo (slide 61) -->
    <h3>Résumé</h3>
    <p>Serveurs online: <span id="total_online_servers"><?php echo $totalOnline; ?></span></p>
    <p>Score moyen: <span id="moy_scores"><?php echo $moyScores; ?></span></p>
    <p>Meilleur serveur: <span id="best_serv"><?php echo $meilleurServeur . " (" . $meilleurScore . ")"; ?></span></p>
</body>
</html>
