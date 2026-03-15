<?php
namespace app\controllers;

use app\models\Organization;

class OrganizationController extends \root\controllers\BaseRestController
{
    public $modelClass = \app\models\Organization::class;

    public function actions(): array
    {
        $actions = parent::actions();
        unset($actions['index']);
        return $actions;
    }
    public function actionIndex(): array
    {
        return  Organization::find()->orderBy('org_name')->all();
    }
}
