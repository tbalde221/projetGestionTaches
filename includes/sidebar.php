<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <div class="sb-sidenav-menu-heading">Admin</div>
                    <a class="nav-link" href="?page=dashboard">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Tableau de bord
                    </a>
                    <?php if ($_SESSION['user']['role_user'] == 'Administrateur'): ?>
                        <div class="sb-sidenav-menu-heading">Utilisateurs</div>
                        <a class="nav-link" href="http://localhost/projetTaches2/?page=listUsers">
                            <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                            Gestion des Utilisateurs
                        </a>
                        <div class="sb-sidenav-menu-heading">Tâches</div>
                        <a class="nav-link" href="http://localhost/projetTaches2/?page=pageAdmin">
                            <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                            Gestion des Tâches
                        </a>
                    <?php else: ?>
                        <div class="sb-sidenav-menu-heading">Taches</div>
                        <a class="nav-link" href="http://localhost/projetTaches2/?page=pageUser">
                            <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                            Gestion des Taches
                        </a>
                    <?php endif ?>
                    <div class="sb-sidenav-menu-heading">Ajouter une Tache</div>
                    <a class="nav-link" href="http://localhost/projetTaches2/?page=addTache">
                        <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                        Ajout Tâche
                    </a>
                </div>
            </div>
            <div class="sb-sidenav-footer">
                <div class="small">Logged in as:</div>
                Start Bootstrap
            </div>
        </nav>
    </div>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4 mt-4">