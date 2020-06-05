<?php

use yii\db\Migration;

/**
 * Class m200605_080457_reset_type_of_source_url_column_on_news_table
 */
class m200605_080457_alter_columns_on_news_table extends Migration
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
        $this->alterColumn(self::TABLE_NAME,
            'name',
            $this->string(255)->notNull()->comment('Наименование')
        );
        $this->alterColumn(self::TABLE_NAME,
            'source_url',
            $this->string(255)->comment('URL источника')->after('url')
        );
        $this->alterColumn(self::TABLE_NAME,
            'url',
            $this->string(255)->unique()->notNull()->comment('URL новости')->after('category')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn(self::TABLE_NAME,
            'name',
            $this->string(120)->notNull()->comment('Наименование')
        );
        $this->alterColumn(self::TABLE_NAME,
            'source_url',
            $this->string(120)->comment('URL источника')->after('url')
        );
        $this->alterColumn(self::TABLE_NAME,
            'url',
            $this->string(120)->unique()->notNull()->comment('URL новости')->after('category')
        );
    }
}
