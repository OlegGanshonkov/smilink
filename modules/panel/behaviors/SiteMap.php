<?php

namespace app\modules\panel\behaviors;

use app\modules\common\queue\UpdateSiteMapJob;
use yii;
use yii\base\Behavior;
use yii\db\ActiveRecord;
use app\modules\panel\models\SiteMap as SiteMapModel;

/**
 * Class SiteMap
 *
 * @package app\modules\panel\behaviors
 */
class SiteMap extends Behavior
{
    /**
     * @var
     */
    public $atAttribute = 'url';

    /**
     * @var
     */
    public $group;

    /**
     * @inheritdoc
     */
    public function init()
    {
        if (empty($this->group)) {
            throw new \Exception(
                "Не указано или неверное свойство group,
                 передайте корректное значение в group", 500
            );
        }
    }

    /**
     * @return array
     */
    public function events()
    {
        return [
            ActiveRecord::EVENT_AFTER_INSERT => 'insertSiteMap',
            ActiveRecord::EVENT_AFTER_UPDATE => 'updateSiteMap'
        ];
    }

    /**
     * Инсертим запись для карты сайта
     *
     * @param $event
     * @param bool $siteMap
     * @throws \Exception
     */
    public function insertSiteMap($event, $siteMap = false) {
        if (isset($event->sender->{$this->atAttribute})) {
            list($priority, $changefreq, $item, $class) = [
                isset($event->sender->smPriority)
                    ? $event->sender->smPriority : SiteMapModel::PRIORITY,
                isset($event->sender->smChangefreq)
                    ? $event->sender->smChangefreq : SiteMapModel::CHANGEFREQ,
                $event->sender->id,
                get_class($event->sender),
            ];
            if (!$siteMap) {
                $siteMap = new SiteMapModel();
            }
            $siteMap->setAttributes(compact(
                'priority', 'class', 'changefreq', 'item'
            ));
            if (!$siteMap->save()) {
                throw new \Exception('Не удалось созать/обновить карту сайта');
            } else {
                Yii::$app->queue->push(
                    new UpdateSiteMapJob([
                        'atAttribute' => $this->atAttribute,
                        'hostInfo' => Yii::$app->request->hostInfo,
                        'group' => $this->group
                    ])
                );
            }
        } else {
            throw new \Exception(
                "Не указано или неверное свойство ссылки: {$this->atAttribute},
                 передайте корректное значение в atAttribute", 500
            );
        }
    }

    /**
     * Апдейтим записи карты сайта
     *
     * @param $event
     * @throws \Exception
     */
    public function updateSiteMap($event) {
        if (isset($event->sender->{$this->atAttribute})) {
            list($class, $item) = [
                get_class($event->sender), $event->sender->id,
            ];
            if ($siteMap = SiteMapModel::find()->oneItem($class, $item)) {
                return $this->insertSiteMap($event, $siteMap);
            } else {
                return $this->insertSiteMap($event);
            }
        } else {
            throw new \Exception(
                "Не указано или неверное свойство ссылки: {$this->atAttribute},
                 передайте корректное значение в atAttribute", 500
            );
        }
    }
}