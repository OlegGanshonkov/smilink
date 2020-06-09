<?php

/* @var $this \yii\web\View */

/* @var $content string */

use yii\helpers\ArrayHelper;
use yii\helpers\Url;

?>
<div>
    <div class="footer">
        <div>Сетевое издание smn24.com</div>
        <div>Размещение рекламы: <a href="mailto:smn24com@gmail.com">smn24com@gmail.com</a></div>
        <div>Обратная связь: <a href="mailto:smn24com@gmail.com">smn24com@gmail.com</a></div>
        <div>© SMN24.COM 2020</div>
        <div style="padding-top:10px;">
            <amp-analytics id="analytics_liveinternet">
                <script type="application/json">{
                        "requests": {
                            "pageview": "https://counter.yadro.ru/hit?u${ampdocUrl};r${documentReferrer};s${screenWidth}*${screenHeight}*32;h${title};${random}"
                        },
                        "triggers": {
                            "track pageview": {
                                "on": "visible",
                                "request": "pageview"
                            }
                        }
                    }</script></amp-analytics>

        </div>
    </div>
</div>