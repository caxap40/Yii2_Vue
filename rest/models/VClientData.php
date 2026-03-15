<?php
namespace app\models;

/**
 * This is the model class for table "v_client_data".
 *
 * @property int|null $client_id
 * @property string|null $client_token
 * @property string|null $last_used_dt
 * @property string|null $param_name
 * @property string|null $param_value
 */
class VClientData extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'public.v_client_data';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['client_id'], 'default', 'value' => null],
            [['client_id'], 'integer'],
            [['last_used_dt'], 'safe'],
            [['param_name', 'param_value'], 'string'],
            [['client_token'], 'string', 'max' => 32],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'client_id' => 'Client ID',
            'client_token' => 'Client Token',
            'last_used_dt' => 'Last Used Dt',
            'param_name' => 'Param Name',
            'param_value' => 'Param Value',
        ];
    }
}
