<?php

return [

    'enablePrettyUrl' => true,
    'showScriptName' => false,
    'enableStrictParsing' => false,
    'rules' => [
        ['class' => 'yii\rest\UrlRule',
            'controller' => [
                'api/v1/teaser',
                'api/v1/categories',
            ]
        ],
        [
            'class' => 'yii\rest\UrlRule',
            'controller' => ['api/v1/news',],
            'extraPatterns' => [
                'POST /stat' => 'stat',
            ],
        ],
        [
            'class' => 'yii\rest\UrlRule',
            'controller' => ['api/v1/fullnews',],
            'extraPatterns' => [
                'POST /stat' => 'stat',
            ],
        ],
        '/api/v1/stat/<action>'     => 'api/v1/stat/<action>',
        [
            'class' => 'app\components\NewsUrlRule',
        ],
        [
            'class' => 'app\components\RssUrlRule',
        ],
        '/panel/news/company/<id:\d+>' => 'panel/news/company',

        // Frontend routes
        '/'                  => 'site/index',
        '/<customAction:(news|fullnews|category)>/<id:\d+>'     => 'site/index',
        // Google Accelerated Mobile Pages
        '/amp'               => 'amp/index',
        '/amp/<action:(news|fullnews|category)>/<newsId:\d+>'     => 'amp/<action>',
        [
            'pattern' => '/robots',
            'route' => 'robots/index',
            'suffix' => '.txt',
        ],
    ]
];
