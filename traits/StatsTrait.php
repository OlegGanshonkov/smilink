<?php

namespace app\traits;

use app\modules\common\queue\StatsJob;
use app\modules\panel\models\Stats;
use app\modules\panel\models\StatsIP;
use app\modules\panel\models\StatsUserAgent;
use yii\helpers\Html;
use yii;

/**
 * For stats
 */
trait StatsTrait
{
    /**
     * @var array
     */
    private $insertIds;

    /**
     * @return array
     */
    public function getInsertIds() {
        return $this->insertIds;
    }

    /**
     * @param array $insertIds
     */
    public function setInsertIds($insertIds) {
        $this->insertIds = $insertIds;
    }

    /**
     * @param $ip
     * @param $request
     * @param $timestamp
     * @param string $category
     * @param string $action
     * @param boolean $noQueue
     * @return bool
     */
    public function insertStat($ip, $request, $timestamp, $category = 'news', $action = 'view', $noQueue = false)
    {
        $ip = long2ip(mt_rand());
        $transaction = Yii::$app->getDb()->beginTransaction();
        try {
            list($item, $category, $ua, $md5, $ip, $v, $c, $created_at) = [
                /** ID целевой записи */
                $this->id,
                /** Категория */
                $category,
                /** Строка user agent */
                $request->userAgent,
                /** Хеш user agent */
                md5($request->userAgent),
                /** IP адрес */
                ip2long($ip),
                /** Клик/Просмотр */
                $action == Stats::ACTION_VIEW  ? true : false,
                $action == Stats::ACTION_CLICK ? true : false,
                /** Timestamp */
                $timestamp
            ];
            if ($ip) {
                $ua = $this->createUA($md5, $ua);
                $ip = $this->createIP($ip);

                if ($this->getInsertIds()){
                    $columns = ['v', 'c', 'item', 'category', 'ua', 'ip', 'created_at'];
                    $data = [];
                    foreach ($this->getInsertIds() as $insertId){
                        $data[] = [$v, $c, $insertId, $category, $ua, $ip, $created_at];

                    }
                    $stat = Yii::$app->statsDb->createCommand()
                        ->batchInsert(Stats::tableName(), $columns, $data);
                } else {
                    $stat = Yii::$app->statsDb->createCommand()
                        ->insert(
                            Stats::tableName(), compact(
                                'v', 'c', 'item', 'category', 'ua', 'ip', 'created_at'
                            )
                        );
                }

                if (!$stat->execute()) {
                    throw new \Exception(
                        'Не удалось создать запись статистики: ' . Html::errorSummary($stat), 500
                    );
                } else {
                    $transaction->commit();
                    return
                        true;
                }
            } else {
                throw new \Exception('IP is not valid', 500);
            }
        } catch (\Exception $exception) {
            Yii::error(
                $exception->getMessage(), __METHOD__
            );
            if (!$noQueue) {
                Yii::$app->get('queue')->push(new StatsJob(
                    array_merge(
                        compact('timestamp', 'ip', 'request', 'category', 'action'),
                        [
                            'model' => $this
                        ]
                    )
                ));
            }
            $transaction->rollBack();
        }
    }

    /**
     * @param $md5
     * @param $ua
     * @return integer
     * @throws \Exception
     */
    public function createUA($md5, $ua)
    {
        if ($uaModel = StatsUserAgent::find()->byMd5($md5)->one()) {
            return $uaModel->id;
        } else {
            if ($uaModel = new StatsUserAgent(compact('ua', 'md5'))) {
                if ($uaModel->save()) {
                    return $uaModel->primaryKey;
                } else {
                    throw new \Exception(
                        'Не удалось создать запись userAgent: ' . Html::errorSummary($uaModel), 500
                    );
                }
            }
        }
    }

    /**
     * @param $ip
     * @return integer
     * @throws \Exception
     */
    public function createIP($ip)
    {
        if ($statIP = StatsIP::find()->byIP($ip)->one()) {
            return $statIP->id;
        } else {
            if ($statIP = new StatsIP(compact('ip'))) {
                if ($statIP->save()) {
                    return $statIP->primaryKey;
                } else {
                    throw new \Exception(
                        'Не удалось создать запись statIP: ' . Html::errorSummary($statIP), 500
                    );
                }
            }
        }
    }

    /**
     * @param $ip
     * @param $request
     * @param $timestamp
     * @param string $category
     * @param string $action
     * @return bool
     */
    public function manually($ip, $request, $timestamp, $category = 'news', $action = 'view')
    {
        return $this->insertStat($ip, $request, $timestamp, $category, $action);
    }
}
