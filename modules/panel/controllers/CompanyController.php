<?php

namespace app\modules\panel\controllers;

use app\modules\panel\models\Company;
use app\modules\panel\models\CompanyCategory;
use app\modules\panel\models\CompanySearch;
use app\traits\AjaxValidationTrait;
use yii;

/**
 * Company controller for the `panel` module
 */
class CompanyController extends BaseController
{
    use AjaxValidationTrait;

    /**
     * @var Company
     */
    public $modelClass = Company::class;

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
     * Lists all Companies
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new CompanySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Create company
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new $this->modelClass();

        if (Yii::$app->request->isPost) {
            $this->performAjaxValidation($model);

            if ($model->load(Yii::$app->request->post())) {
                if ($model->save()) {
                    return $this->redirect(['/panel/company']);
                } else {
                    print_r($model->getErrors());
                    die;
                }
            }
        }

        return $this->render('create', [
            'model' => $model,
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
                    return $this->redirect(['/panel/company']);
                }
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

}