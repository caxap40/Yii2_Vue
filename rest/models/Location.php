<?php
namespace app\models;

/**
 * This is the model class for table "location".
 *
 * @property int $location_id
 * @property string $location_name Название местоположения
 * @property string|null $upd_opr
 * @property string|null $upd_dt
 *
 * @property Phone[] $phones
 */
class Location extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'public.location';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            ['location_name', 'required'],
            [['location_name', 'upd_opr'], 'string'],
            ['location_name', 'trim'],
            [['upd_dt'], 'safe'],
        ];
    }

    public function fields(): array
    {
        $fields = parent::fields();
        unset($fields['upd_opr'], $fields['upd_dt']);
        return $fields;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'location_id' => 'Location_ID',
            'location_name' => 'Название местоположения',
            'upd_opr' => 'Upd Opr',
            'upd_dt' => 'Upd Dt',
        ];
    }

    /**
     * Gets query for [[Phones]].
     */
    /*public function getPhones(): \yii\db\ActiveQuery
    {
        return $this->hasMany(PersonPhone::class, ['location_id' => 'location_id']);
    }*/
}
