<?php
require_once "requete.php";
if (isset($_POST) && !empty($_POST)) {
    extract($_POST);
    updateUser($id, $nom, $prenom, $role, $email);
    header("Location: http://localhost/projetTaches2/?page=listUsers");
    exit();
}
