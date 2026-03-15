<?php
namespace app\models;

/**
 * This is the model class for table "v_user_data".
 *
 * @property int|null $user_id
 * @property string|null $user_name
 * @property string|null $user_pass
 * @property string|null $param_name
 * @property string|null $param_value
 */
class VUserData extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'public.v_user_data';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['user_id'], 'default', 'value' => null],
            [['user_id'], 'integer'],
            [['user_name', 'user_pass', 'param_name', 'param_value'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'user_id' => 'User ID',
            'user_name' => 'User Name',
            'user_pass' => 'User Pass',
            'param_name' => 'Param Name',
            'param_value' => 'Param Value',
        ];
    }
}
