<?php

namespace app\job;

use app\modules\panel\models\Stats;
use app\traits\StatsTrait;
use yii\base\BaseObject;
use yii\queue\JobInterface;
use yii\queue\RetryableJobInterface;
use yii\helpers\Html;
use yii;

/**
 * Class NewsViewJob
 *
 * @package app\modules\common\queue
 */
class NewsViewJob extends BaseObject implements JobInterface, RetryableJobInterface
{
    use StatsTrait;

    /**
     * @var integer
     */
    public $id;

    /**
     * @var yii\web\Request
     */
    public $request;

    /**
     * @var array
     */
    public $ip;

    /**
     * @param \yii\queue\Queue $queue
     */
    public function execute($queue)
    {
        $transaction = Yii::$app->getDb()->beginTransaction();
        try {
            /**
             * @var Stats $stat
             */
            list($news, $ua, $md5, $stat, $ip, $views, $u_views) = [
                /** ID новости */
                $this->id,
                /** Строка user agent */
                $this->request->userAgent,
                /** Хеш user agent */
                md5($this->request->userAgent),
                /** Модель сатистики */
                new Stats(),
                /** IP адрес */
                $this->ip,
                /** Это просмотр? */
                true,
                /** Это уникальный просмотр? */
                false
            ];

            $ua = $this->createUA($md5, $ua);
            $ip = $this->createIP($ip);

            $ip = $ip->id;
            $ua = $ua->id;

            $stat->setAttributes(compact(
                'views', 'u_views', 'news', 'ua', 'ip'
            ));
            if (!$stat->save()) {
                throw new \Exception(
                    'Не удалось создать запись статистики: ' . Html::errorSummary($stat), 500
                );
            } else {
                $stat->createUniqueView();
            }
            $transaction->commit();
        } catch (\Exception $exception) {
            $transaction->rollBack();
            throw new
                \RuntimeException($exception->getMessage(), $exception->getCode());
        }

    }

    /**
     * @inheritdoc
     */
    public function getTtr()
    {
        return 1 * 60;
    }

    /**
     * @inheritdoc
     */
    public function canRetry($attempt, $error)
    {
        return $error instanceof \RuntimeException;
    }
}