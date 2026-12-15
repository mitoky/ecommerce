<?php /* Carte produit réutilisable : variable $p */ ?>
<div class="item">
    <div class="thumb">
        <div class="hover-content">
            <ul>
                <li><a href="/produit/<?= (int) $p['id'] ?>"><i class="fa fa-eye"></i></a></li>
            </ul>
        </div>
        <img src="/<?= e($p['image']) ?>" alt="<?= e($p['nom']) ?>">
    </div>
    <div class="down-content">
        <h4><a href="/produit/<?= (int) $p['id'] ?>"><?= e($p['nom']) ?></a></h4>
        <span><?= prix((float) $p['prix']) ?></span>
    </div>
</div>
