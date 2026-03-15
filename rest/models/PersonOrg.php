<?php
namespace app\models;

//use Yii;
use \yii\helpers\ArrayHelper;

/**
 * This is the model class for table "person_org".
 *
 * @property int $person_org_id
 * @property int $person_id ID сотрудника
 * @property int $org_id ID организации сотрудника
 * @property int $otd_id ID подразделения сотрудника
 * @property string|null $post Должность сотрудника
 * @property string|null $upd_opr
 * @property string|null $upd_dt
 *
 * @property Org $org
 * @property Otd $otd
 * @property Person $person
 */
class PersonOrg extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'public.person_org';
    }

    public function fields(): array
    {
        //$fields = ArrayHelper::merge(parent::fields(), ['org', 'otd']);
        $fields = parent::fields();
        unset($fields['upd_opr'], $fields['upd_dt']);
        $fields['org'] = function ($model) {return $model->org;};
        $fields['otd'] = function ($model) {return $model->otd;};
        return $fields;
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            ['post', 'trim'],
            [['otd_id', 'post'], 'filter', 'filter' => [Person::class, 'set_null']],
            [['person_id', 'org_id'], 'required'],
            [['person_id', 'org_id', 'otd_id'], 'default', 'value' => null],
            [['person_id', 'org_id', 'otd_id'], 'integer'],
            [['post', 'upd_opr'], 'string'],
            [['org_id'], 'exist', 'skipOnError' => true, 'targetClass' => Organization::class, 'targetAttribute' => ['org_id' => 'org_id']],
            [['otd_id'], 'exist', 'skipOnError' => true, 'targetClass' => Otdel::class, 'targetAttribute' => ['otd_id' => 'otd_id']],
            [['person_id'], 'exist', 'skipOnError' => true, 'targetClass' => Person::class, 'targetAttribute' => ['person_id' => 'person_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'person_org_id' => 'Person Org ID',
            'person_id' => 'ID сотрудника',
            'org_id' => 'ID организации сотрудника',
            'otd_id' => 'ID подразделения сотрудника',
            'post' => 'Должность сотрудника',
            'upd_opr' => 'Upd Opr',
            'upd_dt' => 'Upd Dt',
        ];
    }

    /**
     * Gets query for [[Org]].
     */
    public function getOrg(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Organization::class, ['org_id' => 'org_id']);
    }

    /**
     * Gets query for [[Otd]].
     */
    public function getOtd(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Otdel::class, ['otd_id' => 'otd_id']);
    }

    /**
     * Gets query for [[Person]].
     */
    /*public function getPerson(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Person::class, ['person_id' => 'person_id']);
    }*/
}
