<?php

use yii\db\Migration;

/**
 * Class m200513_134136_create_company
 */
class m200513_134136_create_company extends Migration
{
    /**
     * @var string
     */
    const TABLE_NAME = '{{%company}}';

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
            'created_at' => $this->integer()->unsigned()->comment('Дата создания (unix)'),
            'updated_at' => $this->integer()->unsigned()->comment('Дата обновления (unix)'),
        ]);
        $this->addForeignKey(
            'FK_COMPANY_ID_TO_COMPANY_CATEGORY_ID',
            self::TABLE_NAME, 'category',
            'company_category', 'id',
            'RESTRICT',
            'RESTRICT'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(
            'FK_COMPANY_ID_TO_COMPANY_CATEGORY_ID',
            self::TABLE_NAME
        );
        $this->dropTable(self::TABLE_NAME);
    }
}
