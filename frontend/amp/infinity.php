<?php

/* @var $this yii\web\View */

/* @var $newsId integer */
/* @var $teasers array */

use yii\helpers\Url;

?>

<div class="content" style="padding-top: 0px; padding-bottom: 0px; ">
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
</div>