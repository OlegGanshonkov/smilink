<?php

use yii\db\Migration;

/**
 * Class m200630_095208_change_teaser
 */
class m200630_095208_change_teaser extends Migration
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
        $this->addColumn(self::TABLE_NAME, 'click', $this->integer(5)->defaultValue(0)->comment('Клик'));
        $this->addColumn(self::TABLE_NAME, 'view', $this->integer(5)->defaultValue(0)->comment('Просмотр'));
        $this->addColumn(self::TABLE_NAME, 'uniqueClick', $this->integer(5)->defaultValue(0)->comment('Уникальный клик'));
        $this->addColumn(self::TABLE_NAME, 'uniqueView', $this->integer(5)->defaultValue(0)->comment('Уникальный просмотр'));
        $this->addColumn(self::TABLE_NAME, 'ctr', $this->float()->defaultValue(0)->comment('CTR'));

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(self::TABLE_NAME, 'click');
        $this->dropColumn(self::TABLE_NAME, 'view');
        $this->dropColumn(self::TABLE_NAME, 'uniqueClick');
        $this->dropColumn(self::TABLE_NAME, 'uniqueView');
        $this->dropColumn(self::TABLE_NAME, 'ctr');
    }
}
