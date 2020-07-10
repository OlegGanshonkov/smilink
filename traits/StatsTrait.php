<?php

namespace app\traits;

use app\components\helpers\LogHelper;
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
     * @var string
     */
    public $error;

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
        $category = 'news',
        $action = 'view',
        $utmSource = null,
        $target = null,
        $partner = null,
        $noQueue = false
    )
    {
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
                $ip,
                /** UTM Source */
                $utmSource ? $utmSource : null,
                /** Target */
                $target ? $target : null,
                /** Partner */
                $partner ? ArrayHelper::getValue(explode('_id', $target), 0) : null,
                /** Клик/Просмотр */
                $action == Stats::ACTION_VIEW ? true : false,
                $action == Stats::ACTION_CLICK ? true : false,
                /** Timestamp */
                $timestamp
            ];

            $ipId = $this->createIP($ip);                     //Получаем или создаем IP
            $userAgent = $this->createUserAgent($md5, $userAgent); //Получаем или создаем UserAgent
            $utmSource = $this->createUTMSource($utmSource);       //Получаем или создаем UTMSource
            $target = $this->createTarget($target);             //Получаем или создаем Target
            $partner = $this->createPartner($partner);           //Получаем или создаем Partner
            $dateYmd = date('Ymd', $created_at);

            $valuesArr = [
                'view' => $view,
                'click' => $click,
                'item' => $item,
                'category' => $category,
                'userAgent' => $userAgent,
                'ip' => $ipId,
                'utmSource' => $utmSource,
                'target' => $target,
                'partner' => $partner,
                'created_at' => $created_at,
                'dateYmd' => $dateYmd,
            ];

            if ($this->getInsertIds()) {
                $columns = [
                    'view', 'click', 'item', 'category', 'userAgent', 'ip', 'utmSource', 'target',
                    'partner', 'created_at', 'dateYmd'
                ];
                $data = [];
                foreach ($this->getInsertIds() as $insertId) {
                    $data[] = [
                        $view, $click, $insertId, $category, $userAgent, $ipId, $utmSource, $target, $partner, $created_at, $dateYmd
                    ];
                }
                $stat = Yii::$app->statsDb->createCommand()->batchInsert(Stats::tableName(), $columns, $data);
            } else {
                $stat = Yii::$app->statsDb->createCommand()->insert(
                    Stats::tableName(), $valuesArr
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
        } catch (\Exception $exception) {
            $this->error = $exception->getMessage();
            LogHelper::setError(
                $exception
            );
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
    public function createUserAgent($md5, $userAgent)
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
        $ptonIp = @inet_pton($ip);
        if ($ptonIp && $ipModel = StatsIP::find()->byIP($ptonIp)->one()) {
            return $ipModel->id;
        } else {
            if ($ipModel = new StatsIP(compact('ip'))) {
                if ($ipModel->save()) {
                    return $ipModel->primaryKey;
                } else {
                    throw new \Exception(
                        'Не удалось создать запись IP: ' . Html::errorSummary($ipModel), 500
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
    public function createUTMSource($name)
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
                            'Не удалось создать запись UTM Source: ' . Html::errorSummary($utmSourceModel),
                            500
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
    public function createTarget($name)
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
    public function createPartner($name)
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
     * @param $utmSource
     * @param $partner
     * @param $target
     * @param $timestamp
     * @param string $category
     * @param string $action
     * @return bool
     */
    public function manually(
        $ip,
        $request,
        $timestamp,
        $category = 'news',
        $action = 'view',
        $utmSource = null,
        $partner = null,
        $target = null
    )
    {
        return $this->insertStat(
            $ip, $request, $timestamp, $category, $action, $utmSource, $target, $partner
        );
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
