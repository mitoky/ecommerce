<?php
// app/models/admin.php : authentification du backoffice

function admin_verifier(string $login, string $mot_de_passe): ?array
{
    $st = Flight::db()->prepare('SELECT * FROM admins WHERE login = ?');
    $st->execute([$login]);
    $admin = $st->fetch();
    if ($admin && password_verify($mot_de_passe, $admin['mot_de_passe'])) {
        return $admin;
    }
    return null;
}
