<?php

namespace app\modules\panel\controllers;

use app\modules\panel\models\Company;
use app\modules\panel\models\Teaser;
use app\modules\panel\models\TeaserSearch;
use app\traits\AjaxValidationTrait;
use app\modules\common\actions\UploadAction;
use yii;
use yii\web\NotFoundHttpException;

/**
 * Company controller for the `panel` module
 */
class TeaserController extends BaseController
{
    use AjaxValidationTrait;

    /**
     * @var Teaser
     */
    public $modelClass = Teaser::class;

        public function actions()
    {
        return [
            'upload' => [
                'class' => UploadAction::class,
                'url' => Yii::getAlias('@webTeaserImages'),
                'path' => Yii::getAlias('@teaserImages'),
            ]
        ];
    }

    /**
     * Lists all Companies
     * @param int $company
     * @return mixed
     */
    public function actionIndex(int $company)
    {
        $searchModel = new TeaserSearch();
        $searchModel->setAttributes([
            'company' => $company
        ]);
        $companyModel = Company::findOne($company);
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'company' => $company,
            'companyModel' => $companyModel
        ]);
    }

    /**
     * Create company
     * @param int $company
     * @return mixed
     * @throws yii\base\ExitException
     */
    public function actionCreate(int $company)
    {
        $model = new $this->modelClass();

        if (Yii::$app->request->isPost) {
            $this->performAjaxValidation($model);

            if ($model->load(Yii::$app->request->post())) {
                if ($model->save()) {
                    return $this->redirect(yii\helpers\Url::to(['/panel/teaser', 'company' => $company]));
                }
            }
        }

        return $this->render('create', [
            'model' => $model,
            'company' => $company,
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
        $oldImage = $model->image;

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post())) {
                if ($model->validate()){
                    if ($oldImage != $model->image){
                        @unlink(Yii::getAlias('@webroot').$oldImage);
                    }
                    if ($model->save()) {
                        return $this->redirect(yii\helpers\Url::to(['/panel/teaser', 'company' => $model->company]));
                    }
                }
            }
        }

        return $this->render('update', [
            'model' => $model,
            'company' => $model->company
        ]);
    }

    /**
     * @param $id
     * @return mixed
     * @throws NotFoundHttpException
     */
    public function actionDelete($id)
    {
        if (($model = $this->modelClass::findOne($id)) !== null) {
            try {
                if ($model->delete()) {
                    return $this->redirect(yii\helpers\Url::to(['/panel/teaser', 'company' => $model->company]));
                }
            } catch (yii\db\StaleObjectException $e) {
                throw new $e;
            } catch (\Throwable $e) {
                throw new $e;
            }
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

}