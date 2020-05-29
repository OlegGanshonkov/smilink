<?php

namespace app\traits;

use app\modules\panel\models\StatsIP;
use app\modules\panel\models\StatsUserAgent;
use yii\helpers\Html;

/**
 * For stats
 */
trait StatsTrait
{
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
}
