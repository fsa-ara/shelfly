<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Product User Page Language Lines
    |--------------------------------------------------------------------------
    |
    | ...
    |
    */

    'title' => [
        'products' => 'Produits',
    ],
    'heading' => [
        'products' => 'Produits',
    ],
    'description' => [
        'subheading' => [
            'products' => 'Gérez les produits de votre inventaire.',
        ],
        'empty_products' => "Aucun produit pour l'instant. Commencez par en ajouter un.",
    ],
    'button' => [
        'submit' => [
            'products' => [
                'delete' => 'Supprimer',
            ],
        ],
    ],
    'searchbar' => [
        'placeholder' => 'Recherche par nom',
    ],
    'filters' => [
        'names' => [
            'brands' => 'Marques',
            'categories' => 'Catégories',
            'storage_area' => 'Espace de stockage',
            'expiration_date' => "Date d'expiration",
        ],
        'options' => [
            'expiration_date' => [
                'today' => "Aujourd'hui",
                'soon' => '{1} Dans :time jour|[2,*] Dans :time jours',
                'expired' => 'Dépassé(s)',
            ],
        ],
    ],
    'modal' => [
        'products' => [
            'button' => [
                'close' => 'Annuler',
            ],
            'heading' => 'Supprimer tous les produits',
            'question' => 'Souhaitez-vous vraiment supprimer tous les produits ?',
            'warning' => 'Cette action est irréversible !',
            'informations' => [
                'Tous les produits seront supprimés.',
            ],
        ],
    ],
    'status' => [
        'success' => [
            'products_deleted' => 'Les produits ont été supprimés !',
        ],
    ],

];
