<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

if ($curl = curl_init()) {
    $curlUrl = Url::base(true) . '/api/v1/' . 'news';
    curl_setopt($curl, CURLOPT_URL, $curlUrl);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    $news = curl_exec($curl);
    $news = $news ? json_decode($news) : null;
}
?>
<?php /*
<amp-script width="200" height="50" script="hello-world">
    <button>Hello amp-script!</button>
</amp-script>

<!-- Also add [target="amp-script"] to the <script> element. -->
<script id="hello-world" type="text/plain" target="amp-script">
        console.log('START');
</script>
 */ ?>
<div class="content">
    <?php if ($news): ?>
        <?php foreach ($news->news->{1} as $key => $item): ?>
            <div class="item item_<?= $key + 1; ?> goToNews"
                 on="tap:AMP.navigateTo(url='/amp/news/<?= $item->id; ?>', target='_blank')"
                 tabindex="<?= $key; ?>" role="button"
                 data-vars-news-id="<?= $item->id; ?>">
                <div class="center_img"
                     style="background-image:url(<?= $key == 0 ? $item->fullImage : $item->middleImage; ?>)">
                    <div class="text_img">
                        <span class="titl_cat"><?= $item->category; ?></span>
                        <?php if ($key == 0): ?>
                            <p class="text_img_p">
                                <span><?= $item->name; ?></span>
                                <span class="data"><?= $item->date; ?></span>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if ($key > 0): ?>
                    <div class="title_item">
                        <h4><?= $item->name; ?></h4>
                        <span class="data"><?= $item->date; ?></span>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>


        <div class="content">
            <div class="colum colum_center">
                <h2 class="title_colum_center">последние новости</h2>
                <?php foreach ($news->news->{2} as $key => $item): ?>
                    <div class="item goToNews"
                         on="tap:AMP.navigateTo(url='/amp/news/<?= $item->id; ?>', target='_blank')"
                         tabindex="<?= $key; ?>" role="button"
                         data-vars-news-id="<?= $item->id; ?>">
                        <div class="center_img" style="background-image:url(<?= $item->middleImage; ?>)">
                            <div class="text_img">
                                <span class="titl_cat"><?= $item->category; ?></span>
                            </div>
                        </div>
                        <div class="title_item">
                            <h4><?= $item->name; ?></h4>
                            <span class="data"><?= $item->date; ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="colum colum_right">
                <div class="cont_colum">
                    <h2>самое читаемое</h2>
                    <div class="colum_cont">
                        <ul class="ul_right_colum">
                            <?php foreach ($news->news->{3} as $key => $item): ?>
                                <li on="tap:AMP.navigateTo(url='/amp/news/<?= $item->id; ?>', target='_blank')"
                                    tabindex="<?= $key; ?>" role="button" class="goToNews"
                                    data-vars-news-id="<?= $item->id; ?>">
                                    <amp-img src="<?= $item->smallImage; ?>" alt="Welcome" width="90" height="61"
                                             class="li_right_img"></amp-img>
                                    <p class="text_li_r">
                                        <span><?= $item->category; ?></span>
                                        <?= $item->name; ?>
                                    </p>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="content bottom_content">
            <?php foreach ($news->news->{4} as $key => $item): ?>
                <div class="item item_<?= $key + 1; ?> goToNews"
                     on="tap:AMP.navigateTo(url='/amp/news/<?= $item->id; ?>', target='_blank')"
                     tabindex="<?= $key; ?>" role="button"
                     data-vars-news-id="<?= $item->id; ?>">
                    <div class="center_img" style="background-image:url(<?= $item->middleImage; ?>)">
                        <div class="text_img">
                            <span class="titl_cat"><?= $item->category; ?></span>
                        </div>
                    </div>
                    <div class="title_item">
                        <h4><?= $item->name; ?></h4>
                        <span class="data"><?= $item->date; ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>
</div>

<!-- Переход на превью -->
<amp-analytics>
    <script type="application/json">
        {
            "requests": {
                "event": "//<?= Yii::$app->request->hostName; ?>/api/v1/news/stat"
            },
            "triggers": {
                "anchorClicks": {
                    "on": "click",
                    "selector": ".goToNews",
                    "request": "event"
                }
            },
            "extraUrlParams": {
                "id": "${newsId}",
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