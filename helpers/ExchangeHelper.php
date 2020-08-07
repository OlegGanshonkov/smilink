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

        if ($data === false || ($data['usd'] == 0 || $data['eur'] == 0)) {
            $data = self::getExchange();
            $cache->set(self::EXCHANGE, $data, 30 * 60);
        }
        return $data;
    }

    public static function getExchange()
    {
        $date = date('d/m/Y'); // Текущая дата
        $data = [];
        $url = 'https://www.cbr-xml-daily.ru/daily_json.js';
        $url = 'https://www.cbr.ru/scripts/XML_daily.asp?date_req=' . $date;
        $ch = curl_init();
        $timeout = 500;
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT_MS, $timeout);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT_MS, $timeout);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        $result = curl_exec($ch);
        //$result = json_decode($result, true);

        /*
        if (curl_exec($ch) === false) {
            echo 'Ошибка curl: ' . curl_error($ch);
        }
        */

        $pattern = "#<Valute ID=\"([^\"]+)[^>]+>[^>]+>([^<]+)[^>]+>[^>]+>[^>]+>[^>]+>[^>]+>[^>]+>([^<]+)[^>]+>[^>]+>([^<]+)#i";
        preg_match_all($pattern, $result, $out, PREG_SET_ORDER);
        $dollar = "";
        $euro = "";
        foreach($out as $cur)
        {
            if($cur[2] == 840) $dollar = round(str_replace(",",".",$cur[4]), 2);
            if($cur[2] == 978) $euro   = round(str_replace(",",".",$cur[4]), 2);
        }

        $data['usd'] = $dollar ? $dollar : 0;
        $data['eur'] = $euro ? $euro : 0;

        return $data;
    }
}
