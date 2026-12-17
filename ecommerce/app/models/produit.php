<?php

function tous_les_produits()
{
    $requete = Flight::db()->prepare('SELECT * FROM produit ORDER BY id');
    $requete->execute();
    return $requete->fetchAll();
}

function produits_par_categorie($idCategorie) {
    $requete = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id');
    $requete->execute([$idCategorie]);
    return $requete->fetchAll();
}

function nom_categorie($idCategorie) {
    $requete = Flight::db()->prepare('SELECT nom FROM categorie WHERE id = ?');
    $requete->execute([$idCategorie]);
    return $requete->fetchColumn();
}

function derniers_produits($idCategorie, $limite) {
    $requete = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id DESC LIMIT ?');
    $requete->bindValue(1, (int) $idCategorie, PDO::PARAM_INT);
    $requete->bindValue(2, (int) $limite, PDO::PARAM_INT);
    $requete->execute();
    return $requete->fetchAll();
}