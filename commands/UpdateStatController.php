<?php

namespace app\commands;

use app\modules\panel\models\News;
use app\modules\panel\models\Stats;
use app\modules\panel\models\StatsSearch;
use app\modules\panel\models\Teaser;
use SebastianBergmann\CodeCoverage\Report\PHP;
use yii\caching\TagDependency;
use yii\console\Controller;
use yii\db\Expression;
use yii\helpers\Html;
use yii\helpers\Console;
use yii;
use yii\helpers\ArrayHelper;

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

        $countsProcess++;
        system("php {$this->basePath}/yii update-stat/set-item-stat > /dev/null &");

        Console::stdout("Запущен(о) $countsProcess процесс(a/ов)" . PHP_EOL);
    }

    /**
     * Перемещение статы в History
     *
     * @param string $interval
     * @throws \Exception
     */
    public function actionMoveHistory($interval = "- INTERVAL 1 DAY")
    {
        $transaction = Yii::$app->get('statsDb')->beginTransaction();
        try {
            if ($this->actionSetUnique(false, $interval)) {
                // Для надежности
                if ($this->actionSetUnique(false, '- INTERVAL 2 DAY')) {
                    $query =
                        (new StatsSearch)->search(false, true)->andWhere([
                            "AND",
                            ['history' => false],
                            "DATE_FORMAT(FROM_UNIXTIME(`created_at`), '%Y-%m-%d') = CURDATE() {$interval}"
                        ]);
                    foreach ($query->asArray()->all() as $item) {
                        if ($stats = new Stats($item)) {
                            $stats->setScenario(
                                Stats::SCENARIO_HISTORY
                            );
                            $stats->detachBehavior(
                                'timestamp'
                            );
                            if (!$stats->save()) {
                                throw new \Exception(
                                    'Stats history has not saved!' . Html::errorSummary($stats), 500
                                );
                            } else {
                                Stats::deleteAll([
                                    'AND',
                                    "DATE_FORMAT(FROM_UNIXTIME(`created_at`), '%Y-%m-%d') = CURDATE() $interval",
                                    ['history' => false],
                                    ['category' => $item['category']],
                                    ['item' => $item['item']],
                                    ['utmSource' => $item['utmSource']],
                                    ['target' => $item['target']],
                                ]);
                            }
                        }
                    }
                    $transaction->commit();
                }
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
     * @param int $limit
     * @param string $interval
     * @return bool
     */
    public function actionSetUnique($limit = 1000, $interval = '- INTERVAL 0 DAY')
    {
        /**
         * Базовый запрос категорий
         * @return $this
         */
        $queryCategory = Stats::find()
            ->where([
                "AND",
                ['history' => false],
                "DATE_FORMAT(FROM_UNIXTIME(`created_at`), '%Y-%m-%d') = (CURDATE() {$interval})",
            ])->groupBy(
                'category'
            );
        if ($queryCategory->count()) {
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
                    case Stats::ITEM_CATEGORY_TEASER:
                        foreach (Teaser::find()->all() as $teaser) {
                            /** @var $teaser Teaser */
                            $this->statUpdate($teaser->id, $category->category, $limit, $interval);
                        }
                        break;
                }
            }
        }
        return true;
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
        if ($this->setUniqueView($item, $category, $limit, $interval, true, false)) {
            return $this->setUniqueClick($item, $category, $limit, $interval, false, true);
        }
    }

    /**
     * @param $item
     * @param $category
     * @param $limit
     * @param $interval
     * @param $view
     * @param $click
     * @param bool $uniqueClick
     * @return bool
     */
    public function setUniqueClick($item, $category, $limit, $interval, $view, $click, $uniqueClick = true)
    {
        /**
         * Обновление уникальных просмотров
         * @var Stats $item
         */
        foreach ($this->baseStatQuery($item, $category, $limit, $interval, $view, $click)->all() as $item) {
            if ($item->uniqueView)
                return true;
            if ($item->click) {
                $item->updateAttributes(compact('uniqueClick'));
            }
        }
        return true;
    }

    /**
     * @param $item
     * @param $category
     * @param $limit
     * @param $interval
     * @param $view
     * @param $click
     * @param $uniqueView
     * @return bool
     */
    public function setUniqueView($item, $category, $limit, $interval, $view, $click, $uniqueView = true)
    {
        /**
         * Обновление уникальных кликов
         * @var Stats $item
         */
        foreach ($this->baseStatQuery(
            $item, $category, $limit, $interval, $view, $click)->all() as $item
        ) {
            if ($item->uniqueView) {
                return true;
            }
            if ($item->view) {
                $item->updateAttributes(compact('uniqueView'));
            }
        }
        return true;
    }

    /**
     * Базовый запрос статистики
     * @param $item
     * @param $category
     * @param $limit
     * @param $interval
     * @param bool $view
     * @param bool $click
     * @return $this
     */
    public function baseStatQuery($item, $category, $limit, $interval, $view = false, $click = false)
    {
        $stat =
            Stats::find()
                ->where([
                    "AND",
                    ['history' => false],
                    "DATE_FORMAT(FROM_UNIXTIME(`created_at`), '%Y-%m-%d') = (CURDATE() {$interval})"
                ])->andWhere(
                    compact('item')
                )->andWhere(
                    compact('category')
                )->groupBy(
                    'utmSource, target, userAgent, ip'
                );
        if ($view) {
            $stat
                ->andWhere(
                    compact('view')
                )->orderBy(
                    "uniqueView ASC"
                );
        }
        if ($click) {
            $stat
                ->andWhere(
                    compact('click')
                )->orderBy(
                    "uniqueClick ASC"
                );
        }
        if ($limit) {
            $stat->limit($limit);
        }
        return $stat;
    }

    /**
     * Переносим стату из бд статы, в основную бд
     */
    /**
     * @inheritdoc
     */
    public function actionSetItemStat()
    {
        $this->setItemTeaser();
        $this->setItemNews();
    }

    /**
     * Переносим стату в teaser
     */
    public function setItemTeaser()
    {
        $query = Stats::find();

        $query->select([
            'item',
            'click' => new Expression('SUM(click)'),
            'uniqueClick' => new Expression('SUM(uniqueClick)'),
            'view' => new Expression('SUM(view)'),
            'uniqueView' => new Expression('SUM(uniqueView)'),
            'ctr' => new Expression('SUM(uniqueClick)/SUM(uniqueView)*100'),
        ]);
        $query->where(['category' => Stats::ITEM_CATEGORY_TEASER]);
        $query->groupBy('item');
        $query->orderBy(['view' => SORT_ASC]);
        $stat = $query->asArray()->all();

        $transaction = Yii::$app->getDb()->beginTransaction();
        $params = [];
        $cols = ['click', 'uniqueClick', 'view', 'uniqueView', 'ctr'];
        $query = "UPDATE `teaser` ";
        $query .= "SET ";
        foreach ($cols as $colKey => $col) {
            $query .= "`" . $col . "` = ";
            $query .= "CASE `id` ";
            $queryCol = '';
            foreach ($stat as $key => $statItem) {
                $queryCol .= " WHEN :id" . $key . " THEN :" . $col . $key;
                $params[':id' . $key] = ArrayHelper::getValue($statItem, 'item');
                $params[':' . $col . $key] = ArrayHelper::getValue($statItem, $col);
            }
            $query .= $queryCol;
            $query .= " ELSE 0 ";
            $query .= "END";
            $query .= isset($cols[$colKey + 1]) ? ', ' : '';
        }

        try {
            Yii::$app->db->createCommand($query)
                ->bindValues($params)->execute();
            echo "ok" . PHP_EOL;
            $transaction->commit();
            TagDependency::invalidate(Yii::$app->cache, Teaser::TAG_TEASER_SEARCH_FRONT_TEST);
            TagDependency::invalidate(Yii::$app->cache, Teaser::TAG_TEASER_SEARCH_FRONT);
        } catch (yii\db\Exception $e) {
            echo "error" . PHP_EOL;
            $transaction->rollBack();
            Yii::error(
                $e->getMessage(), __METHOD__
            );
        }
    }

    /**
     * Переносим стату в news
     */
    public function setItemNews()
    {
        $query = Stats::find();

        $query->select([
            'item',
            'click' => new Expression('SUM(click)'),
            'uniqueClick' => new Expression('SUM(uniqueClick)'),
            'view' => new Expression('SUM(view)'),
            'uniqueView' => new Expression('SUM(uniqueView)'),
            'ctr' => new Expression('SUM(uniqueClick)/SUM(uniqueView)*100'),
        ]);
        $query->where(['in', 'category', [
            Stats::ITEM_CATEGORY_NEWS,
            Stats::ITEM_CATEGORY_FULL_NEWS]
        ]);
        $query->groupBy('item');
        $query->orderBy(['view' => SORT_ASC]);
        $stat = $query->asArray()->all();

        $transaction = Yii::$app->getDb()->beginTransaction();
        $params = [];
        $cols = ['click', 'uniqueClick', 'view', 'uniqueView', 'ctr'];
        $query = "UPDATE `news` ";
        $query .= "SET ";
        foreach ($cols as $colKey => $col) {
            $query .= "`" . $col . "` = ";
            $query .= "CASE `id` ";
            $queryCol = '';
            foreach ($stat as $key => $statItem) {
                $queryCol .= " WHEN :id" . $key . " THEN :" . $col . $key;
                $params[':id' . $key] = ArrayHelper::getValue($statItem, 'item');
                $params[':' . $col . $key] = ArrayHelper::getValue($statItem, $col);
            }
            $query .= $queryCol;
            $query .= " ELSE 0 ";
            $query .= "END";
            $query .= isset($cols[$colKey + 1]) ? ', ' : '';
        }

        try {
            Yii::$app->db->createCommand($query)
                ->bindValues($params)->execute();
            echo "ok" . PHP_EOL;
            $transaction->commit();
            TagDependency::invalidate(Yii::$app->cache, News::TAG_NEWS_SEARCH_FRONT);
        } catch (yii\db\Exception $e) {
            echo "error" . PHP_EOL;
            $transaction->rollBack();
            Yii::error(
                $e->getMessage(), __METHOD__
            );
        }
    }
}