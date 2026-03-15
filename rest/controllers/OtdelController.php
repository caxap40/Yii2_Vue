<?php
namespace app\controllers;

use app\models\Otdel;

class OtdelController extends \root\controllers\BaseRestController
{
    public $modelClass = \app\models\Otdel::class;
    public function actions(): array
    {
        $actions = parent::actions();
        unset($actions['index']);
        return $actions;
    }
    public function actionIndex(): array
    {
        $r = \Yii::$app->request;

        $org_id = $r->get('org_id', -1);

        if ($org_id <= 0) { return ['error' => 'Не определен ID предприятия']; }
        return Otdel::find()->where('org_id=:org_id or org_id is null')->addParams([':org_id'=>$org_id])->orderBy('org_id, otd_name')->all();
    }
}
