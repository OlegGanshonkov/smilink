<?php

use yii\db\Migration;

/**
 * Class m200723_074508_fix_stats
 */
class m200723_074508_fix_stats extends Migration
{
    /**
     * @var string
     */
    const TABLE_NAME = '{{%stats}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn(self::TABLE_NAME, 'category',
            $this->string(20)->notNull()->comment('Категория'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn(self::TABLE_NAME, 'category',
            $this->string(20)->notNull()->comment('Категория'));
    }

}
