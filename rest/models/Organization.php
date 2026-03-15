<?php
namespace app\models;

/**
 * This is the model class for table "org".
 *
 * @property int $org_id
 * @property string $org_name Официальное наименование
 * @property string $org_name_short Сокращенное наименование
 * @property bool|null $show Отображать?
 * @property string|null $upd_opr
 * @property string|null $upd_dt
 *
 * @property PersonOrg[] $personOrgs
 */
class Organization extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'public.org';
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
            [['org_name', 'org_name_short'], 'required'],
            [['org_name', 'org_name_short', 'upd_opr'], 'string'],
            [['show'], 'boolean'],
            [['upd_dt'], 'safe'],
            [['org_name'], 'unique'],
            [['org_name_short'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'org_id' => 'Org ID',
            'org_name' => 'Официальное наименование',
            'org_name_short' => 'Сокращенное наименование',
            'show' => 'Отображать?',
            'upd_opr' => 'Upd Opr',
            'upd_dt' => 'Upd Dt',
        ];
    }

    /**
     * Gets query for [[PersonOrgs]].
     */
    /*public function getPersonOrgs(): \yii\db\ActiveQuery
    {
        return $this->hasMany(PersonOrg::class, ['org_id' => 'org_id']);
    }*/
}
