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
        'add_product' => 'Add product',
    ],
    'heading' => [
        'products' => 'Products',
        'verify_product' => 'Verify the available product',
        'add_product' => 'Add product',
    ],
    'description' => [
        'subheading' => [
            'products' => 'Manage your products inventory.',
            'verify_product' => [
                'mobile' => 'Use the barcode scanner or enter the barcode manually.',
                'default' => 'Scan the QR code to access the barcode scanner, or enter the barcode manually.',
            ],
            'add_product' => [
                'main' => 'Add this product to your inventory.',
                'warning' => 'Do not refresh the page until you have confirmed the information below!',
            ],
        ],
        'empty_products' => 'No products yet. Start by adding one.',
    ],
    'input' => [
        'label' => [
            'barcode' => 'Barcode',
            'quantity' => 'Quantity',
            'expiration_date' => 'Expiration date',
            'storage_area' => 'Storage area',
        ],
    ],
    'button' => [
        'submit' => [
            'products' => [
                'delete' => 'Delete',
            ],
            'verify' => 'Verify',
            'add_product' => 'Add to inventory',
        ],
    ],
    'searchbar' => [
        'placeholder' => 'Search by name',
    ],
    'filters' => [
        'names' => [
            'brands' => 'Brands',
            'categories' => 'Categories',
            'storage_areas' => 'Storage areas',
            'expiration_date' => 'Expiration date',
        ],
        'options' => [
            'categories' => [
                'uncategorized' => 'Uncategorized',
            ],
            'storage_areas' => [
                'unassigned' => 'Unassigned',
            ],
            'expiration_date' => [
                'undated' => 'Undated',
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
            'product_added' => 'The product :name have been added!',
        ],
        'error' => [
            'unlisted' => 'No products listed!',
        ],
    ],

];
