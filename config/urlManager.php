<?php

return [

    'enablePrettyUrl' => true,
    'showScriptName' => false,
    'enableStrictParsing' => false,
    'rules' => [
        ['class' => 'yii\rest\UrlRule',
            'controller' => [
                'api/v1/news',
                'api/v1/fullnews',
                'api/v1/teaser',
                'api/v1/categories',
            ]
        ],
        [
            'class' => 'app\components\NewsUrlRule',
        ],
        [
            'class' => 'app\components\RssUrlRule',
        ],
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
