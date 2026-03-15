<?php
namespace app\models;

/**
 * This is the model class for table "client_data".
 *
 * @property int $client_id ID клиента/пользователя
 * @property bool $is_user Тип клиента
 * @property string $param_name Наименование параметра
 * @property string|null $param_value Значение параметра
 */
class ClientData extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'public.client_data';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['client_id', 'is_user', 'param_name'], 'required'],
            [['client_id'], 'default', 'value' => null],
            [['client_id'], 'integer'],
            [['is_user'], 'boolean'],
            [['param_name', 'param_value'], 'string'],
            [['client_id', 'param_name', 'param_value', 'is_user'], 'unique', 'targetAttribute' => ['client_id', 'param_name', 'param_value', 'is_user']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'client_id' => 'ID клиента/пользователя',
            'is_user' => 'Тип клиента',
            'param_name' => 'Наименование параметра',
            'param_value' => 'Значение параметра',
        ];
    }
}
