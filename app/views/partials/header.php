<?php
$actif = fn(string $m) => ($menu ?? '') === $m ? ' class="active"' : '';
?>
<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <a href="/" class="logo">
                        <img src="/assets/images/logo.png" alt="Logo">
                    </a>
                    <ul class="nav">
                        <li><a href="/"<?= $actif('accueil') ?>>Accueil</a></li>
                        <li><a href="/produits?categorie=homme"<?= $actif('homme') ?>>Hommes</a></li>
                        <li><a href="/produits?categorie=femme"<?= $actif('femme') ?>>Femmes</a></li>
                        <li><a href="/produits?categorie=enfant"<?= $actif('enfant') ?>>Enfants</a></li>
                        <li><a href="/produits"<?= $actif('produits') ?>>Produits</a></li>
                        <?php if (!empty($_SESSION['admin'])): ?>
                            <li><a href="/admin"<?= $actif('admin') ?>>Backoffice</a></li>
                        <?php else: ?>
                            <li><a href="/admin/login"<?= $actif('admin') ?>>Admin</a></li>
                        <?php endif; ?>
                    </ul>
                    <a class="menu-trigger">
                        <span>Menu</span>
                    </a>
                </nav>
            </div>
        </div>
    </div>
</header>
