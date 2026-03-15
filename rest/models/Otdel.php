<?php
namespace app\models;

/**
 * This is the model class for table "otd".
 *
 * @property int $otd_id
 * @property string $otd_name Полное наименование подразделения
 * @property string $otd_name_short Сокращенное наименование подразделения
 * @property string|null $upd_opr
 * @property string|null $upd_dt
 * @property int|null $org_id Принадлежит организации
 *
 * @property PersonOrg[] $personOrgs
 */
class Otdel extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'public.otd';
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
    public function rules(): array
    {
        return [
            [['otd_name', 'otd_name_short'], 'required'],
            [['otd_name', 'otd_name_short', 'upd_opr'], 'string'],
            [['upd_dt'], 'safe'],
            [['org_id'], 'default', 'value' => null],
            [['org_id'], 'integer'],
            [['otd_name'], 'unique'],
            [['otd_name_short'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'otd_id' => 'Otd ID',
            'otd_name' => 'Полное наименование подразделения',
            'otd_name_short' => 'Сокращенное наименование подразделения',
            'org_id' => 'Принадлежит организации',
            'upd_opr' => 'Upd Opr',
            'upd_dt' => 'Upd Dt',
        ];
    }

    /**
     * Gets query for [[PersonOrgs]].
     */
    /*public function getPersonOrgs(): \yii\db\ActiveQuery
    {
        return $this->hasMany(PersonOrg::class, ['otd_id' => 'otd_id']);
    }*/
}
