<?php

/**
 * Extension Manager/Repository config file for ext "thw_stralsundde".
 */
$EM_CONF[$_EXTKEY] = [
    'title' => 'THW-Stralsund.de',
    'description' => 'für den THW OV Stralsund',
    'category' => 'templates',
    'constraints' => [
        'depends' => [
            'bootstrap_package' => '15.0.0-15.99.99',
        ],
        'conflicts' => [
        ],
    ],
    'autoload' => [
        'psr-4' => [
            'BundesanstaltTechnischesHilfswerkOrtsverbandStralsund\\ThwStralsundde\\' => 'Classes',
        ],
    ],
    'state' => 'stable',
    'uploadfolder' => 0,
    'createDirs' => '',
    'clearCacheOnLoad' => 1,
    'author' => 'Arnold Lange',
    'author_email' => 'info@thw-stralsund.de',
    'author_company' => 'Bundesanstalt Technisches Hilfswerk Ortsverband Stralsund',
    'version' => '1.0.0',
];
