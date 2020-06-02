<?php

namespace app\commands;

use app\modules\panel\models\News;
use yii\console\Controller;
use yii\helpers\Console;

/**
 * Class TestController
 *
 * @package app\commands
 */
class TestController extends Controller
{
    /**
     * @param int $limit
     * @param int $minLimit
     */
    public function actionIndex($limit = 100000, $minLimit = 10000)
    {
        if ($limit >= $minLimit) {
            for ($i = 1; $i <= $limit / $minLimit; $i++) {
                system("php yii test/start $minLimit > /dev/null &");
            }
            Console::stdout("Запущено ". $limit / $minLimit ." процессов" . PHP_EOL);
        } else {
            Console::stdout("Минимальный лимит $minLimit" . PHP_EOL);
        }
    }

    /**
     * @param $limit
     */
    public function actionStart($limit)
    {
        $ua = (new \stdClass());

        for ($i = 1; $i <= $limit; $i++) {

            $ua->userAgent = $this->getUA();

            $id = rand(2, News::find()->count());

            if ($news = News::find()->where(compact('id'))->one()) {
                list($ip, $timestamp, $request) = [
                    implode('', [
                        rand(3, 254), '.', rand(3, 254), '.', rand(3, 254), '.', rand(3, 254)
                    ]),
                    (new \DateTime())->getTimestamp(),
                    $ua
                ];
                $news->manually($ip, $request, $timestamp);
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
            rand(1, 9) . '.' . rand(2, 99),
            '.0; SM-G960F Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.84 Mobile Safari/537.36'
        ]);
    }
}
