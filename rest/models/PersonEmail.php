<?php
namespace app\models;

/**
 * This is the model class for table "email".
 *
 * @property int $email_id
 * @property string|null $email Адрес электронной почты
 * @property int $person_id Сотрудник, чья почта
 * @property string|null $upd_opr
 * @property string|null $upd_dt
 *
 * @property Person $person
 */
class PersonEmail extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'public.email';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
//            ['email', 'filter', 'filter' => [Person::class, 'set_null']],
            [['person_id'], 'required'],
            [['person_id'], 'default', 'value' => null],
            [['person_id'], 'integer'],
            [['upd_opr'], 'string'],
            [['upd_dt'], 'safe'],
            ['email', 'email'],
//            ['email', 'trim'],
            [['person_id'], 'exist', 'skipOnError' => true, 'targetClass' => Person::class, 'targetAttribute' => ['person_id' => 'person_id']],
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
            'email_id' => 'Email ID',
            'email' => 'Почтовый адрес',
            'person_id' => 'Сотрудник, чья почта',
            'upd_opr' => 'Upd Opr',
            'upd_dt' => 'Upd Dt',
        ];
    }

    /**
     * Gets query for [[Person]].
     */
    public function getPerson(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Person::class, ['person_id' => 'person_id']);
    }
}
