<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= e($produit['nom']) ?></h2>
                    <span><?= e($produit['categorie']) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="product">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="left-images">
                    <img src="/<?= e($produit['image']) ?>" alt="<?= e($produit['nom']) ?>">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="right-content">
                    <h4><?= e($produit['nom']) ?></h4>
                    <span class="price"><?= prix((float) $produit['prix']) ?></span>
                    <p><?= nl2br(e($produit['description'])) ?></p>
                    <div class="main-border-button" style="margin-top:20px">
                        <a href="/produits?categorie=<?= e($produit['categorie_slug']) ?>">Retour à <?= e($produit['categorie']) ?></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($similaires): ?>
<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading">
                    <h2>Dans la même catégorie</h2>
                </div>
            </div>
            <?php foreach ($similaires as $p): ?>
                <div class="col-lg-4">
                    <?php include __DIR__ . '/partials/carte_produit.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
