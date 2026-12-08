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
        'products' => 'Products',
        'verify_product' => 'Verify the available product',
    ],
    'heading' => [
        'products' => 'Products',
        'verify_product' => 'Verify the available product',
    ],
    'description' => [
        'subheading' => [
            'products' => 'Manage your products inventory.',
            'verify_product' => [
                'mobile' => 'Use the barcode scanner or enter the barcode manually.',
                'default' => 'Scan the QR code to access the barcode scanner, or enter the barcode manually.',
            ],
        ],
        'empty_products' => 'No products yet. Start by adding one.',
    ],
    'input' => [
        'label' => [
            'barcode' => 'Barcode',
        ],
    ],
    'button' => [
        'submit' => [
            'products' => [
                'delete' => 'Delete',
            ],
            'verify' => 'Verify',
        ],
    ],
    'searchbar' => [
        'placeholder' => 'Search by name',
    ],
    'filters' => [
        'names' => [
            'brands' => 'Brands',
            'categories' => 'Categories',
            'storage_area' => 'Storage area',
            'expiration_date' => 'Expiration date',
        ],
        'options' => [
            'expiration_date' => [
                'today' => 'Today',
                'soon' => '{1} In :time day|[2,*] In :time days',
                'expired' => 'Expired',
            ],
        ],
    ],
    'modal' => [
        'products' => [
            'button' => [
                'close' => 'Cancel',
            ],
            'heading' => 'Delete all products',
            'question' => 'Are you sure?',
            'warning' => 'This action cannot be undone!',
            'informations' => [
                'All products will be deleted.',
            ],
        ],
    ],
    'status' => [
        'success' => [
            'products_deleted' => 'The products have been deleted!',
        ],
    ],

];
