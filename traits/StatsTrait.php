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
            if ($uaModel = new StatsUserAgent()) {
                $uaModel->setAttributes(compact(
                    'ua', 'md5'
                ));
                if ($uaModel->save()) {
                    $ua = $uaModel;
                } else {
                    throw new \Exception(
                        'Не удалось создать запись userAgent: ' . Html::errorSummary($uaModel), 500
                    );
                }
            }
        }
        return $ua->primaryKey;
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
            if ($statIP = new StatsIP()) {
                $statIP->setAttributes(compact(
                    'ip'
                ));
                if (!$statIP->save()) {
                    throw new \Exception(
                        'Не удалось создать запись statIP: ' . Html::errorSummary($statIP), 500
                    );
                }
            }
            return $statIP->primaryKey;
        }
    }
}
