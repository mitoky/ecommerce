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
                        <?php foreach ($categories as $c): ?>
                            <li><a href="/produits?categorie=<?= e($c['slug']) ?>"<?= $actif($c['slug']) ?>><?= e($c['nom']) ?></a></li>
                        <?php endforeach; ?>
                        <li><a href="/produits"<?= $actif('produits') ?>>Produits</a></li>
                    </ul>
                    <a class="menu-trigger">
                        <span>Menu</span>
                    </a>
                </nav>
            </div>
        </div>
    </div>
</header>
