<!-- Bannière -->
<div class="main-banner" id="top">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6">
                <div class="left-content">
                    <div class="thumb">
                        <div class="inner-content">
                            <h4>Bienvenue dans notre boutique</h4>
                            <span>Des vêtements pour toute la famille</span>
                            <div class="main-border-button">
                                <a href="/produits">Voir les produits</a>
                            </div>
                        </div>
                        <img src="/assets/images/left-banner-image.jpg" alt="">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="right-content">
                    <div class="row">
                        <?php
                        $cartes = [
                            ['femme',  'Femmes',  'baner-right-image-01.jpg'],
                            ['enfant', 'Enfants', 'baner-right-image-02.jpg'],
                            ['homme',  'Hommes',  'baner-right-image-03.jpg'],
                            ['produits', 'Tout voir', 'baner-right-image-04.jpg'],
                        ];
                        foreach ($cartes as [$slug, $label, $img]):
                            $lien = $slug === 'produits' ? '/produits' : '/produits?categorie=' . $slug;
                        ?>
                        <div class="col-lg-6">
                            <div class="right-first-image">
                                <div class="thumb">
                                    <div class="inner-content">
                                        <h4><?= e($label) ?></h4>
                                    </div>
                                    <div class="hover-content">
                                        <div class="inner">
                                            <h4><?= e($label) ?></h4>
                                            <div class="main-border-button">
                                                <a href="<?= e($lien) ?>">Découvrir</a>
                                            </div>
                                        </div>
                                    </div>
                                    <img src="/assets/images/<?= e($img) ?>" alt="">
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Un carrousel par catégorie -->
<?php
$ids = ['homme' => ['men', 'owl-men-item'], 'femme' => ['women', 'owl-women-item'], 'enfant' => ['kids', 'owl-kid-item']];
foreach ($sections as $s):
    if (!isset($ids[$s['slug']]) || !$s['produits']) continue;
    [$id, $classe_owl] = $ids[$s['slug']];
?>
<section class="section" id="<?= $id ?>">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="section-heading">
                    <h2><?= e($s['nom']) ?></h2>
                    <span>Nos dernières nouveautés.</span>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="<?= $classe_owl ?> owl-carousel">
                    <?php foreach ($s['produits'] as $p): ?>
                        <?php include __DIR__ . '/partials/carte_produit.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endforeach; ?>
