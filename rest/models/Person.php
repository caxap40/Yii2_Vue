<?php
namespace app\models;

/**
 * This is the model class for table "person".
 *
 * @property int $person_id
 * @property string $f Фамилия
 * @property string $i Имя
 * @property string|null $o Отчество
 * @property bool|null $show Показывать сотрудника?
 * @property string|null $upd_opr
 * @property string|null $upd_dt
 *
 * @property Email[] $emails
 * @property PersonOrg[] $personOrgs
 * @property Phone[] $phones
 */
class Person extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'public.person';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['f', 'i'], 'required'],
            [['f', 'i', 'o', 'upd_opr'], 'string'],
            [['f', 'i', 'o'], 'trim'],
            [['show'], 'boolean'],
            [['upd_dt'/*, 'favorite'*/], 'safe'],
        ];
    }

    public function fields(): array
    {
        $fields = parent::fields();
        unset($fields['upd_opr'], $fields['upd_dt']/*, $fields['show']*/);
//        $fields['favorite'] = function ($model) {return $model->favorite;};
        $fields['orgs'] = function ($model) {return $model->personOrgs;};
        $fields['phones'] = function ($model) {return $model->phones;};
        $fields['emails'] = function ($model) {return $model->emails;};
        return $fields;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'person_id' => 'Person ID',
            'f' => 'Фамилия',
            'i' => 'Имя',
            'o' => 'Отчество',
            'show' => 'Показывать сотрудника?',
            'upd_opr' => 'Upd Opr',
            'upd_dt' => 'Upd Dt',
//            'favorite' => 'в избранном',
        ];
    }

    /**
     * Gets query for [[PersonOrgs]].
     */
    public function getPersonOrgs(): \yii\db\ActiveQuery
    {
        return $this->hasMany(PersonOrg::class, ['person_id' => 'person_id'])->orderBy(PersonOrg::tableName().'.org_id');
    }

    /**
     * Gets query for [[Emails]].
     */
    public function getEmails(): \yii\db\ActiveQuery
    {
        return $this->hasMany(PersonEmail::class, ['person_id' => 'person_id'])->orderBy(PersonEmail::tableName().'.email');
    }

    /**
     * Gets query for [[Phones]].
     */
    public function getPhones(): \yii\db\ActiveQuery
    {
        return $this->hasMany(PersonPhone::class, ['person_id' => 'person_id'])->orderBy(PersonPhone::tableName().'.phone_type, '.PersonPhone::tableName().'.number');
    }

    /**
     * Gets query for [[Phones]].
     */
    /*public function getFavorite(): \yii\db\ActiveQuery
    {
        return $this->hasOne();
    }*/

    public static function set_null($field)
    {
        return ($field === -1 || $field == '') ? null : $field;
    }
}
