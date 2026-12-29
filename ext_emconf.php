<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Restaurant - One page responsive template',
    "description" => "SoftSolution4U-Restaurant Template - Free responsive TYPO3 site package for restaurants, bakeries, small businesses and startups, built with Fluid. Compatible with TYPO3 v13 and v14 (all patch releases). Demo link : https://typo3.restaurant-template.softsolutions4u.de/  | Support: info@softsolutions4u.com | Developed by SoftSolutions4U: softsolutions4u.com (English) and softsolutions4u.de (German).",  
    'category' => 'distribution',
    'state' => 'stable',
    'author' => 'SoftSolutions4U',
    'author_email' => 'info@softsolutions4u.com',
    'author_company' => 'SoftSolutions4U',
    'version' => '2.0.0',
    'constraints' => [
        'depends' => [
            'php' => '8.2.0-8.5.99',
            'typo3' => '13.4.0-14.3.99',
            'fluid_styled_content' => '13.4.0-14.3.99',
            'rte_ckeditor' => '13.4.0-14.3.99',
            'form' => '13.4.0-14.3.99',
        ],
        'conflicts' => [],
        'suggests' => [
            'go_maps_ext' => '8.1.0-0.0.0',
            'cs_seo' => '9.0.0-0.0.0',
        ],
    ],
    'autoload' => [
        'psr-4' => [
            'RestaurantTemplate\\RestaurantTemplate\\' => 'Classes/',
        ],
    ],
];
