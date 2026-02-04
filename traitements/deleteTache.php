<?php
require_once "requete.php";
if (isset($_GET) && !empty($_GET)) {
    $id =  $_GET['id'];
    $ok = deleteTache($id);
    header("Location: http://localhost/projetTaches2?page=accueil");
    exit();
}
