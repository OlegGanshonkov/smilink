<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';
$statsDb = require __DIR__ . '/statsDb.php';

$config = [
    'id' => 'basic-console',
    'basePath' => dirname(__DIR__),
    'bootstrap' => [
        'log',
        'queue',
        'newsQueue',
    ],
    'controllerNamespace' => 'app\commands',
    'controllerMap' => [
        'migrate' => [
            'class' => 'yii\console\controllers\MigrateController',
            'migrationNamespaces' => [
                'yii\queue\db\migrations', // Yii2 Queue
            ],
        ],
    ],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
        '@tests' => '@app/tests',
    ],
    'components' => [
        'cache' => [
            'class' => 'yii\redis\Cache',
            'redis' => 'redis'
        ],
        'log' => require(__DIR__ . '/log.php'),
        'authManager' => [
            'class' => 'yii\rbac\DbManager'
        ],
        'redis' => [
            'class' => 'yii\redis\Connection',
            'hostname' => 'localhost',
            'port' => 6379,
            'database' => REDIS_DB,
        ],
        'queue' => [
            'class' => \yii\queue\redis\Queue::class, //https://github.com/yiisoft/yii2-queue/blob/master/docs/guide/driver-redis.md
            'redis' => 'redis',
            'channel' => 'queue'.QUEUE
        ],
        'newsQueue' => [
            'class' => \app\components\NewsQueue::class,
            'redis' => 'redis',
            'channel' => 'news-queue'.QUEUE
        ],
        /*
        'queue' => [
            'class' => \yii\queue\db\Queue::class, // Драйвер
            'db' => 'db', // Компонент подключения к БД или его конфиг
            'tableName' => '{{%queue}}', // Имя таблицы
            'channel' => 'default', // Выбранный для очереди канал
            'mutex' => \yii\mutex\MysqlMutex::class, // Мьютекс для синхронизации запросов
            'as log' => \yii\queue\LogBehavior::class,
        ],
        */
        'db' => $db,
        'statsDb' => $statsDb,
    ],
    'modules' => [
        'rbac' => [
            'class' => 'yii2mod\rbac\ConsoleModule'
        ]
    ],
    'params' => $params,
    /*
    'controllerMap' => [
        'fixture' => [ // Fixture generation command line.
            'class' => 'yii\faker\FixtureController',
        ],
    ],
    */
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
    ];
}

return $config;
