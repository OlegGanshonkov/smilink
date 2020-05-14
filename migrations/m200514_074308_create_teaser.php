<?php

use yii\db\Migration;

/**
 * Class m200514_074308_create_teaser
 */
class m200514_074308_create_teaser extends Migration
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
        $this->createTable(self::TABLE_NAME, [
            'id' => $this->primaryKey(11)->unsigned()->comment('ID'),
            'name' => $this->string(120)->notNull()->comment('Наименование'),
            'status' => $this->integer()->unsigned()->notNull()->comment('Статус'),
            'category' => $this->integer(11)->unsigned()->notNull()->comment('Категория'),
            'company' => $this->integer(11)->unsigned()->notNull()->comment('Компания'),
            'image' => $this->string(255)->comment('Изображение'),
            'created_at' => $this->integer()->unsigned()->comment('Дата создания (unix)'),
            'updated_at' => $this->integer()->unsigned()->comment('Дата обновления (unix)'),
        ]);
        $this->addForeignKey(
            'FK_TEASER_ID_TO_TEASER_CATEGORY_ID',
            self::TABLE_NAME, 'category',
            'teaser_category', 'id',
            'RESTRICT',
            'CASCADE'
        );
        $this->addForeignKey(
            'FK_TEASER_ID_TO_COMPANY_ID',
            self::TABLE_NAME, 'company',
            'company', 'id',
            'RESTRICT',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(
            'FK_TEASER_ID_TO_TEASER_CATEGORY_ID',
            self::TABLE_NAME
        );
        $this->dropForeignKey(
            'FK_TEASER_ID_TO_COMPANY_ID',
            self::TABLE_NAME
        );
        $this->dropTable(self::TABLE_NAME);
    }
}
