<?php
namespace app\controllers;

use app\models\Location;

class LocationController extends \root\controllers\BaseRestController
{
    public $modelClass = \app\models\Location::class;

    public function actions(): array
    {
        $actions = parent::actions();
        unset($actions['index']);
        return $actions;
    }
    public function actionIndex(): array
    {
        return  Location::find()->orderBy('location_name')->all();
    }
}
