<?php

use yii\db\Migration;
use app\modules\panel\models\News;
use \app\modules\panel\models\NewsCompany;

/**
 * Handles the creation of table `{{%news_company_relation}}`.
 */
class m200520_081714_create_news_company_relation_table extends Migration
{
    /**
     * @var string
     */
    const TABLE_NAME = '{{%news_company_relation}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::TABLE_NAME, [
            'id' => $this->primaryKey(11)->unsigned()->comment('ID'),
            'news' => $this->integer(11)->unsigned()->comment('ID новости'),
            'company' => $this->integer(11)->unsigned()->comment('ID компании'),
        ]);
        $this->addForeignKey(
            'FK_NEWS_ID_TO_NEWS_COMPANY_RELATION',
            self::TABLE_NAME, 'news',
            News::tableName(), 'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'FK_COMPANY_ID_TO_NEWS_COMPANY_RELATION',
            self::TABLE_NAME, 'company',
            NewsCompany::tableName(), 'id',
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
            'FK_NEWS_ID_TO_NEWS_COMPANY_RELATION',
            self::TABLE_NAME
        );
        $this->dropForeignKey(
            'FK_COMPANY_ID_TO_NEWS_COMPANY_RELATION',
            self::TABLE_NAME
        );
        $this->dropTable(self::TABLE_NAME);
    }
}
