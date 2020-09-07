<?php

namespace app\modules\common\queue;

use app\modules\panel\models\NewsCompanyRelation;
use yii\base\BaseObject;
use yii\helpers\Html;
use yii\queue\JobInterface;
use yii\queue\RetryableJobInterface;
use yii;

/**
 * Class CompanyRelationJob
 *
 * @package app\modules\common\queue
 */
class CompanyRelationJob extends BaseObject implements JobInterface, RetryableJobInterface
{
    /**
     * @var \app\modules\panel\models\News
     */
    public $news;

    /**
     * @var array
     */
    public $listCompany;

    /**
     * @param \yii\queue\Queue $queue
     */
    public function execute($queue)
    {
        $transaction = Yii::$app->getDb()->beginTransaction();
        /**
         * @var NewsCompanyRelation $companyRelation
         */
        list($news) = [
            $this->news->id,
        ];
        try {
            if (NewsCompanyRelation::findOne(compact('news'))){
                NewsCompanyRelation::deleteAll(
                    compact('news')
                );
            }
            foreach ($this->listCompany as $company) {
                $companyRelation = new NewsCompanyRelation();
                $companyRelation->setAttributes(compact(
                    'news', 'company'
                ));
                if (!$companyRelation->save()) {
                    throw new \Exception(
                        'Не удалось создать связь rss ленты: ' . Html::errorSummary($companyRelation), 500
                    );
                }
            }
            $transaction->commit();
        } catch (\Exception $exception) {
            $transaction->rollBack();
            throw new
                \RuntimeException($exception->getMessage(), $exception->getCode());
        }

    }

    /**
     * @inheritdoc
     */
    public function getTtr()
    {
        return 1 * 60;
    }

    /**
     * @inheritdoc
     */
    public function canRetry($attempt, $error)
    {
        return $error instanceof \RuntimeException;
    }
}