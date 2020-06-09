<?php

namespace app\commands;

use app\modules\panel\models\News;
use app\modules\panel\models\Stats;
use app\modules\panel\models\StatsHistory;
use app\modules\panel\models\StatsUTMSource;
use yii\console\Controller;
use yii\db\Expression;
use yii\helpers\Console;
use yii;

/**
 * Class UpdateStatController
 *
 * @package app\commands\
 */
class UpdateStatController extends Controller
{
    /**
     * @var integer
     */
    public $runningProcess;

    /**
     * @var string
     */
    public $basePath;

    /**
     * @inheritdoc
     */
    public function init()
    {
        if ($this->basePath = Yii::$app->basePath) {
            $this->runningProcess = exec(
                "ps aux | grep -i 'php {$this->basePath}/yii update-stat/move-history' | grep -v grep | wc -l"
            );
        } else {
            throw new \Exception('unknown base path', 500);
        }
    }

    /**
     * @param int $countsProcess
     */
    public function actionIndex($countsProcess = 20)
    {
        if (!$this->runningProcess) {
            system("php {$this->basePath}/yii update-stat/move-history > /dev/null &");
        }
        for ($i = 1; $i <= $countsProcess; $i++) {
            system("php {$this->basePath}/yii update-stat/set-unique > /dev/null &");
        }
        Console::stdout("Запущен(о) $countsProcess процесс(a/ов)" . PHP_EOL);
    }

    /**
     * @param int $limit
     * @param string $interval
     * @return bool
     */
    public function actionSetUnique($limit = 1000, $interval = '- INTERVAL 0 DAY')
    {
        Yii::info('set-unique', 'stat');
        /**
         * Базовый запрос категорий
         * @return $this
         */
        $queryCategory = Stats::find()
            ->where(
                "DATE_FORMAT(FROM_UNIXTIME(`created_at`), '%Y-%m-%d') = (CURDATE() {$interval})"
            )->groupBy(
                'category'
            );

        /**
         * Основной процесс обновления
         */
        foreach ($queryCategory->all() as $category) {
            /** @var Stats $category */
            switch ($category->category) {
                case Stats::ITEM_CATEGORY_NEWS:
                    foreach (News::find()->all() as $news) {
                        $this->statUpdate($news->id, $category->category, $limit, $interval);
                    }
                    break;
                case Stats::ITEM_CATEGORY_FULL_NEWS:
                    foreach (News::find()->all() as $news) {
                        $this->statUpdate($news->id, $category->category, $limit, $interval);
                    }
                    break;
            }
        }
        return true;
    }

    /**
     * Перемещение стату в History
     *
     * @param string $interval
     * @throws \Exception
     */
    public function actionMoveHistory($interval = "- INTERVAL 1 DAY")
    {
        \Yii::info('move-history', 'stat');

        $transaction = Yii::$app->getDb()->beginTransaction();
        try {
            if ($this->actionSetUnique( false, $interval)) {
                $query =
                    Stats::find()->select([
                        'us' => new Expression('us'),
                        'item' => new Expression('item'),
                        'category'   => new Expression('category'),
                        'created_at' => new Expression('created_at'),
                        'c'  => new Expression('SUM(CASE WHEN c  = 1 THEN 1 ELSE 0 END)'),
                        'uc' => new Expression('SUM(CASE WHEN uc = 1 THEN 1 ELSE 0 END)'),
                        'v'  => new Expression('SUM(CASE WHEN v  = 1 THEN 1 ELSE 0 END)'),
                        'uv' => new Expression('SUM(CASE WHEN uv = 1 THEN 1 ELSE 0 END)'),
                    ])->where(
                        "DATE_FORMAT(FROM_UNIXTIME(`created_at`), '%Y-%m-%d') = CURDATE() {$interval}"
                    )->groupBy(
                        'item, us, category'
                    );

                foreach ($query->asArray()->all() as $item) {
                    if ($stats = new StatsHistory($item)) {
                        if (!$stats->save()) {
                            throw new Exception('Stats history has not saved!');
                        } else {
                            foreach (StatsUTMSource::find()->all() as $source) {
                                foreach (Stats::getCategoryName() as $key => $category) {
                                    if (isset($item['us'])) {
                                        Stats::deleteAll("
                                            DATE_FORMAT(FROM_UNIXTIME(`created_at`), '%Y-%m-%d') = CURDATE() {$interval}
                                            AND `item` = {$item['item']}
                                            AND `category` = '{$key}'
                                            AND `us` = {$source->name}
                                        ");
                                    }
                                }
                            }
                            foreach (Stats::getCategoryName() as $key => $category) {
                                Stats::deleteAll("
                                    DATE_FORMAT(FROM_UNIXTIME(`created_at`), '%Y-%m-%d') = CURDATE() {$interval}
                                    AND `item` = {$item['item']}
                                    AND `category` = '{$key}'
                                ");
                            }
                        }
                    }
                }
                $transaction->commit();
            }
        } catch (\Exception $exception) {
            $transaction->rollBack();
            Yii::error(
                $exception->getMessage(), __METHOD__
            );
            throw new \Exception(
                $exception->getMessage(), $exception->getCode()
            );
        }

    }

    /**
     * Основной процесс обновления статистики
     * @param $item
     * @param $category
     * @param $limit
     * @param $interval
     * @return bool
     */
    public function statUpdate($item, $category, $limit, $interval)
    {
        if ($this->setUView($item, $category, $limit, $interval, true, false)) {
            return $this->setUClick($item, $category, $limit, $interval, false, true);
        }
    }

    /**
     * Базовый запрос статистики
     * @param $item
     * @param $category
     * @param $limit
     * @param $interval
     * @param bool $v
     * @param bool $c
     * @return $this
     */
    public function baseStatQuery($item, $category, $limit, $interval, $v = false, $c = false)
    {
        $stat =
            Stats::find()
                ->where(
                    "DATE_FORMAT(FROM_UNIXTIME(`created_at`), '%Y-%m-%d') = (CURDATE() {$interval})"
                )->groupBy(
                    'ua, ip'
                );
        if ($v) {
            $stat
                ->andWhere(
                    compact('item')
                )->andWhere(
                    compact('category')
                )->andWhere(
                    compact('v')
                )->orderBy(
                    "uv ASC"
                );
        }
        if ($c) {
            $stat
                ->andWhere(
                    compact('item')
                )->andWhere(
                    compact('category')
                )->andWhere(
                    compact('c')
                )->orderBy(
                    "uc ASC"
                );
        }
        if ($limit) {
            $stat->limit($limit);
        }
        return $stat;
    }

    /**
     * @param $item
     * @param $category
     * @param $limit
     * @param $interval
     * @param $v
     * @param $c
     * @param bool $uc
     * @return bool
     */
    public function setUClick($item, $category, $limit, $interval, $v, $c, $uc = true)
    {
        /**
         * Обновление уникальных просмотров
         * @var Stats $item
         */
        foreach ($this->baseStatQuery($item, $category, $limit, $interval, $v, $c)->all() as $item) {
            if ($item->uc)
                return true;
            if ($item->c) {
                $item->updateAttributes(compact('uc'));
            }
        }
        return true;
    }

    /**
     * @param $item
     * @param $category
     * @param $limit
     * @param $interval
     * @param $v
     * @param $c
     * @param $uv
     * @return bool
     */
    public function setUView($item, $category, $limit, $interval, $v, $c, $uv = true)
    {
        /**
         * Обновление уникальных кликов
         * @var Stats $item
         */
        foreach ($this->baseStatQuery($item, $category, $limit, $interval, $v, $c)->all() as $item) {
            if ($item->uv) {
                return true;
            }
            if ($item->v) {
                $item->updateAttributes(compact('uv'));
            }
        }
        return true;
    }
}