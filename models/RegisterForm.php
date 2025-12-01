<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * LoginForm is the model behind the login form.
 *
 * @property-read User|null $user
 *
 */
class RegisterForm extends Model
{
    public $username;

    private $_user = false;
    public int $id = 0;
    public string $name = '';
    public string $surname = '';
    public string $patronymic = '';
    public string $phone = '';
    public string $email = '';
    public string $password = '';
    public string $password_repeat = '';
    public $rules;
    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['name', 'surname', 'patronymic', 'phone', 'email', 'password'], 'required'],
            [['name', 'surname', 'patronymic', 'phone', 'email', 'password'], 'string', 'max' => 255],
            [['password'], 'match', 'pattern' => '/^[a-z\d]+$/i', 'message' => 'от 6 до 20 символов из латинских букв и цифр (обязательное
поле'],
            [['password'], 'string', 'max' => 20, 'min' => 6],
            [['name', 'surname', 'patronymic'], 'match', 'pattern' => '/^[a-zа-яё\-]+$/ui', 'message' => 'обязательное поле кириллические или латинские буквы и тире'],
            [['phone'], 'match', 'pattern' => '/^\+\d{11}$/', 'message' => 'Телефон должен быть в формате +99999999999'],
            ['email', 'email'],
            ['email', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'email'],
            ['password_repeat', 'compare', 'compareAttribute' => 'password'],
            ['rules', 'required', 'requiredValue' => 1],
        ];
    }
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
            'password_repeat' => 'Повтор пароля',
            'rules' => 'Cогласие на обработку персональных данных',

        ];
    }
    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the additional name-value pairs given in the rule
     */
    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();

            if (!$user || !$user->validatePassword($this->password)) {
                $this->addError($attribute, 'Incorrect username or password.');
            }
        }
    }

    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function login()
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getUser(), 3600 * 24 * 30);
        }
        return false;
    }

    /**
     * Finds user by [[username]]
     *
     * @return User|null
     */
    public function getUser()
    {
        if ($this->_user === false) {
            $this->_user = User::findByUsername($this->email);
        }

        return $this->_user;
    }
}
