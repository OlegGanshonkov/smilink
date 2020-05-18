<?php

namespace app\controllers;

use app\modules\panel\models\News;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\StringHelper;
use yii\helpers\Url;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use Zelenin\yii\extensions\Rss\RssView;

/**
 * Class RssController
 *
 * @package app\controllers
 */
class RssController extends Controller
{
    /**
     * Counts news item
     */
    const PAGE_SIZE = 10;
    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ]
        ];
    }

    /**
     * @param $rss
     * @throws NotFoundHttpException
     */
    public function actionIndex($rss)
    {
        $dataProvider = new ActiveDataProvider([
            'query' => News::find()->byRssCompany($rss)
                ->orderBy(['created_at' => SORT_DESC]),
            'pagination' => [
                'pageSize' => self::PAGE_SIZE
            ],
        ]);

        $response = Yii::$app->getResponse();
        $headers = $response->getHeaders();

        $headers->set('Content-Type', 'application/rss+xml; charset=utf-8');

        if ($dataProvider->getCount()) {
            $response->content = RssView::widget([
                'dataProvider' => $dataProvider,
                'channel' => [
                    'title' => Yii::$app->params['project']['name'],
                    'link' => Url::toRoute('/', true),
                    'description' => 'Новости ',
                    'language' => Yii::$app->language
                ],
                'items' => [
                    'title' => function ($model, $widget, \Zelenin\Feed $feed) {
                        /** @var News $model */
                        $feed->addItemEnclosure(
                            Url::to($model->getThumbUploadUrl('image', 'default'), true),
                            $this->getFileSize($model),
                            $this->getFileExtension($model)
                        );
                        return $model->name;
                    },
                    'yandex:full-text' => function ($model) {
                        /** @var News $model */
                        return StringHelper::truncateWords($model->content, true);
                    },
                    'description' => function ($model) {
                        /** @var News $model */
                        return StringHelper::truncateWords($model->content, 50);
                    },
                    'link' => function ($model) {
                        /** @var News $model */
                        return Url::toRoute(["news/{$model->url}"], true);
                    },
                    'category' => function ($model) {
                        /** @var News $model */
                        if (isset($model->categories)) {
                            return $model->categories->name;
                        }
                    },
                    'pubDate' => function ($model) {
                        /** @var News $model */
                        return \DateTime::createFromFormat(
                            'Y-m-d H:i:s', date('Y-m-d H:i:s', $model->created_at)
                        )->format(DATE_RSS);
                    },
                ]
            ]);

        } else {
            throw new NotFoundHttpException('Страница не найдена', 404);
        }
    }

    /**
     * @param $model
     * @return int
     */
    public function getFileSize($model)
    {
        return filesize(
            implode('', [Yii::getAlias('@webroot'), $model->getThumbUploadUrl('image', 'default')])
        );
    }

    /**
     * @param $model
     * @return mixed
     */
    public function getFileExtension($model)
    {
        return mime_content_type(
            implode('', [Yii::getAlias('@webroot'), $model->getThumbUploadUrl('image', 'default')])
        );
    }
}
