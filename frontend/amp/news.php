<?php

/* @var $this yii\web\View */

/* @var $newsId integer */

use yii\helpers\Url;

if ($curl = curl_init()) {
    $agent = Yii::$app->request->userAgent;
    $curlUrl = Url::base(true) . '/api/v1/' . 'news/' . $newsId;
    curl_setopt($curl, CURLOPT_URL, $curlUrl);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_USERAGENT, $agent);
    $news = curl_exec($curl);
    $news = $news ? json_decode($news) : null;
    $countsTeaser = $news ? $news->countsTeaser : 0;
}
if ($curl = curl_init()) {
    $curlUrl = Url::base(true) . '/api/v1/' . 'teaser/amp';
    curl_setopt($curl, CURLOPT_URL, $curlUrl);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    $teasers = curl_exec($curl);
    $teasers = $teasers ? json_decode($teasers) : null;

    $ampBlockUp = array_slice($teasers, 0, 2);
    $blockLeft = array_slice($teasers, 2);

    // infinity
    $page = 0;
    $offset = 0;
    $arr = [
        [
            "image" => Url::base(true) . $teasers[0]->image,
            "title" => "Page " . $page,
            "url" => Url::base(true) . "/amp/news/$newsId"
        ],
    ];
    for ($i = 0; $i <= 10; $i++) {
        if ($offset > $countsTeaser) {
            $offset = -5;
        }
        $page++;
        $offset += 5;
        $arr[] =
            [
                "image" => Url::base(true) . $teasers[0]->image,
                "title" => "Page " . $page,
                "url" => Url::base(true) . "/amp/news/" . $newsId . "?page=" . $page . "&countsTeaser=" . $countsTeaser .
                    "&offset=" . $offset
            ];
    }
    $json = json_encode($arr);
}
?>

<div class="content">
    <div class="colum colum_left">
        <div class="cont_colum">
            <div class="colum_cont">
                <div class="smn_spy" data-vars-block-name="smi2_id_95796">
                    <amp-ad type="smi2"
                            width="auto"
                            height="330"
                            layout="fixed-height"
                            data-blockid="95796">
                    </amp-ad>
                </div>
            </div>

            <div class="colum_cont">
                <div class="smn_spy" data-vars-block-name="smn24_id_teaserBlockLeft">
                    <?= $this->render('_teaserLeft', ['teasers' => $blockLeft]); ?>
                    <amp-next-page>
                        <script type="application/json"><?= $json; ?></script>
                    </amp-next-page>
                </div>
            </div>
        </div>
    </div>


    <div class="colum colum_center">
        <div>
            <div class="smn_spy" data-vars-block-name="smn24_id_teaserAmpBlockUp">
                <?= $this->render('_teaserAmpBlockUp', ['teasers' => $ampBlockUp]); ?>
            </div>
        </div>
        <div class="center_img"
             on="tap:AMP.navigateTo(url='/amp/fullnews/<?= $news->id; ?>', target='_blank')"
             tabindex="0" role="button"
             style="background-image:url(<?= $news->fullImage; ?>)"
             id="goToFull">
            <div class="text_img">
                <p class="text_img_p"><?= $news->name; ?></p>
                <a class="button_img">ЧИТАТЬ ПОДРОБНЕЕ</a>
                <div>&nbsp;</div>
            </div>
            <div class="mask"></div>
        </div>

        <div class="cont_colum">
            <div class="smn_spy" data-vars-block-name="smn24_id_teaserBlockCenter">

            </div>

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


<!-- Переход на полную новость -->
<amp-analytics>
    <script type="application/json">
        {
            "requests": {
                "event": "//<?= Yii::$app->request->hostName; ?>/api/v1/fullnews/stat"
            },
            "triggers": {
                "anchorClicks": {
                    "on": "click",
                    "selector": "#goToFull",
                    "request": "event"
                }
            },
            "extraUrlParams": {
                "id": "<?= $newsId; ?>",
                "params": <?= json_encode(Yii::$app->request->queryParams); ?>
            },
            "transport": {
                "beacon": true,
                "xhrpost": false,
                "useBody": true,
                "image": false
            }
        }







    </script>
</amp-analytics>

<!-- Click on block -->
<amp-analytics>
    <script type="application/json">
        {
            "requests": {
                "event": "//<?= Yii::$app->request->hostName; ?>/api/v1/stat/target"
            },
            "triggers": {
                "anchorClicks": {
                    "on": "click",
                    "selector": ".smn_spy",
                    "request": "event"
                }
            },
            "extraUrlParams": {
                "id": "<?= $newsId; ?>",
                "params": <?= json_encode(Yii::$app->request->queryParams); ?>,
                "target": "${blockName}",
                "newsType": "4"
            },
            "transport": {
                "beacon": true,
                "xhrpost": false,
                "useBody": true,
                "image": false
            }
        }







    </script>
</amp-analytics>