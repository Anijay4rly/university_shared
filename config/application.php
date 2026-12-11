<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Configuration
    |--------------------------------------------------------------------------
    |
    | All application-wide configurable items grouped under the configuration
    | category.
    |
    */

    'configuration' => [

        /*
        |--------------------------------------------------------------------------
        | Application levels
        |--------------------------------------------------------------------------
        |
        | Available study levels applicants can apply for. Populates the
        | "Level applied for" dropdown on the public application form.
        |
        */

        'levels' => [
            '100' => '100 Level',
            '200' => '200 Level',
            '300' => '300 Level',
            '400' => '400 Level',
            '500' => '500 Level',
        ],

        /*
        |--------------------------------------------------------------------------
        | Certificate requirements
        |--------------------------------------------------------------------------
        |
        | Levels that require a mandatory certificate upload (e.g. Form 4 / 4m4
        | certificate for 400 level entry).
        |
        */

        'certificate_required_levels' => ['400'],
    ],

];
