<?php

/* @var $this \yii\web\View */

/* @var $content string */

use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use app\helpers\ExchangeHelper;

$exchange = ExchangeHelper::exchangeRates();
$currentDate = \Yii::$app->formatter->asDate(time(), 'php:d M Y');
?>
<div class="headWrap">
    <div class="content_top">
        <div class="head">
            <div id="logo">
                <a href="/amp" target="_blank">
                    <amp-img src="/images/smn24.svg" alt="Logo" width="143" height="60"></amp-img>
                </a>
            </div>
            <div id="mobile_menu">
                <img on="tap:AMP.setState({mobileMenuOpened: 'hide', mobileMenuOpened2: 'show'})"
                     class="openMobileMenu" [class]="mobileMenuOpened" src="/images/menu-icon.png"/>
                <img on="tap:AMP.setState({mobileMenuOpened: 'show', mobileMenuOpened2: 'hide'})"
                     class="closeMobileMenu" [class]="mobileMenuOpened2" src="/images/menu-close-icon.png"/>
            </div>
            <ul class="top_ul ul_menu">
                <li class="ittem li-0"><a href="/category/1" target="_blank"><span class="red_text">#</span>ОБЩЕСТВО
                    </a></li>
                <li class="ittem li-1"><a href="/category/2" target="_blank"><span class="red_text">#</span>В
                        МИРЕ
                    </a></li>
                <li class="ittem li-2"><a href="/category/3" target="_blank"><span class="red_text">#</span>ПОЛИТИКА
                    </a></li>
                <li class="ittem li-3"><a href="/category/4" target="_blank"><span class="red_text">#</span>ШОУ-БИЗНЕС
                    </a></li>
                <li class="ittem li-4"><a href="/category/5" target="_blank"><span class="red_text">#</span>ЗДОРОВЬЕ
                    </a></li>
            </ul>
            <ul class="top_ul ul_currency">
                <li class="ittem li-1"><span class="red_text bold">USD</span> <span
                        id="usd"><?= ArrayHelper::getValue($exchange, 'usd'); ?></span></li>
                <li class="ittem li-2"><span class="red_text bold">EUR</span> <span
                        id="eur"><?= ArrayHelper::getValue($exchange, 'eur'); ?></span></li>
            </ul>
            <span class="date date-0"><?= $currentDate; ?></span>
        </div>
        <ul id="mobileMenuUl" [class]="mobileMenuOpened2">
            <li class="ittem li-0"><a href="/category/1" target="_blank"><span class="red_text">#</span>ОБЩЕСТВО
                </a></li>
            <li class="ittem li-1"><a href="/category/2" target="_blank"><span class="red_text">#</span>В
                    МИРЕ
                </a></li>
            <li class="ittem li-2"><a href="/category/3" target="_blank"><span class="red_text">#</span>ПОЛИТИКА
                </a></li>
            <li class="ittem li-3"><a href="/category/4" target="_blank"><span class="red_text">#</span>ШОУ-БИЗНЕС
                </a></li>
            <li class="ittem li-4"><a href="/category/5" target="_blank"><span class="red_text">#</span>ЗДОРОВЬЕ
                </a></li>
        </ul>

    </div>
</div>