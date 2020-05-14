<?php

namespace app\modules\panel\controllers;

use app\modules\panel\models\Company;
use app\modules\panel\models\CompanyCategory;
use app\modules\panel\models\CompanyCategorySearch;
use app\modules\panel\models\CompanySearch;
use app\traits\AjaxValidationTrait;
use app\traits\ModelTrait;
use Yii;

/**
 * CompanyCategory controller for the `panel` module
 */
class CompanyCategoryController extends BaseController
{
    use AjaxValidationTrait;

    /**
     * @var CompanyCategory
     */
    public $modelClass = CompanyCategory::class;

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
        $model = new CompanyCategory();
        $this->performAjaxValidation($model);

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post())) {
                if ($model->save()) {
                    return $this->redirect(['/panel/company/create']);
                }
            }
        }

        $searchModel = new CompanyCategorySearch();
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
        $model = CompanyCategory::findOne($id);
        $this->performAjaxValidation($model);

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post())) {
                if ($model->save()) {
                    return $this->redirect(['/panel/company-category']);
                }
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }


}