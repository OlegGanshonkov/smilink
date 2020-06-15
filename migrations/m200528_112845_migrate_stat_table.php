<?php

use yii\db\Migration;
use yii\helpers\Console;

/**
 * Class m200528_112845_migrate_stat_table
 */
class m200528_112845_migrate_stat_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp($migrate = 'migrate')
    {
        try {
            if (version_compare(phpversion(), '7.0', '>=')) {
                $output = exec(
                    "php yii $migrate --interactive=0 --migrationPath=@app/migrations/stats --db=statsDb"
                );
                if (strpos($output, 'successfully') !== false) {
                    return true;
                } else {
                    throw new \Exception("STATS tables is not migrated: $output");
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
        return $this->safeUp('migrate/down all');
    }
}
