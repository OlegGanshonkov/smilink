<?php

namespace app\modules\panel\controllers;

use app\modules\panel\models\Company;
use app\modules\panel\models\TeaserCategory;
use app\modules\panel\models\TeaserCategorySearch;
use app\modules\panel\models\CompanySearch;
use app\traits\AjaxValidationTrait;
use app\traits\ModelTrait;
use Yii;

/**
 * CompanyCategory controller for the `panel` module
 */
class TeaserCategoryController extends BaseController
{
    use AjaxValidationTrait;

    /**
     * @var TeaserCategory
     */
    public $modelClass = TeaserCategory::class;

    /**
     * @return array
     */
    public function actions()
    {
        return [
            'delete' => [
                'class' => \app\modules\common\actions\DeleteAction::class
            ]
        ];
    }

    /**
     * Create company category
     * @return mixed
     * @throws \yii\base\ExitException
     */
    public function actionIndex()
    {
        $model = new $this->modelClass();
        $this->performAjaxValidation($model);

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post())) {
                if ($model->save()) {
                    return $this->redirect(['/panel/teaser-category']);
                }
            }
        }

        $searchModel = new TeaserCategorySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'model' => $model,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * @param integer $id
     * @return string|\yii\web\Response
     * @throws \yii\base\ExitException
     */
    public function actionUpdate($id)
    {
        $model = $this->modelClass::findOne($id);
        $this->performAjaxValidation($model);

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post())) {
                if ($model->save()) {
                    return $this->redirect(['/panel/teaser-category']);
                }
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }


}