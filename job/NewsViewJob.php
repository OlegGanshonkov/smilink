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
     * @var yii\db\Connection
     */
    private $db;

    /**
     * @var integer
     */
    public $id, $timestamp;

    /**
     * @var yii\web\Request
     */
    public $request;

    /**
     * @var array
     */
    public $ip;

    /**
     * @inheritdoc
     */
    public function init()
    {
        $this->db = Yii::$app->statsDb;
    }

    /**
     * @param \yii\queue\Queue $queue
     */
    public function execute($queue)
    {
        $transaction = Yii::$app->getDb()->beginTransaction();
        try {
            list($item, $category, $ua, $md5, $ip, $v, $created_at) = [
                /** ID целевой записи */
                $this->id,
                /** Категория */
                'news',
                /** Строка user agent */
                $this->request->userAgent,
                /** Хеш user agent */
                md5($this->request->userAgent),
                /** IP адрес */
                ip2long($this->ip),
                /** Это просмотр? */
                true,
                /** Timestamp */
                $this->timestamp
            ];
            if ($ip) {
                if ($ua = $this->createUA($md5, $ua) && $ip = $this->createIP($ip)) {
                    $stat = $this->db->createCommand()
                        ->insert(
                            Stats::tableName(), compact('v', 'item', 'category', 'ua', 'ip', 'created_at')
                        );
                    if (!$stat->execute()) {
                        throw new \Exception(
                            'Не удалось создать запись статистики: ' . Html::errorSummary($stat), 500
                        );
                    }
                } else {
                    throw new \Exception('Что то пошло не так', 500);
                }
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