<?php

use yii\db\Migration;

/**
 * Class m200528_074007_delete_stats_table
 */
class m200528_074007_delete_stats_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        foreach (['stats', 'stats_ips', 'stats_user_agent'] as $tables) {
            $tableSchema = Yii::$app->db->schema->getTableSchema(
                $tables
            );
            if ($tableSchema) {
                $this->dropTable($tables);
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
