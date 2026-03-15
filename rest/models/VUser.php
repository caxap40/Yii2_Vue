<?php
namespace app\models;

/**
 * This is the model class for table "v_user".
 *
 * @property int|null $user_id
 * @property string|null $user_name
 * @property string|null $user_pass
 * @property int|null $role_id
 * @property string|null $role_name
 */
class VUser extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'public.v_user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'role_id'], 'default', 'value' => null],
            [['user_id', 'role_id'], 'integer'],
            [['user_name', 'user_pass', 'role_name'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'user_id' => 'User_ID',
            'user_name' => 'Имя пользователя',
            'user_pass' => 'Пароль пользователя',
            'role_id' => 'Role_ID',
            'role_name' => 'Наименование роли',
        ];
    }
}
