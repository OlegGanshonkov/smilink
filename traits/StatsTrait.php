<?php

namespace app\traits;

use app\modules\common\queue\StatsJob;
use app\modules\panel\models\Stats;
use app\modules\panel\models\StatsIP;
use app\modules\panel\models\StatsTarget;
use app\modules\panel\models\StatsUserAgent;
use app\modules\panel\models\StatsUTMSource;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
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
     * @var null
     */
    public $tmpIp = null;

    /**
     * @param $ip
     * @param $request
     * @param $timestamp
     * @param string $category Category
     * @param string $action The Action
     * @param boolean $us UTM model
     * @param boolean $t Target model
     * @param boolean $p Partner model
     * @param boolean $noQueue
     * @return bool
     */
    public function insertStat(
        $ip,
        $request,
        $timestamp,
        $category = 'news',
        $action   = 'view',
        $us = null,
        $t  = null,
        $p  = null,
        $noQueue = false
    ) {
        $transaction = Yii::$app->getDb()->beginTransaction();
        try {
            list($item, $category, $ua, $md5, $ip, $us, $t, $p, $v, $c, $created_at) = [
                /** ID целевой записи */
                $this->id,
                /** Категория */
                $category,
                /** Строка user agent */
                $this->getUserAgent($request->userAgent),
                /** Хеш user agent */
                md5($this->getUserAgent($request->userAgent)),
                /** IP адрес */
                inet_pton($ip),
                /** UTM Source */
                $us ? $us : null,
                /** Target */
                $t ? $t : null,
                /** Partner */
                $p ? ArrayHelper::getValue(explode('_id', $t), 0) : null,
                /** Клик/Просмотр */
                $action == Stats::ACTION_VIEW  ? true : false,
                $action == Stats::ACTION_CLICK ? true : false,
                /** Timestamp */
                $timestamp
            ];
            if ($ip) {
                $ua = $this->createUA($md5, $ua); //Получаем или создаем UA
                $ip = $this->createIP($ip); //Получаем или создаем IP
                $us = $this->createUS($us); //Получаем или создаем US
                $t  = $this->createT($t);   //Получаем или создаем Target
                $p  = $this->createP($p);   //Получаем или создаем Partner

                if ($this->getInsertIds()) {
                    $columns = ['v', 'c', 'item', 'category', 'ua', 'ip', 'us', 't', 'p', 'created_at'];
                    $data = [];
                    foreach ($this->getInsertIds() as $insertId) {
                        $data[] = [$v, $c, $insertId, $category, $ua, $ip, $us, $t, $created_at];
                    }
                    $stat = Yii::$app->statsDb->createCommand()->batchInsert(Stats::tableName(), $columns, $data);
                } else {
                    $stat = Yii::$app->statsDb->createCommand()->insert(
                        Stats::tableName(), compact(
                            'v', 'c', 'item', 'category', 'ua', 'ip', 'us', 't', 'p', 'created_at'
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
            Yii::info(
                implode('', [
                    'ERROR::', print_r($_SERVER, true), print_r($ip, true), ' | ', print_r(inet_ntop($ip), true)
                ]), __METHOD__
            );
            if (!$noQueue) {
                Yii::$app->get('queue')->push(new StatsJob(
                    array_merge(
                        compact('timestamp', 'ip', 'request', 'category', 'action', 'us', 't', 'p'),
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
     * @param $name
     * @return integer
     * @throws \Exception
     */
    public function createUS($name)
    {
        if (!empty($name)) {
            if ($usModel = StatsUTMSource::find()->byName($name)->one()) {
                return $usModel->id;
            } else {
                if ($usModel = new StatsUTMSource(compact('name'))) {
                    if ($usModel->save()) {
                        return $usModel->primaryKey;
                    } else {
                        throw new \Exception(
                            'Не удалось создать запись UTM Source: ' . Html::errorSummary($usModel), 500
                        );
                    }
                }
            }
        }
        return null;
    }

    /**
     * @param $name
     * @return integer
     * @throws \Exception
     */
    public function createT($name)
    {
        if (!empty($name)) {
            if ($tModel = StatsTarget::find()->byName($name)->one()) {
                return $tModel->id;
            } else {
                if ($tModel = new StatsTarget(compact('name'))) {
                    if ($tModel->save()) {
                        return $tModel->primaryKey;
                    } else {
                        throw new \Exception(
                            'Не удалось создать запись Target: ' . Html::errorSummary($tModel), 500
                        );
                    }
                }
            }
        }
        return null;
    }

    /**
     * @param $name
     * @return integer
     * @throws \Exception
     */
    public function createP($name)
    {
        if (!empty($name)) {
            if ($pModel = StatsPartner::find()->byName($name)->one()) {
                return $pModel->id;
            } else {
                if ($pModel = new StatsPartner(compact('name'))) {
                    if ($pModel->save()) {
                        return $pModel->primaryKey;
                    } else {
                        throw new \Exception(
                            'Не удалось создать запись Partner: ' . Html::errorSummary($pModel), 500
                        );
                    }
                }
            }
        }
        return null;
    }

    /**
     * @param $ip
     * @param $request
     * @param $us
     * @param $timestamp
     * @param string $category
     * @param string $action
     * @return bool
     */
    public function manually($ip, $request, $timestamp, $category = 'news', $action = 'view', $us = null)
    {
        return $this->insertStat($ip, $request, $timestamp, $category, $action, $us);
    }

    /**
     * @return array
     */
    public function getInsertIds()
    {
        return $this->insertIds;
    }

    /**
     * @param array $insertIds
     */
    public function setInsertIds($insertIds)
    {
        $this->insertIds = $insertIds;
    }
}
