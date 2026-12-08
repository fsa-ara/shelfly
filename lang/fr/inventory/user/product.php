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
        'verify_product' => 'Vérifier la disponibilité du produit',
    ],
    'heading' => [
        'products' => 'Produits',
        'verify_product' => 'Vérifier la disponibilité du produit',
    ],
    'description' => [
        'subheading' => [
            'products' => 'Gérez les produits de votre inventaire.',
            'verify_product' => [
                'mobile' => 'Utilisez le lecteur de codes-barres ou saisissez le code-barres manuellement.',
                'default' => 'Scannez le QR code pour accéder au lecteur de codes-barres, ou saisissez le code-barres manuellement.',
            ],
        ],
        'empty_products' => "Aucun produit pour l'instant. Commencez par en ajouter un.",
    ],
    'input' => [
        'label' => [
            'barcode' => 'Code-barres',
        ],
    ],
    'button' => [
        'submit' => [
            'products' => [
                'delete' => 'Supprimer',
            ],
            'verify' => 'Vérifier',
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
