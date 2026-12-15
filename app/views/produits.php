<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= $categorie ? e($categorie['nom']) : 'Nos produits' ?></h2>
                    <span>Découvrez toute notre sélection.</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="products">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center" style="margin-bottom:30px">
                <div class="main-border-button" style="display:inline-block;margin:0 5px"><a href="/produits">Tous</a></div>
                <?php foreach ($categories as $c): ?>
                    <div class="main-border-button" style="display:inline-block;margin:0 5px">
                        <a href="/produits?categorie=<?= e($c['slug']) ?>"><?= e($c['nom']) ?></a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="row">
            <?php if (!$produits): ?>
                <div class="col-12 text-center"><p>Aucun produit pour le moment.</p></div>
            <?php endif; ?>
            <?php foreach ($produits as $p): ?>
                <div class="col-lg-4">
                    <?php include __DIR__ . '/partials/carte_produit.php'; ?>
                </div>
            <?php endforeach; ?>
            <?php if ($pages > 1): ?>
            <div class="col-lg-12">
                <div class="pagination">
                    <ul>
                        <?php for ($i = 1; $i <= $pages; $i++):
                            $qs = http_build_query(array_filter(['categorie' => $categorie['slug'] ?? null, 'page' => $i > 1 ? $i : null]));
                        ?>
                            <li<?= $i === $page ? ' class="active"' : '' ?>>
                                <a href="/produits<?= $qs ? '?' . e($qs) : '' ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
