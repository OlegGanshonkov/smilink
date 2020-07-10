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
use yii\db\Query;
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
    public function actionIndex()
    {
        system("php {$this->basePath}/yii update-stat/set-unique");

        system("php {$this->basePath}/yii update-stat/set-item-stat");

        if (!$this->runningProcess) {
            system("php {$this->basePath}/yii update-stat/move-history");
        }
    }

    /**
     * Перемещение статы в History
     *
     * @param string $interval
     * @throws \Exception
     */
    public function actionMoveHistory($interval = "-1 day")
    {
        $start = microtime(true);

        $transaction = Yii::$app->get('statsDb')->beginTransaction();
        try {
            $this->actionSetUnique(false, $interval);
            $interval = $interval ? strtotime($interval, time()) : time();
            $date = date('Ymd', $interval);
            $query = Stats::find();
            $query->select([
                'item',
                'category',
                'dateYmd',
                'created_at',
                'utmSource',
                'target',
                'partner',
                'click' => new Expression('SUM(click)'),
                'uniqueClick' => new Expression('SUM(uniqueClick)'),
                'view' => new Expression('SUM(view)'),
                'uniqueView' => new Expression('SUM(uniqueView)'),
            ]);
            $query->groupBy(
                'item, utmSource, partner, target, category, dateYmd'
            );
            $query->andWhere([
                "AND",
                ["dateYmd" => $date],
                ['history' => false]
            ]);

            if ($query->count()) {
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
                        }
                    }
                }

                Stats::deleteAll([
                    'AND',
                    ["dateYmd" => $date],
                    ['history' => false],
                ]);
            }
            $time = microtime(true) - $start;
            printf('MoveHistory time: %.4F sec' . PHP_EOL, $time);
            $transaction->commit();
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
     * Основной процесс обновления
     * @param int $limit
     * @param string $interval
     * @return bool
     */
    public function actionSetUnique($limit = 400000, $interval = '')
    {
        $start = microtime(true);

        $subQuery = (new Query())->select('history')
            ->from(Stats::tableName() . " as stats2")
            ->where('stats2.category = `stats`.category')
            ->andWhere(['history' => false])
            ->limit(1);
        $queryCategory = Stats::find()->select(['category', 'history2' => $subQuery])->groupBy('category');

        $resultCategory = $queryCategory->asArray()->all();

        if (count($resultCategory) > 0) {
            try {
                $this->statUpdate($limit, $interval);
            } catch (\Exception $exception) {
                echo $exception->getMessage().PHP_EOL;
                Yii::error(
                    $exception->getMessage(), __METHOD__
                );
            }
        }

        $time = microtime(true) - $start;
        printf('SetUnique time: %.4F sec' . PHP_EOL, $time);
        return true;
    }

    /**
     * Основной процесс обновления статистики
     * @param string $category
     * @param integer $limit
     * @param string $interval
     * @throws yii\base\InvalidConfigException
     */
    public function statUpdate($limit, $interval)
    {
        // Просмотры
        $this->updateUnique($limit, $interval, true, false);
        // Клики
        $this->updateUnique($limit, $interval, false, true);
    }

    /**
     *  Обновление уникальных просмотров и кликов
     * @param string $category
     * @param integer $limit
     * @param string $interval
     * @param bool $view
     * @param bool $click
     * @throws yii\base\InvalidConfigException
     */
    public function updateUnique($limit, $interval, $view, $click)
    {

        $col = $view ? 'uniqueView' : 'uniqueClick';
        $params = [];
        $query = "UPDATE " . Stats::tableName() . " ";
        $query .= "SET `{$col}` = 1";
        $baseStateArr = $this->baseStatQuery($limit, $interval, $view, $click)->asArray()->all();

        foreach ($baseStateArr as $key => $item) {
            $unique = ArrayHelper::getValue($item, $col);
            if ($unique){
                continue;
            }
            $params[] = ArrayHelper::getValue($item, 'id');
        }
        $where = implode(", ", $params);
        $query .= " WHERE `id` IN ({$where})";

        if (!empty($params)) {
            Yii::$app->get('statsDb')->createCommand($query)->execute();
        }
    }

    /**
     * Базовый запрос статистики
     * @param string $category
     * @param integer $limit
     * @param string $interval
     * @param bool $view
     * @param bool $click
     * @return \app\modules\panel\models\StatsQuery
     */
    public function baseStatQuery($limit, $interval, $view = false, $click = false)
    {
        $interval = $interval ? strtotime($interval, time()) : time();
        $date = date('Ymd', $interval);

        $stat =
            Stats::find()
                ->where(["dateYmd" => $date])
                ->andWhere(['history' => false]);
        if ($view) {
            $stat->andWhere(compact('view'));
        }

        if ($click) {
            $stat->andWhere(compact('click'));
        }

        $stat->groupBy(
            'item, ip, userAgent, utmSource, target'
        )->having(['uniqueView' => false]);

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
        $start = microtime(true);
        $this->setItemTeaser();
        $this->setItemNews();
        $time = microtime(true) - $start;
        printf('SetItemStat time: %.4F sec' . PHP_EOL, $time);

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