<div class="page-heading" id="top">
    <div class="container"><div class="inner-content">
        <h2>Backoffice</h2><span>Connexion</span>
    </div></div>
</div>
<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <?php if ($erreur): ?><div class="alert alert-danger"><?= e($erreur) ?></div><?php endif; ?>
                <form method="post" action="/admin/login">
                    <?= csrf_champ() ?>
                    <div class="form-group">
                        <label for="login">Identifiant</label>
                        <input class="form-control" id="login" name="login" required autofocus>
                    </div>
                    <div class="form-group">
                        <label for="mdp">Mot de passe</label>
                        <input class="form-control" type="password" id="mdp" name="mot_de_passe" required>
                    </div>
                    <button class="btn btn-dark" type="submit">Se connecter</button>
                </form>
            </div>
        </div>
    </div>
</section>
