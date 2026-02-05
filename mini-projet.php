<?php
 //il permet lrsqu'on fait un retour en arriere l'element supprime ne revidra pas
$fichier = "mini.json";
//condition si le fichier  json existe sii nn il le cree tableau vide
if (file_exists($fichier))// elle sert a charger les taches  depuis un fichier json sans provoquer d'erreur 
{
    $mini = json_decode(file_get_contents($fichier), true);// le true permet de transformer de fichier json(information saisie) en fichier php(tableau associative) 
} else {// si le fichier n'existe pas il le cree.
    $mini = [];
}// si tu clique sui ajouter il recupere les données du formulaire
if (isset($_POST['enregistrer'])) {
    $nouvelle_mini = [
        'identifiant' => $_POST['identifiant'],
        'titre' => $_POST['titre'],
        'description' => $_POST['description'],
        'priorite' => $_POST['priorite'],
        'statut' => $_POST['statut'],
        'date-creation' => $_POST['date-creation'],
        'date-limite' => $_POST['date-limite']
    ];
     //si indice existe il remplace cette personne par l'indice
    if (isset($_GET['edit'])) {
        $indice = $_GET['edit'];
        //modification de la personne a la fin du tableau
        $mini[$indice] = $nouvelle_mini;
    } else {
        // Ajouter la personne au tableau
        $mini[] = $nouvelle_mini;
    }//mettre le contenu dans un fichier json"put contents=mettre le contenu"
    file_put_contents($fichier, json_encode($mini, JSON_PRETTY_PRINT));
    header("location: mini-projet.php");
    exit;
}
//suppression
if (isset($_GET['indice'])) {
    $indice = $_GET['indice'];
    array_splice($mini, $indice, 1);
    file_put_contents($fichier, json_encode($mini, JSON_PRETTY_PRINT));
    header("location: mini-projet.php");
    exit;
}
//modification
$tache_a_modifier = null;
if (isset($_GET['edit'])){
    $indice = $_GET['edit'];
    $tache_a_modifier = $mini[$indice];
}

// ================= STATISTIQUES =================
$taches = $mini;

$total = count($taches);

$terminees = count(array_filter($taches, function ($t) {
    return $t['statut'] === "Terminée";
}));

$retard = count(array_filter($taches, function ($t) {
    return $t['statut'] !== "Terminée";
       
}));

$pourcentage = ($total > 0)
    ? round(($terminees / $total) * 100, 2)
    : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mini Projet de Cheikhouna_Mbacke</title>
    <link rel="stylesheet" href="bootstrap.css">
</head>

<body class="bg-light">
<div class="container my-4">

<h2 class="text-center mb-4">Mini Projet</h2>

<!-- ================= FORMULAIRE ================= -->
<div class="card mb-5">
<!-- G un probleme pour la recherche par mots cles titre ou description mais a part ca tout fonctionne a merveille-->
        <div class="card-header bg-primary text-white">
<form method="GET" action="">
    <div class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Mot-clé</label>
            <input type="text" name="motcle" class="form-control">
        </div>

        <div class="col-md-3">
            <label class="form-label">Statut</label>
            <select name="statut" class="form-select">
                <option value="A faire">A faire</option>
                <option value="En cour">En cour</option>
                <option value="Terminée">Terminée</option>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Priorité</label>
            <select name="priorite" class="form-select">
                <option value="haute">Haute</option>
                <option value="moyenne">Moyenne</option>
                <option value="basse">Basse</option>
            </select>
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-warning">Filtrer</button>
            <button type="reset" class="btn btn-warning">Réinitialiser</button>
        </div>

    </div>
</form>
     Renseigner le formulaire
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Identifiant</label>
                    <input type="char" class="form-control" name="id" value="<?= $tache_a_modifier != null ? $tache_a_modifier  ['identifiant'] : ''?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" class="form-control" name="titre"  value="<?= $tache_a_modifier != null ? $tache_a_modifier  ['titre'] : ''?>">
                </div>
    
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" rows="3" name="description" value="<?= $tache_a_modifier != null ? $tache_a_modifier  ['description'] : ''?>"></textarea>
                </div>
                 <div class="mb-3">
                    <label class="form-label">Priorité</label>
                    <select class="form-select " name="priorite">
                        <option>Basse</option>
                        <option>Moyenne</option>
                        <option>Haute</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Statut</label>
                    <select class="form-select " name="statut">
                        <option>A faire</option>
                        <option>En cour</option>
                        <option>Terminée</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for=>Date de creation</label>
                    <input type="text" class="form-control" name="date-de-creation"value="<?php  echo date ('d/m/y');?>" readonly>
                </div>
                <div class="mb-3">
                    <label for=>Date Limite</label>
                    <input type="date" class="form-control" name="date-limite"  value="<?= $tache_a_modifier != null ? $tache_a_modifier  ['date-limite'] : ''?>" >
                </div>


                <button class="btn btn-success" name="enregistrer">Enregistrer</button>
            </form>
        </div>
    </div>
</div>
</div>

<!-- ================= AFFICHAGE ================= -->
 <!-- c la boucle qui cree automatiquement les cards apres remplissages -->
<div class="row">
<?php foreach ($mini as $key => $t): ?>

<?php
$en_retard = (
    $t['statut'] !== "Terminée"
    && strtotime($t['date-limite']) < time()
);

if ($t['statut'] === "A faire") $badge = "danger";
elseif ($t['statut'] === "En cour") $badge = "warning";
else $badge = "success";
?>

<div class="col-md-4 mb-3">
<div class="card <?= $en_retard ? 'border-danger' : '' ?>">
<div class="card-body">
    <h5><?= $t['titre'] ?></h5>
    <p><?= $t['description'] ?></p>
    <p>Priorité : <?= $t['priorite'] ?></p>
    <p>Date limite : <?= $t['date-limite'] ?></p>

    <span class="badge bg-<?= $badge ?>"><?= $t['statut'] ?></span>
    <?= $en_retard ? "<span class='badge bg-danger'>En retard</span>" : "" ?>

    <hr>
    <a href="?edit=<?= $key ?>" class="btn btn-primary btn-sm">Modifier</a>
    <a href="?indice=<?= $key ?>" onclick="return confirm('Supprimer ?')" class="btn btn-danger btn-sm">Supprimer</a>
</div>
</div>
</div>

<?php endforeach; ?>
</div>

<!-- ================= STATISTIQUES ================= -->
<h3 class="mt-4">Statistiques</h3>
<ul>
    <li>Total des tâches : <?= $total ?></li>
    <li>Tâches terminées : <?= $terminees ?></li>
    <li>Pourcentage terminé : <?= $pourcentage ?> %</li>
    <li>Tâches en retard : <?= $retard ?></li>
</ul>

</div>
</body>
</html>