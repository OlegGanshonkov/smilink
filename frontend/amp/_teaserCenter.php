<?php

/* @var $this yii\web\View */

/* @var $teasers array */

use yii\helpers\Url;

?>

<h2 class="teaserBlockCenter">ЧИТАЮТ СЕЙЧАС</h2>
<div id="teaserBlockCenter" class="row">
    <?php foreach ($teasers as $key => $item): ?>
        <div class="teaser col-md-4">
            <a href="<?= $item->url; ?>" target="_blank">
                <div class="image">
                    <amp-img src="<?= $item->image; ?>" alt="teaser" width="100" height="75"></amp-img>
                </div>
                <p class="col-md-8 col-xs-8"><?= $item->name; ?></p>
            </a>
        </div>
        <div class="endItem"></div>
    <?php endforeach; ?>
</div>
<div class="bottomBlockCenter"></div>