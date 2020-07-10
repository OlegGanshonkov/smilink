<?php

require '../.env.php';

// 1  comment out the following two lines when deployed to production
defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'dev');
defined('REDIS_DB') or define('REDIS_DB', 0);
defined('QUEUE') or define('QUEUE', '');
defined('ABTEST') or define('ABTEST', 0);
date_default_timezone_set('Europe/Moscow');
ini_set('date.timezone','Europe/Moscow');

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$config = require __DIR__ . '/../config/web.php';

(new yii\web\Application($config))->run();
