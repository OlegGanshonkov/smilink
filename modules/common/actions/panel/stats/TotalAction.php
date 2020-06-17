<?php

namespace app\modules\common\actions\panel\stats;

use app\modules\common\actions\BaseAction;
use app\modules\panel\models\StatsSearch;
use function GuzzleHttp\Psr7\parse_query;
use yii;

/**
 * Class TotalAction
 *
 * @package app\modules\common\actions\panel\stats
 */
class TotalAction extends BaseAction
{
    /**
     * @var integer
     */
    protected $total;

    /**
     * @param $attr
     * @param null $params
     * @return int
     */
    public function run($attr, $params = null)
    {
        if ($params) {
            parse_str($params, $params);
        }
        /** @var yii\data\ActiveDataProvider $dataProvider */
        list($dataProvider) = [
            (new StatsSearch(['searchAttribute' => $attr]))->search($params)
        ];

        $dataProvider->setPagination(false);

        foreach ($dataProvider->getModels() as $item) {
            $this->total += $item[$attr];
        }
        return $this->total ? $this->total : 0;
    }
}