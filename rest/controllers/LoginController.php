<?php
namespace app\controllers;

use Yii;
use app\models\{Client, VUser};

class LoginController extends \root\controllers\BaseRestController
{
    public $modelClass = Client::class;

    public function actionLogin($name, $pass): void
    {
        $token = Yii::$app->request->get('t');
        if ($token) {
            $user = VUser::find()->where(['user_name' => $name, 'user_pass' => $pass])->one();
            if ($user) {
                $client = Client::find()->where(['client_token' => $token])->one();
                if ($client) {
                    $client->user_id = $user->user_id;
                    if ($client->update()) Yii::$app->response->setStatusCode(201);
                }
            }
        }
    }

    public function actionLogout(): void
    {
        $token = Yii::$app->request->get('t');
        if ($token) {
            $client = Client::find()->where(['client_token' => $token])->one();
            if ($client) {
                $client->user_id = null;
                if ($client->update()) Yii::$app->response->setStatusCode(204);
            }
        }
    }
}
