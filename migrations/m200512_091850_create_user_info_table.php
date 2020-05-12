<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user_info}}`.
 */
class m200512_091850_create_user_info_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%user_info}}', [
            'user_id'    => $this->integer(11)->unique()->comment('ID пользователя'),
            'age'        => $this->integer(10)->comment('Возраст'),
            'patronymic' => $this->string(100)->comment('Отчество'),
            'last_name'  => $this->string(100)->comment('Фамилия'),
            'first_name' => $this->string(100)->comment('Имя'),
            'phone'      => $this->string(100)->comment('Телефон'),
        ]);
        $this->addForeignKey('FK_USER_INFO_TO_USER_ID', '{{%user_info}}', 'user_id',
            \app\models\User::tableName(), 'id',
            'CASCADE', 'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(
            'FK_USER_INFO_TO_USER_ID',
            '{{%user_info}}'
        );
        $this->dropTable('{{%user_info}}');
    }
}
