<?php
session_start();
$dossierPublic = "http://localhost/projetTaches2/public/";
require_once "traitements/requete.php";
include_once "includes/header.php";

// $view = isset($_GET['page']) ? $_GET['page'] : 'accueil';
// if (file_exists("pages/$view.php")) {
//     include_once "pages/$view.php";
// } else {
//     include_once "pages/error404.php";
// }

// include_once "includes/footer.php";

if (!empty($_SESSION['user'])) {
    include_once "includes/navbar.php";
    include_once "includes/sidebar.php";
    // include_once 'layout/navBar.php';
    $page = (isset($_GET['page'])) ? $_GET['page'] : "";
    $page .= ".php";
    if (file_exists('pages/' . $page)) {
        include_once 'pages/' . $page;
    } else {
        echo "<p>Page non trouvée</p>";
    }
    // echo "</main>";
    include_once "includes/footer.php";
    // echo "</body>";
    // echo "</html>";
} else {
    require_once "pageconnexion.php";
}
