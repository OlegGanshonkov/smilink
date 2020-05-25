<?php

namespace app\commands;

use app\job\NewsViewJob;
use app\modules\panel\models\News;
use yii\console\Controller;
use yii\helpers\ArrayHelper;
use yii;

class TestController extends Controller
{
    /**
     * @param int $limit
     */
    public function actionIndex($limit = 10000)
    {
        $ua = (new \stdClass());

        for ($i = 1; $i <= $limit; $i++) {

            $ua->userAgent = $this->getUA();

            if ($news = ArrayHelper::map(News::find()->all(), 'id', 'id')) {
                Yii::$app->queue->push(new NewsViewJob([
                    'id' => array_rand($news),
                    'request' => $ua,
                    'ip' => implode('', [
                        rand(3, 999), '.', rand(3, 999), '.', rand(3, 999), '.', rand(3, 999)
                    ]),
                    'timestamp' => (new \DateTime())->getTimestamp()
                ]));
            }
        }
    }

    /**
     * @return string
     */
    public function getUA()
    {
        return implode('', [
          array_rand(['Mozilla' => 1, 'Google Chrome' => 2, 'Opera' => 3, 'IE' => 4, 'WebKit' => 4]),
          '/',
          array_rand(['1.0' => 1, '2.0' => 2, '3.0' => 3, '4.0' => 4, '5.0' => 4,]),
          '(Linux; ',
          array_rand(['Android' => 1, 'IPhone' => 2, 'SmartTV' => 3, 'Symbian' => 4, 'Other' => 4]),
          ' 8.0.0; SM-G960F Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.84 Mobile Safari/537.36'
        ]);
    }
}
