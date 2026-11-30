<?php
// Données : tableau associatif (nom de l'étudiant => moyenne)
$etudiantsNote = [
    "JOHN"   => 9,
    "BOB"    => 15.5,
    "RAYANE" => 7,
    "ROSIE"  => 13
];

// estAdmissible : retourne vrai si la note est supérieure ou égale à 10
function estAdmissible($note)
{
    return $note >= 10;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Etudiants-Note</title>
</head>
<body>
    <!-- Tableau HTML des étudiants et de leurs notes -->
    <table id="table1" border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
        <?php
        // Parcours des étudiants : une ligne par étudiant, note en vert si admissible, sinon en rouge
        foreach ($etudiantsNote as $nom => $note) {
            if (estAdmissible($note)) {
                $couleur = "rgb(136,248,136)";
            } else {
                $couleur = "rgb(251,173,173)";
            }
            echo '<tr class="row">';
            echo '<td class="etud">' . $nom . '</td>';
            echo '<td class="note" style="background-color: ' . $couleur . ';">' . $note . '</td>';
            echo '</tr>';
        }
        ?>
    </table>
</body>
</html>
