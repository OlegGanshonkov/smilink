<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%site_map}}`.
 */
class m200526_141818_create_site_map_table extends Migration
{
    /**
     * @var string
     */
    const TABLE_NAME = '{{%site_map}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::TABLE_NAME, [
            'id' => $this->primaryKey(11)->unsigned()->comment('ID'),
            'class' => $this->string(120)->notNull()->comment('Класс модели'),
            'item' => $this->integer()->unsigned()->notNull()->comment('ID элемента'),
            'priority' => $this->float()->defaultValue(0.5)->comment('Приоритет'),
            'changefreq' => $this->string()->defaultValue('always')->comment('Вероятная частота изменения страницы.'),
            'created_at' => $this->integer()->unsigned()->comment('Дата создания (unix)'),
            'updated_at' => $this->integer()->unsigned()->comment('Дата обновления (unix)'),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable(self::TABLE_NAME);
    }
}
