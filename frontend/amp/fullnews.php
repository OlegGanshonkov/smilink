<?php

/* @var $this yii\web\View */

/* @var $newsId integer */

use yii\helpers\Url;

if ($curl = curl_init()) {
    $agent = Yii::$app->request->userAgent;
    $curlUrl = Url::base(true) . '/api/v1/' . 'fullnews/' . $newsId;
    curl_setopt($curl, CURLOPT_URL, $curlUrl);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_USERAGENT, $agent);
    $news = curl_exec($curl);
    $news = $news ? json_decode($news) : null;
}
if ($curl = curl_init()) {
    $curlUrl = Url::base(true) . '/api/v1/' . 'teaser';
    curl_setopt($curl, CURLOPT_URL, $curlUrl);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    $teasers = curl_exec($curl);
    $teasers = $teasers ? json_decode($teasers) : null;
}
?>

<div class="content">
    <div class="colum colum_left">
        <div class="cont_colum">
            <?= $this->render('_teaserLeft', ['teasers' => $teasers->{1}]); ?>

            <div class="colum_cont">
                <amp-ad type="smi2"
                        width="auto"
                        height="330"
                        layout="fixed-height"
                        data-blockid="95796">
                </amp-ad>
            </div>
        </div>
    </div>

    <div class="colum colum_center">
        <div class="center_img"
             style="background-image:url(<?= $news->fullImage; ?>)">
            <div class="text_img">
                <p class="text_img_p"><?= $news->name; ?></p>
            </div>
            <div class="mask"></div>
        </div>

        <div class="cont_colum">
            <div style="margin-bottom: 15px;">
                <!-- EXT Code -->
            </div>

            <div class="colum_cont">
                <ul id="content_container" class="ul_center_colum">
                    <li>
                        <?= $news->content; ?>
                    </li>
                </ul>
                <div>&nbsp;</div>
            </div>
            <?= $this->render('_teaserCenter', ['teasers' => $teasers->{2}]); ?>

            <!-- EXT Code -->
        </div>
    </div>
    <div class="colum colum_right">

        <div class="cont_colum">
            <!-- EXT Code -->
        </div>

    </div>
    <div class="full_center">

    </div>
</div>
</div>
