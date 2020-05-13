<?php

use yii\db\Migration;
use app\models\User;
use yii\helpers\Console;
use \yii\helpers\Html;

/**
 * Class m200512_101112_create_user_admin
 */
class m200512_101112_create_user_admin extends Migration
{
    /**
     * username for create new user
     */
    const USERNAME = 'admin';

    /**
     * role for RBAC
     */
    const ROLE = 'root';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        try {
            return $this->createUser(
                self::USERNAME
            );
        } catch (\Exception $exception) {
            Console::stdout(implode(': ', ['Info', $exception->getMessage()]) . PHP_EOL);
            Console::stdout(implode(': ', ['File', $exception->getFile()]) . PHP_EOL);
            Console::stdout(implode(': ', ['Line', $exception->getLine()]) . PHP_EOL);
        }
        return false;
    }

    /**
     * @param $username
     * @return bool
     * @throws Exception
     */
    public function createUser($username)
    {
        if ($model = User::find()->where(compact('username'))->one()) {
            /** @var User $model */
            $this->assignRole($model);
        } else {
            /** @var User $model */
            if ($model = $this->prepareUser($username)) {
                if ($model->save()) {
                    return $this->safeUp();
                } else {
                    throw new \Exception("Cannot create user, error:" . Html::errorSummary($model));
                }
            }
        }
        return true;
    }

    /**
     * @param string $email
     * @param string $username
     * @param string $password
     * @return User
     */
    public function prepareUser($username, $email = 'admin@example.com', $password = 'password')
    {
        $user = new User(
            compact('username', 'email')
        );
        $user->setScenario(
            User::CREATE_ROOT_USER
        );
        $user->setPassword($password);
        $user->generateAuthKey();

        return $user;
    }

    /**
     * @param $model
     * @throws Exception
     */
    public function assignRole($model)
    {
        if ($role = Yii::$app->authManager->getRole(self::ROLE)) {
            Yii::$app->authManager->assign(
                $role, $model->id
            );
        } else {
            if ($role = Yii::$app->authManager->createRole(self::ROLE)) {
                Yii::$app->authManager->add(
                    $role
                );
                Yii::$app->authManager->assign(
                    $role, $model->id
                );
            } else {
                throw new \Exception("Cannot create role");
            }
        }
    }
}
