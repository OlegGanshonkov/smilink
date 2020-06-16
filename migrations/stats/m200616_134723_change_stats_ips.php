<?php

use yii\db\Migration;
use app\modules\panel\models\StatsIP;

/**
 * Class m200616_134723_change_stats_ips
 */
class m200616_134723_change_stats_ips extends Migration
{
    /**
     * @var string
     */
    const TABLE = '{{%stats_ips}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $arr = [];
        $statsIP = StatsIP::find()->all();
        foreach ($statsIP as $item) {
            if (is_int($item->ip)) {
                $item->ip = inet_pton(long2ip($item->ip));
                $ip = clone $item;
                array_push($arr, $ip);
                $item->ip = null;
                $item->save(false);
            }

        }

        $this->alterColumn(self::TABLE, 'ip', 'VARBINARY(16) NULL');

        if (count($arr) > 0) {
            foreach ($arr as $item){
                $item->save(false);
            }
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200616_134723_change_stats_ips cannot be reverted.\n";

        return false;
    }

}
