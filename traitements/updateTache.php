<?php
require_once "requete.php";
if (isset($_POST) && !empty($_POST)) {
    extract($_POST);
    updateTache($id, $titre, $description, $statut);
    header("Location: http://localhost/projetTaches2/?page=accueil");
    exit();
}
