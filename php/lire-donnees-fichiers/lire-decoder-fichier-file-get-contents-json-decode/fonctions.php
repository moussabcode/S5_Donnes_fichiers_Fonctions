<?php
//fonctions.php

function get_derniers_articles(){
    $fichier = __DIR__ . '/data/articles.json';

    if(!file_exists($fichier)){
        return[];
    }

    /*read file json*/

    $contenu_json =file_get_contents($fichier);

    /*decode contexte*/

    $articles = json_decode($contenu_json, true);

    /*securité*/   
    
    return is_array($articles) ? $articles : [];
}

/**
 * Renvoie la liste des catégories disponibles pour le filtrage
 * @return array Collection des catégories
 */

function get_categorie(){
    $fichier = __DIR__ . '/data/categories.json';

    if(!file_exists($fichier)){
        return[];
    }

    /*read file json to string*/

    $contenu_json =file_get_contents($fichier);

    /*decode contexte*/

    $categories = json_decode($contenu_json, true);

    /*securité*/   
    
    return is_array($categories) ? $categories : [];
}