<?php

namespace app\traits;

use app\modules\common\queue\StatsJob;
use app\modules\panel\models\Stats;
use app\modules\panel\models\StatsPartner;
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
     * @param boolean $utmSource UTM model
     * @param boolean $target Target model
     * @param boolean $partner Partner model
     * @param boolean $noQueue
     * @return bool
     */
    public function insertStat(
        $ip,
        $request,
        $timestamp,
        $category  = 'news',
        $action    = 'view',
        $utmSource = null,
        $target    = null,
        $partner   = null,
        $noQueue   = false
    ) {
        $transaction = Yii::$app->getDb()->beginTransaction();
        try {
            list($item, $category, $userAgent, $md5, $ip, $utmSource, $target, $partner, $view, $click, $created_at) = [
                /** ID целевой записи */
                $this->id,
                /** Категория */
                $category,
                /** Строка user agent */
                $request->userAgent,
                /** Хеш user agent */
                md5($request->userAgent),
                /** IP адрес */
                inet_pton($ip),
                /** UTM Source */
                $utmSource ? $utmSource : null,
                /** Target */
                $target ? $target : null,
                /** Partner */
                $partner ? ArrayHelper::getValue(explode('_id', $target), 0) : null,
                /** Клик/Просмотр */
                $action == Stats::ACTION_VIEW  ? true : false,
                $action == Stats::ACTION_CLICK ? true : false,
                /** Timestamp */
                $timestamp
            ];
            if ($ip) {
                $ip = $this->createIP($ip); //Получаем или создаем IP
                $userAgent = $this->createUA($md5, $userAgent); //Получаем или создаем UserAgent
                $utmSource = $this->createUS($utmSource); //Получаем или создаем UTMSource
                $target    = $this->createT($target);     //Получаем или создаем Target
                $partner   = $this->createP($partner);    //Получаем или создаем Partner

                if ($this->getInsertIds()) {
                    $columns = [
                        'view', 'click', 'item', 'category', 'userAgent', 'ip', 'utmSource', 'target',
                        'partner', 'created_at'
                    ];
                    $data = [];
                    foreach ($this->getInsertIds() as $insertId) {
                        $data[] = [
                            $view, $click, $insertId, $category, $userAgent, $ip, $utmSource, $target, $created_at
                        ];
                    }
                    $stat = Yii::$app->statsDb->createCommand()->batchInsert(Stats::tableName(), $columns, $data);
                } else {
                    $stat = Yii::$app->statsDb->createCommand()->insert(
                        Stats::tableName(), compact(
                            'view', 'click', 'item', 'category', 'userAgent', 'ip', 'utmSource',
                            'target', 'partner', 'created_at'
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

            Yii::info('stat', print_r($exception->getMessage()));

            if (!$noQueue) {
                Yii::$app->get('queue')->push(new StatsJob(
                    array_merge(
                        compact('timestamp', 'ip', 'request', 'category', 'action', 'utmSource', 'target', 'partner'),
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
     * @param $userAgent
     * @return integer
     * @throws \Exception
     */
    public function createUA($md5, $userAgent)
    {
        if ($userAgentModel = StatsUserAgent::find()->byMd5($md5)->one()) {
            return $userAgentModel->id;
        } else {
            if ($userAgentModel = new StatsUserAgent(compact('userAgent', 'md5'))) {
                if ($userAgentModel->save()) {
                    return $userAgentModel->primaryKey;
                } else {
                    throw new \Exception(
                        'Не удалось создать запись userAgent: ' . Html::errorSummary($userAgentModel), 500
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
            if ($utmSourceModel = StatsUTMSource::find()->byName($name)->one()) {
                return $utmSourceModel->id;
            } else {
                if ($utmSourceModel = new StatsUTMSource(compact('name'))) {
                    if ($utmSourceModel->save()) {
                        return $utmSourceModel->primaryKey;
                    } else {
                        throw new \Exception(
                            'Не удалось создать запись UTM Source: ' . Html::errorSummary($utmSourceModel), 500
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
            if ($targetModel = StatsTarget::find()->byName($name)->one()) {
                return $targetModel->id;
            } else {
                if ($targetModel = new StatsTarget(compact('name'))) {
                    if ($targetModel->save()) {
                        return $targetModel->primaryKey;
                    } else {
                        throw new \Exception(
                            'Не удалось создать запись Target: ' . Html::errorSummary($targetModel), 500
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
            if ($partnerModel = StatsPartner::find()->byName($name)->one()) {
                return $partnerModel->id;
            } else {
                if ($partnerModel = new StatsPartner(compact('name'))) {
                    if ($partnerModel->save()) {
                        return $partnerModel->primaryKey;
                    } else {
                        throw new \Exception(
                            'Не удалось создать запись Partner: ' . Html::errorSummary($partnerModel), 500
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
