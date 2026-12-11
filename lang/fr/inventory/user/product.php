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
        'add_product' => 'Ajouter un produit',
    ],
    'heading' => [
        'products' => 'Produits',
        'verify_product' => 'Vérifier la disponibilité du produit',
        'add_product' => 'Ajouter un produit',
    ],
    'description' => [
        'subheading' => [
            'products' => 'Gérez les produits de votre inventaire.',
            'verify_product' => [
                'mobile' => 'Utilisez le lecteur de codes-barres ou saisissez le code-barres manuellement.',
                'default' => 'Scannez le QR code pour accéder au lecteur de codes-barres, ou saisissez le code-barres manuellement.',
            ],
            'add_product' => [
                'main' => 'Ajoutez ce produit à votre inventaire.',
                'warning' => "N'actualisez pas la page avant d'avoir validé les informations ci-dessous !",
            ],
        ],
        'empty_products' => "Aucun produit pour l'instant. Commencez par en ajouter un.",
    ],
    'input' => [
        'label' => [
            'barcode' => 'Code-barres',
            'quantity' => 'Quantité',
            'expiration_date' => "Date d'expiration",
            'storage_area' => 'Zone de stockage',
        ],
    ],
    'button' => [
        'submit' => [
            'products' => [
                'delete' => 'Supprimer',
            ],
            'verify' => 'Vérifier',
            'add_product' => "Ajouter à l'inventaire",
        ],
    ],
    'searchbar' => [
        'placeholder' => 'Recherche par nom',
    ],
    'filters' => [
        'names' => [
            'brands' => 'Marques',
            'categories' => 'Catégories',
            'storage_areas' => 'Espace de stockage',
            'expiration_date' => "Date d'expiration",
        ],
        'options' => [
            'categories' => [
                'uncategorized' => 'Sans catégorie',
            ],
            'storage_areas' => [
                'unassigned' => 'Non attribué',
            ],
            'expiration_date' => [
                'undated' => 'Sans date',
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
            'product_added' => 'Le produit :name a bien été ajouté !',
        ],
        'error' => [
            'unlisted' => 'Aucun produit répertorié !',
        ],
    ],

];
