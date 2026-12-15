<?php /* Carte produit réutilisable : variable $p */ ?>
<div class="item">
    <div class="thumb">
        <img src="/<?= e($p['image']) ?>" alt="<?= e($p['nom']) ?>">
    </div>
    <div class="down-content">
        <h4><?= e($p['nom']) ?></h4>
        <span><?= prix((float) $p['prix']) ?></span>
    </div>
</div>
