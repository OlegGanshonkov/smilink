<?php

namespace app\job;

use app\modules\panel\models\Stats;
use app\modules\panel\models\StatsUserAgent;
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
    /**
     * @var integer
     */
    public $id;

    /**
     * @var integer
     */
    public $ua;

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
            list($news, $ua, $md5, $stat, $views, $u_views) = [
                /** ID новости */
                $this->id,
                /** Строка user agent */
                $this->ua,
                /** Хеш user agent */
                md5($this->ua),
                /** Модель сатистики */
                new Stats(),
                /** Это просмотр? */
                true,
                /** Это уникальный просмотр? */
                false
            ];
            if ($uaModel = StatsUserAgent::find()->byMd5($md5)->one()) {
                $ua = $uaModel->id;
            } else {
                if ($uaModel = new StatsUserAgent()) {
                    $uaModel->setAttributes(compact(
                        'ua', 'md5'
                    ));
                    if ($uaModel->save()) {
                        $ua = $uaModel->id;
                    } else {
                        throw new \Exception(
                            'Не удалось создать запись userAgent: ' . Html::errorSummary($uaModel), 500
                        );
                    }
                }
            }
            $stat->setAttributes(compact(
                'views', 'u_views', 'news', 'ua'
            ));
            if (!$stat->save()) {
                throw new \Exception(
                    'Не удалось создать запись статистики: ' . Html::errorSummary($stat), 500
                );
            }
            $transaction->commit();
        } catch (\Exception $exception) {
            $transaction->rollBack();
            var_dump($exception->getMessage());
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