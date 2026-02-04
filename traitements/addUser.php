<?php
require_once "requete.php";
if (isset($_POST) && !empty($_POST)) {
    extract($_POST);
    addUser($nom, $prenom, $role, $email, $password);
    header("Location: http://localhost/projetTaches2/?page=listUsers");
}
