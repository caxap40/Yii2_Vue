<?php

namespace app\models;

/**
 * This is the model class for table "user".
 *
 * @property int $user_id
 * @property string|null $user_name
 * @property string|null $user_pass
 * @property string|null $comment
 * @property string|null $upd_opr
 * @property string|null $upd_dt
 *
 * @property Client[] $clients
 * @property Role[] $roles
 * @property UserRole[] $userRoles
 */
class User extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'public.user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['user_name', 'user_pass', 'comment', 'upd_opr'], 'string'],
            [['user_name', 'user_pass', 'comment'], 'trim'],
            ['upd_dt', 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'user_id' => 'User_ID',
            'user_name' => 'Логин',
            'user_pass' => 'Пароль',
            'roles' => 'Роли',
            'comment' => 'Описание',
            'upd_opr' => 'Upd Opr',
            'upd_dt' => 'Upd Dt',
        ];
    }

    /**
     * Gets query for [[Clients]].
     */
    /*public function getClients(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Client::class, ['user_id' => 'user_id']);
    }*/

    /**
     * Gets query for [[Roles]].
     */
    /*public function getRoles(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Role::class, ['role_id' => 'role_id'])->via('userRole');
    }*/

    /**
     * Gets query for [[UserRoles]].
     */
    /*public function getUserRoles(): \yii\db\ActiveQuery
    {
        return $this->hasMany(UserRole::class, ['user_id' => 'user_id']);
    }*/
}
