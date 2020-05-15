<?php

namespace app\controllers;

use app\modules\panel\models\News;
use app\modules\panel\models\NewsCategory;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;

class NewsController extends Controller
{
    /**
     * @var string
     */
    public $defaultAction = '';

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * @param $category
     * @param string $url
     * @return string
     * @throws NotFoundHttpException
     */
    public function actionIndex($category, $url = '')
    {
        if ($url) {
            if ($news = News::find()->byUrl($url)->one()) {
                if (isset($news->categories) && $news->categories->url === $category) {
                    return
                        $this->render('index', compact(
                            'news'
                        ));
                }
            }
        } else {
            if ($category = NewsCategory::find()->byUrl($category)->one()) {
                return
                    $this->render('category', compact(
                        'news'
                    ));
            }
        }
        throw
            new NotFoundHttpException('Страница не найдена', 404);
    }
}
