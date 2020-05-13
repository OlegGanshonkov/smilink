<?php

namespace app\models;

use Yii;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use yii\web\IdentityInterface;

/**
 * User model
 *
 * @property integer $id
 * @property string $username
 * @property string $password_hash
 * @property string $password_reset_token
 * @property string $email
 * @property string $auth_key
 * @property integer $status
 * @property integer $created_at
 * @property integer $updated_at
 * @property string $password write-only password
 *
 * @property UserInfo $info
 */
class User extends ActiveRecord implements IdentityInterface
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE   = 10;

    /** RBAC Roles */
    const RBAC_ROLE_ROOT = 'root';
    const RBAC_ROLE_MANAGER = 'manager';

    /** scenarios */
    const CREATE_ROOT_USER = 'create_root_user';

    /** @var string */
    public $password, $passwordConfirm;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%user}}';
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::className(),
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'username',
                    'email',
                    'password',
                    'passwordConfirm'
                ],
                'required',
            ],
            [
                'email',
                'email',
            ],
            [
                'email',
                'unique',
                'targetClass' => self::class,
                'targetAttribute' => 'email',
                'message' => 'указанный email уже существует, укажите другой',
            ],
            [
                'username',
                'unique',
                'targetClass' => self::class,
                'targetAttribute' => 'username',
                'message' => 'указанный логин уже существует, укажите другой',
            ],
            [
                'password',
                'required',
            ],
            [
                'password',
                'string',
                'min' => 4,
                'max' => 32,
            ],
            [
                'passwordConfirm',
                'compare',
                'compareAttribute' => 'password',
                'operator' => '==',
                'message' => 'пароль и его подтверждение не совпадают',
            ],
            [
                'status',
                'default',
                'value' => self::STATUS_ACTIVE
            ],
            [
                'status',
                'in',
                'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE]
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return ArrayHelper::merge(
            [
                'id' => 'ID пользователя',
                'username' => 'Логин',
                'email' => 'Эл.почта',
                'status' => 'Статус',
                'password' => 'Пароль',
                'passwordConfirm' => 'Подтверждение пароля',
            ],
            (new UserInfo())->attributeLabels()
        );
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();

        $scenarios[self::CREATE_ROOT_USER] = [
            'id',
            'username',
            'email',
            'status',
        ];
        return $scenarios;
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInfo()
    {
        return $this->hasOne(UserInfo::className(), ['user_id' => 'id']);
    }

    /**
     * @inheritdoc
     */
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
    }

    /**
     * @inheritdoc
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        throw new NotSupportedException('"findIdentityByAccessToken" is not implemented.');
    }

    /**
     * Finds user by username
     *
     * @param string $username
     * @return static|null
     */
    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username, 'status' => self::STATUS_ACTIVE]);
    }

    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * @inheritdoc
     */
    public function getAuthKey()
    {
        return $this->auth_key;
    }

    /**
     * @inheritdoc
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Validates password
     *
     * @param string $password password to validate
     * @return bool if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    /**
     * Generates password hash from password and sets it to the model
     *
     * @param string $password
     */
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /**
     * Generates "remember me" authentication key
     */
    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    /**
     * Возвращает массив статусов пользователя.
     *
     * @return array
     */
    public static function getUserStatusLabels()
    {
        return [
            User::STATUS_ACTIVE => 'активирован',
            User::STATUS_INACTIVE => 'деактивирован',
        ];
    }

}