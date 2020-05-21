<?php

namespace app\job;

use yii\base\BaseObject;
use yii\queue\JobInterface;
use Yii;
use yii\queue\Queue;

/**
 * Class NewsViewJob
 * @package app\job
 */
class NewsViewJob extends BaseObject implements JobInterface
{

    /**
     * @param Queue $queue
     */
    public function execute($queue)
    {
        $file = Yii::getAlias('@app').'/web/test.txt';
        file_put_contents($file, 'test');
    }
}