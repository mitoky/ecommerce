<div class="page-heading" id="top">
    <div class="container"><div class="inner-content">
        <h2>Backoffice</h2><span>Gestion des produits</span>
    </div></div>
</div>
<section class="section">
    <div class="container">
        <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
        <div class="d-flex justify-content-between mb-3">
            <a class="btn btn-dark" href="/admin/produits/nouveau">+ Nouveau produit</a>
            <form method="post" action="/admin/logout">
                <?= csrf_champ() ?>
                <button class="btn btn-outline-secondary" type="submit">Déconnexion (<?= e($_SESSION['admin']) ?>)</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead><tr><th></th><th>Nom</th><th>Catégorie</th><th>Prix</th><th class="text-right">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($produits as $p): ?>
                    <tr>
                        <td style="width:70px"><img src="/<?= e($p['image']) ?>" alt="" style="width:60px;height:60px;object-fit:cover"></td>
                        <td><?= e($p['nom']) ?></td>
                        <td><?= e($p['categorie']) ?></td>
                        <td><?= prix((float) $p['prix']) ?></td>
                        <td class="text-right" style="white-space:nowrap">
                            <a class="btn btn-sm btn-outline-dark" href="/produit/<?= (int) $p['id'] ?>">Voir</a>
                            <a class="btn btn-sm btn-outline-primary" href="/admin/produits/<?= (int) $p['id'] ?>/modifier">Modifier</a>
                            <form method="post" action="/admin/produits/<?= (int) $p['id'] ?>/supprimer" style="display:inline"
                                  onsubmit="return confirm('Supprimer ce produit ?')">
                                <?= csrf_champ() ?>
                                <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$produits): ?><tr><td colspan="5" class="text-center">Aucun produit.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
