<?php

use yii\db\Migration;
use \app\modules\panel\models\StatsTarget;
use yii\helpers\ArrayHelper;
use \app\modules\panel\models\StatsPartner;

/**
 * Class m200618_201617_set_partners_on_stats_table
 */
class m200618_201617_set_partner_on_stats_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        foreach (StatsTarget::find()->all() as $target) {
            if ($name = ArrayHelper::getValue(explode('_id', $target->name), 0)) {
                if ($p = StatsPartner::find()->byName($name)->one()) {
                    $p = $p->id;
                } else {
                    if ($p = new StatsPartner()) {
                        $p->setAttributes(compact('name'));
                        if ($p->save()) {
                            $p = $p->id;
                        }
                    }
                }
                foreach ($target->stats as $stat) {
                    if (!$stat->p) {
                        if (!$stat->updateAttributes(compact('p'))) {
                            return false;
                        }
                    }
                }
            }
        }
        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return true;
    }
}
