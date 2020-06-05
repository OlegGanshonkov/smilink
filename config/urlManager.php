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
        [
            'class' => 'app\components\NewsUrlRule',
        ],
        [
            'class' => 'app\components\RssUrlRule',
        ],
        '/panel/news/company/<id:\d+>' => 'panel/news/company',

        // Frontend routes
        '/' => 'site/index',
        '/news/<id:\d+>' => 'site/index',
        '/fullnews/<id:\d+>' => 'site/index',
        '/category/<id:\d+>' => 'site/index',
        [
            'pattern' => '/robots',
            'route' => 'robots/index',
            'suffix' => '.txt',
        ],
    ]
];
