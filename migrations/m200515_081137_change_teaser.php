<?php

use yii\db\Migration;

/**
 * Class m200515_081137_change_teaser
 */
class m200515_081137_change_teaser extends Migration
{
    /**
     * @var string
     */
    const TABLE_NAME = '{{%teaser}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(self::TABLE_NAME, 'url',
            $this->string(255)->comment('Целевая ссылка'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(self::TABLE_NAME, 'url');
    }

}
