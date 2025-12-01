<?php

namespace app\models;

use Yii;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $name
 * @property string $surname
 * @property string $patronymic
 * @property string $phone
 * @property string $email
 * @property string $password
 * @property string|null $authKey
 * @property int $role
 *
 * @property Passport[] $passports
 */
class User extends \yii\db\ActiveRecord implements IdentityInterface
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['authKey'], 'default', 'value' => null],
            [['role'], 'default', 'value' => 0],
            [['name', 'surname', 'patronymic', 'phone', 'email', 'password'], 'required'],
            [['role'], 'integer'],
            [['name', 'surname', 'patronymic', 'phone', 'email', 'password', 'authKey'], 'string', 'max' => 255],
            [['phone'], 'match', 'pattern' => '/^\+\d{11}$/', 'message' => 'Телефон должен быть в формате +99999999999'],
            ['email', 'email'],
            ['email', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'email'],

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Имя',
            'surname' => 'Фамилия',
            'patronymic' => 'Отчество',
            'phone' => 'Телефон',
            'email' => 'Электронная почта',
            'password' => 'Пароль',
            'authKey' => 'Auth Key',
            'role' => 'Роль в системе',
        ];
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['access_token' => $token]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->authKey;
    }

    public function validateAuthKey($authKey)
    {
        return $this->authKey === $authKey;
    }

    /**
     * Gets query for [[Passports]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPassports()
    {
        return $this->hasMany(Passport::class, ['user_id' => 'id']);
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password);
    }

    public static function findByUsername($email)
    {
        return self::findOne(['email' => $email]);
    }

    public function getIsAdmin()
    {
        return $this->role == 1;
    }
    public function getIsClient()
    {
        return $this->role == 0;
    }
}
