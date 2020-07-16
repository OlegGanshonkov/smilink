<?php

/* @var $this yii\web\View */

/* @var $newsId integer */

use yii\helpers\Url;

if ($curl = curl_init()) {
    $offset = Yii::$app->request->get('offset');
    $curlUrl = Url::base(true) . '/api/v1/' . 'teaser/amp' . '?offset=' . $offset;
    curl_setopt($curl, CURLOPT_URL, $curlUrl);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    $teasers = curl_exec($curl);
    $teasers = $teasers ? json_decode($teasers) : null;
}
?>

<div id="teaserBlockLeft">
    <?php foreach ($teasers as $key => $item): ?>
        <div class="teaser">
            <a href="<?= $item->url; ?>" target="_blank">
                <div class="image col-md-4 col-xs-4">
                    <amp-img src="<?= $item->image; ?>" alt="teaser" width="100" height="75"></amp-img>
                </div>
                <p class="col-md-8 col-xs-8"><?= $item->name; ?></p>
            </a>
            <div class="endItem"></div>
        </div>
    <?php endforeach; ?>
</div>
