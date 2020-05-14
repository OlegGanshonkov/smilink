<?php

use yii\db\Migration;
use \app\modules\panel\models\NewsCategory;

/**
 * Handles the creation of table `{{%news}}`.
 */
class m200513_104028_create_news_table extends Migration
{
    /**
     * @var string
     */
    const TABLE_NAME = '{{%news}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::TABLE_NAME, [
            'id' => $this->primaryKey(11)->unsigned()->comment('ID'),
            'name' => $this->string(120)->notNull()->comment('Наименование'),
            'anons' => $this->text()->comment('Описание новости'),
            'content' => $this->text()->comment('Контент'),
            'image' => $this->string(255)->comment('Изображение'),
            'status' => $this->integer()->unsigned()->notNull()->comment('Статус'),
            'category' => $this->integer(11)->unsigned()->comment('Категория'),
            'created_at' => $this->integer()->unsigned()->comment('Дата создания (unix)'),
            'updated_at' => $this->integer()->unsigned()->comment('Дата обновления (unix)'),
        ]);
        $this->addForeignKey(
            'FK_NEWS_ID_TO_NEWS_CATEGORY_ID',
            self::TABLE_NAME, 'category',
            NewsCategory::tableName(), 'id',
            'SET NULL',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(
            'FK_NEWS_ID_TO_NEWS_CATEGORY_ID',
            self::TABLE_NAME
        );
        $this->dropTable(self::TABLE_NAME);
    }
}
