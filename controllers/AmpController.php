<?php

namespace app\controllers;

use app\modules\panel\models\News;
use app\modules\panel\models\Stats;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;

class AmpController extends Controller
{
    public $layout = 'amp';

    /**
     * @var null|integer
     */
    public $newsId = null;

    public function getViewPath()
    {
        return Yii::getAlias('@app/frontend/amp');
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionNews($newsId)
    {
        $this->layout = 'ampEmpty';
        $this->newsId=$newsId;
        return $this->render('news',compact('newsId'));
    }

    public function actionFullnews($newsId)
    {
        $this->layout = 'ampEmpty';
        $this->newsId=$newsId;
        return $this->render('fullnews',compact('newsId'));
    }

}
