<?php

namespace app\modules\common\queue;

use app\modules\panel\models\SiteMap;
use samdark\sitemap\Sitemap as Map;
use yii\base\BaseObject;
use yii\queue\JobInterface;
use yii\queue\RetryableJobInterface;
use yii;
use yii\helpers\Url;

/**
 * Class UpdateSiteMapJob
 *
 * @package app\modules\common\queue
 */
class UpdateSiteMapJob extends BaseObject implements JobInterface, RetryableJobInterface
{
    /**
     * @var string
     */
    public $atAttribute = 'url';

    /**
     * @var string
     */
    public $hostInfo;

    /**
     * @var string
     */
    public $group;

    /**
     * @param \yii\queue\Queue $queue
     */
    public function execute($queue)
    {
        try {
            // create sitemap
            $sitemap = new Map(Yii::$app->basePath . '/web/sitemap.xml');

            foreach (SiteMap::find()->all() as $item) {
                /**
                 * @var yii\base\Model $class
                 */
                list($class, $id, $priority, $changefreq) = [
                    $item->class, $item->item, $item->priority, $item->changefreq
                ];
                if ($model = $class::find()->where(compact('id'))->one()) {
                    $sitemap->addItem(
                        implode('/', [$this->hostInfo, $this->group, $model->id]),
                        $item->updated_at,
                        $changefreq,
                        $priority
                    );
                } else {
                    $item->delete();
                }
            }
            $sitemap->write();
        } catch (\Exception $exception) {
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