<?php
namespace app\models;

/**
 * This is the model class for table "client".
 *
 * @property int $client_id
 * @property string|null $client_token
 * @property string|null $last_used_dt
 * @property int|null $user_id id залогиненного пользователя
 *
 * @property User $user
 */
class Client extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'public.client';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['last_used_dt'], 'safe'],
            [['user_id'], 'default', 'value' => null],
            [['user_id'], 'integer'],
            [['client_token'], 'string', 'max' => 32],
            [['client_token'], 'unique'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => VUser::class, 'targetAttribute' => ['user_id' => 'user_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'client_id' => 'Client_ID',
            'client_token' => 'Токен клиента',
            'last_used_dt' => 'Last Used Dt',
            'user_id' => 'id залогиненного пользователя',
        ];
    }

    /**
     * Gets query for [[User]].
     */
    public function getUser(): \yii\db\ActiveQuery
    {
        return $this->hasOne(VUser::class, ['user_id' => 'user_id']);
    }
}
