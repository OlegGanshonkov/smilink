<?php
return [
    'traceLevel' => YII_DEBUG ? 3 : 0,
    'targets' => YII_DEBUG ? [
        [
            'class' => 'yii\log\DbTarget',
            'levels' => ['error', 'warning'],
        ],
        [
            'class' => 'yii\log\FileTarget',
            'levels' => ['error', 'warning'],
        ],
        [
            'class' => 'yii\log\FileTarget',
            'exportInterval' => 1000,
            'categories' => ['stat'],
            'levels' => ['info'],
            'logFile' => '@app/runtime/logs/stat.txt',
            'logVars' => [],
        ],
    ] : [
        [
            'class' => 'yii\log\FileTarget',
            'levels' => ['error', 'warning'],
        ],
        [
            'class' => 'yii\log\FileTarget',
            'exportInterval' => 1000,
            'categories' => ['stat'],
            'levels' => ['info'],
            'logFile' => '@app/runtime/logs/stat.txt',
            'logVars' => [],
        ],
    ]
];