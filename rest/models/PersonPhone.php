<?php
namespace app\models;

/**
 * This is the model class for table "phone".
 *
 * @property int $phone_id
 * @property int $phone_type 1-сотовый
 2-сотовый служебный
 3-городской
 4-внутренний
 * @property string $number Номер телефона
 * @property int $person_id ID сотрудника
 * @property int|null $location_id ID стандартного места
 * @property string|null $location_plus Произвольное место
 * @property string|null $upd_opr
 * @property string|null $upd_dt
 *
 * @property Location $location
 * @property Person $person
 */
class PersonPhone extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'public.phone';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            ['phone_type', function ($attribute/*, $param*/) {
                $result = $this->checkNumber();
                if ($result && !$this->hasErrors())  $this->addError($attribute, $this->checkNumber());
                if (!in_array($this->phone_type, [1,2]) && $this->location_id === null && !$this->hasErrors())  $this->addError($attribute, 'Не задано местонахождение телефона');
            }],
            ['number', function ($attribute/*, $param*/) {
                $result = $this->checkNumber();
                if ($result && !$this->hasErrors())  $this->addError($attribute, $this->checkNumber());
            }],
            ['location_id', function ($attribute/*, $param*/) {
                $result = $this->checkNumber();
                if ($result && !$this->hasErrors())  $this->addError($attribute, $this->checkNumber());
                if ($this->location_id == -1)  $this->setAttribute('location_id', null);
                if (!in_array($this->phone_type, [1,2]) && $this->location_id === null && !$this->hasErrors())  $this->addError($attribute, 'Не задано местонахождение телефона');
            }],
            ['person_id', 'required'],
            [['phone_type', 'person_id', 'location_id'], 'default', 'value' => null],
            [['person_id', 'location_id'], 'integer'],
//            ['number', 'string', 'min' => 4, 'max' => 10],
            ['number', 'string'],
            [['location_plus', 'upd_opr'], 'string'],
            ['location_plus', 'trim'],
            ['location_plus', 'filter', 'filter' => [Person::class, 'set_null']],
            ['upd_dt', 'safe'],
            [['location_id'], 'exist', 'skipOnError' => true, 'targetClass' => Location::class, 'targetAttribute' => ['location_id' => 'location_id']],
            [['person_id'], 'exist', 'skipOnError' => true, 'targetClass' => Person::class, 'targetAttribute' => ['person_id' => 'person_id']],
        ];
    }

    private function checkNumber()
    {
        if (preg_match('/[^\d]/', $this->number))  return 'Допустимы только цифры';
        switch ($this->phone_type) {
            case 1: case 2: if (strlen($this->number) <> 10) return 'Неверная длина номера';
                            else return false;
            case 3:         if (strlen($this->number) <> 6) {
                                if (strlen($this->number) <> 10) return 'Неверная длина номера';
                                else if ($this->number[0] == '9') return 'Номер похож на сотовый';
                                     else return false;
                            }
                            else return false;
            case 4:         if (strlen($this->number) <> 4) return 'Неверная длина номера';
                            else return false;
            default: return 'Неверно указан тип телефонного номера';
        }
    }

    public function fields(): array
    {
        $fields = parent::fields();
        unset($fields['upd_opr'], $fields['upd_dt']);
        $fields['location_name'] = function ($model) { return $model->location ? $model->location->location_name : null; };
        return $fields;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'phone_id' => 'Phone ID',
            'phone_type' => 'Тип телефона',
            'number' => 'Номер телефона',
            'person_id' => 'ID сотрудника',
            'location_id' => 'ID стандартного места',
            'location_name' => 'Название местоположения',
            'location_plus' => 'Произвольное место',
            'upd_opr' => 'Upd Opr',
            'upd_dt' => 'Upd Dt',
        ];
    }

    /**
     * Gets query for [[Location]].
     */
    public function getLocation(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Location::class, ['location_id' => 'location_id']);
    }

    /**
     * Gets query for [[Person]].
     */
    public function getPerson(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Person::class, ['person_id' => 'person_id']);
    }
}
