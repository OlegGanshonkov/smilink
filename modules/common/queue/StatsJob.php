<?php

namespace app\modules\common\queue;

use app\components\helpers\LogHelper;
use app\traits\StatsTrait;
use yii\base\BaseObject;
use yii\queue\JobInterface;
use yii\queue\RetryableJobInterface;
use yii;

/**
 * Class StatsJob
 *
 * @package app\modules\common\queue
 */
class StatsJob extends BaseObject implements JobInterface, RetryableJobInterface
{
    /**
     * @var string
     */
    public $category, $action;

    /**
     * @var integer
     */
    public $timestamp;

    /**
     * @var yii\web\Request
     */
    public $request;

    /**
     * @var mixed
     */
    public $ip;

    /**
     * @var string
     */
    public $utmSource = null, $target = null, $partner = null;

    /**
     * @var StatsTrait
     */
    public $model;

    /**
     * @param \yii\queue\Queue $queue
     */
    public function execute($queue)
    {
        try {
            if (method_exists($this->model, 'insertStat')) {
                if (
                    !$this->model->insertStat(
                        $this->ip,
                        $this->request,
                        $this->timestamp,
                        $this->category,
                        $this->action,
                        $this->utmSource,
                        $this->target,
                        $this->partner,
                        true
                    )
                ) {
                    throw new \Exception(
                        'Stat has not created! err:'.$this->model->error, 500
                    );
                }
            } else {
                throw new \Exception(
                    'Method - insertStat, has not exist in model: ' . get_class($this->model), 500
                );
            }
        } catch (\Exception $exception) {
            LogHelper::setError(
                $exception
            );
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
        return $attempt < 2;
    }
}