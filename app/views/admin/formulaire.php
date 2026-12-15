<div class="page-heading" id="top">
    <div class="container"><div class="inner-content">
        <h2>Backoffice</h2><span><?= e($titre) ?></span>
    </div></div>
</div>
<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <?php foreach ($erreurs as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
                <form method="post" action="<?= e($action) ?>" enctype="multipart/form-data">
                    <?= csrf_champ() ?>
                    <div class="form-group">
                        <label for="nom">Nom</label>
                        <input class="form-control" id="nom" name="nom" required value="<?= e($produit['nom'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4"><?= e($produit['description'] ?? '') ?></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="prix">Prix (<?= DEVISE ?>)</label>
                            <input class="form-control" id="prix" name="prix" required inputmode="decimal" value="<?= e($produit['prix'] ?? '') ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="cat">Catégorie</label>
                            <select class="form-control" id="cat" name="categorie_id">
                                <?php foreach ($categories as $c): ?>
                                    <option value="<?= (int) $c['id'] ?>"<?= (int) ($produit['categorie_id'] ?? 0) === (int) $c['id'] ? ' selected' : '' ?>><?= e($c['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="image">Photo (jpg, png, webp, gif - 2 Mo max)</label>
                        <?php if (!empty($produit['image'])): ?>
                            <div class="mb-2"><img src="/<?= e($produit['image']) ?>" alt="" style="height:90px"></div>
                        <?php endif; ?>
                        <input class="form-control-file" type="file" id="image" name="image" accept="image/*">
                    </div>
                    <button class="btn btn-dark" type="submit">Enregistrer</button>
                    <a class="btn btn-outline-secondary" href="/admin">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</section>
