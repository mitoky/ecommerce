<footer>
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="first-item">
                    <div class="logo">
                        <img src="/assets/images/white-logo.png" alt="Logo">
                    </div>
                    <ul>
                        <li><a href="/produits">Découvrir nos produits</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3">
                <h4>Boutique</h4>
                <ul>
                    <?php foreach ($categories as $c): ?>
                        <li><a href="/produits?categorie=<?= e($c['slug']) ?>"><?= e($c['nom']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-lg-12">
                <div class="under-footer">
                    <p>Copyright © <?= date('Y') ?> Boutique. Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </div>
</footer>
