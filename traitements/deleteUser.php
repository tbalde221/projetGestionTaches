<?php
require_once "requete.php";
if (isset($_GET) && !empty($_GET)) {
    $id =  $_GET['id'];
    $taches = getTachesUser($id);
    if (empty($taches)) {
        deleteUser($id);
    }
    header("Location: http://localhost/projetTaches2/?page=listUsers");
}
