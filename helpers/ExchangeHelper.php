<?php

namespace app\helpers;


use yii\helpers\ArrayHelper;

class ExchangeHelper
{
    const EXCHANGE = 'Exchange';

    public static function exchangeRates()
    {
        $cache = \Yii::$app->cache;
        $data = $cache->get(self::EXCHANGE);

        if ($data === false || ($data['usd']==0 || $data['eur'] ==0)) {
            $data = self::getExchange();
            $cache->set(self::EXCHANGE, $data, 30*60);
        }
        return $data;
    }

    public static function getExchange()
    {
        $data = [];
        $url = 'https://www.cbr-xml-daily.ru/daily_json.js';
        $ch = curl_init();
        $timeout = 500;
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT_MS, $timeout);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT_MS, $timeout);
        $result = curl_exec($ch);
        $result = json_decode($result, true);


        $data['usd'] = ArrayHelper::getValue($result, 'Valute.USD.Value', 0);
        $data['eur'] = ArrayHelper::getValue($result, 'Valute.EUR.Value', 0);

        return $data;
    }
}
