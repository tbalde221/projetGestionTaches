<?php
session_start();
require_once "requete.php";
if (isset($_POST) && !empty($_POST)) {
    extract($_POST);
    $idUser = $_SESSION['user']['id_user'];
    addTache($statut, $description, $tache, $idUser);
    header("Location: http://localhost/projetTaches2?page=accueil");
}
