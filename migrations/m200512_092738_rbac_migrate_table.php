<?php

use yii\db\Migration;
use yii\helpers\Console;

/**
 * Class m200512_092738_rbac_migrate_table
 */
class m200512_092738_rbac_migrate_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        try {
            if (version_compare(phpversion(), '7.0', '>=')) {
                $output = exec(
                    'php yii migrate/up --interactive=0 --migrationPath=@yii/rbac/migrations'
                );
                if (strpos($output, 'successfully') !== false) {
                    return true;
                } else {
                    throw new \Exception("RBAC tables is not migrated: {$output}");
                }
            } else {
                throw new \Exception('Version PHP is low (minimum requires 7.0)');
            }
        } catch (\Exception $exception) {
            Console::stdout(implode(': ', ['Info', $exception->getMessage()]) . PHP_EOL);
            Console::stdout(implode(': ', ['File', $exception->getFile()]) . PHP_EOL);
            Console::stdout(implode(': ', ['Line', $exception->getLine()]) . PHP_EOL);
        }
        return false;
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200123_071909_migrate_rbac_tables cannot be reverted.\n";

        return false;
    }
}
