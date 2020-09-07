<?php

namespace app\controllers;

use app\modules\panel\models\NewsCompanyRelation;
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
    const PAGE_SIZE = 30;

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
            'query' => NewsCompanyRelation::find()->byRssCompany($rss),
            'pagination' => [
                'pageSize' => self::PAGE_SIZE
            ],
            'sort' => [
                'defaultOrder' => [
                    'news' => SORT_DESC
                ]
            ]
        ]);

        $response = Yii::$app->getResponse();
        $headers = $response->getHeaders();

        $headers->set('Content-Type', 'application/rss+xml; charset=utf-8');

        if ($dataProvider->getCount()) {
            $content = RssView::widget([
                'dataProvider' => $dataProvider,
                'channel' => [
                    'title' => Yii::$app->params['project']['name'],
                    'link' => Url::toRoute('/', true),
                    'description' => 'Новости ',
                    'language' => Yii::$app->language,
                ],
                'items' => [
                    'title' => function ($model, $widget, \Zelenin\Feed $feed) {
                        /** @var NewsCompanyRelation $model */
                        $feed->addItemEnclosure(
                            Url::to($model->newsItem->getThumbUploadUrl('image', 'default'), true),
                            $this->getFileSize($model->newsItem),
                            $this->getFileExtension($model->newsItem)
                        );
                        return $model->newsItem->name;
                    },
                    'yandex:full-text' => function ($model) {
                        /** @var NewsCompanyRelation $model */
                        $content = StringHelper::truncateWords($model->newsItem->content, true);
                        $content = str_replace( '[teaser]', '', $content);
                        return $content;
                    },
                    'description' => function ($model) {
                        /** @var NewsCompanyRelation $model */
                        $content = StringHelper::truncateWords($model->newsItem->content, 50);
                        $content = str_replace( '[teaser]', '', $content);
                        return $content;
                    },
                    'link' => function ($model) {
                        /** @var NewsCompanyRelation $model */
                        return Url::toRoute([implode('/', ['fullnews', $model->newsItem->id])], true);
                    },
                    'category' => function ($model) {
                        /** @var NewsCompanyRelation $model */
                        if (isset($model->newsItem->categories)) {
                            return $model->newsItem->categories->name;
                        }
                    },
                    'pubDate' => function ($model) {
                        /** @var NewsCompanyRelation $model */
                        return \DateTime::createFromFormat(
                            'Y-m-d H:i:s', date('Y-m-d H:i:s', $model->newsItem->created_at)
                        )->format(DATE_RSS);
                    }
                ],

            ]);
            $response->content = str_replace(
                ['<item>'], ['<item turbo="true">'], $content
            ); // Вынужденный костыль

        } else {
            throw new NotFoundHttpException('Страница не найдена', 404);
        }
    }

    /**
     * @param News $model
     * @return int
     */
    public function getFileSize($model)
    {
        return filesize(
            implode('', [
                Yii::getAlias('@webroot'), $model->getThumbUploadUrl('image', 'default')
            ])
        );
    }

    /**
     * @param News $model
     * @return mixed
     */
    public function getFileExtension($model)
    {
        return mime_content_type(
            implode('', [
                Yii::getAlias('@webroot'), $model->getThumbUploadUrl('image', 'default')
            ])
        );
    }
}
