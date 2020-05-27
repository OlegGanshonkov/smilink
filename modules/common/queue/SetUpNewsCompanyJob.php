<?php

namespace app\modules\common\queue;

use app\modules\panel\models\News;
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
class SetUpNewsCompanyJob extends BaseObject implements JobInterface, RetryableJobInterface
{
    /**
     * @var integer
     */
    public $limit;

    /**
     * @var integer
     */
    public $company;

    /**
     * @var array
     */
    protected $ord = [
        'id' => SORT_DESC
    ];

    /**
     * @inheritdoc
     */
    public function init()
    {
        if (!$this->limit) {
            $this->limit = Yii::$app->params['news_rssCompany'];
        }
    }

    /**
     * @param \yii\queue\Queue $queue
     */
    public function execute($queue)
    {
        $transaction = Yii::$app->getDb()->beginTransaction();
        try {
            foreach (News::find()->limit($this->limit)->orderBy($this->ord)->all() as $news) {
                $companyRelation = new NewsCompanyRelation();
                $companyRelation->setAttributes([
                    'company' => $this->company,
                    'news' => $news->id,
                ]);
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