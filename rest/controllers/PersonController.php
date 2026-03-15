<?php
namespace app\controllers;

use Yii;
use root\controllers\BaseRestController;
use app\models\{Client, ClientData, Location, Organization, Otdel, Person, User, VClientData, VUserData, PersonOrg};
use yii\base\InvalidRouteException;
use yii\db\{Query, Expression, StaleObjectException};

class PersonController extends BaseRestController
{
    public $modelClass = Person::class;

    public function actions(): array
    {
        $actions = parent::actions();
        unset($actions['index'], $actions['view']);
        $actions['viewParent'] = [
            'class' => 'yii\rest\ViewAction',
            'modelClass' => $this->modelClass,
            'checkAccess' => [$this, 'checkAccess'],
        ];
        return $actions;
    }

    /**
     * @throws \Throwable
     * @throws StaleObjectException
     */
    public function actionIndex(): array
    {
        $rq = Yii::$app->request;

        $search = $rq->get('search');
        $page = max((int)$rq->get('page', 1), 1);
        $size = min(max((int)$rq->get('size', 6), 6), 100);
        $sort = $rq->get('sort', 'fam');
        $desc = (bool)$rq->get('desc', false);
        $orgs = $rq->get('orgs');
        $favorite = (bool)$rq->get('fav', false);
        $token = $rq->get('t');
//        $token = 'd91f96e374e6786e9d60a4e6ca66345c';

        switch ($sort) {
            case 'nam': $sort =  ['p.i' => $desc ? SORT_DESC : SORT_ASC, /*'r.org_name' => SORT_ASC*/]; break;
//            case 'org': $sort =  ['r.org_name' => $desc ? SORT_DESC : SORT_ASC, 'pp.f' => SORT_ASC]; break;
            default: $sort = ['p.f' => $desc ? SORT_DESC : SORT_ASC, /*'r.org_name' => SORT_ASC*/];
        }

        $persons_q = Person::find()->select('person_id')->alias('p');

        $user_name = '';
        $user_roles = [];
        if ($token) {
            $client = Client::find()->where(['client_token' => $token])->one();
            if ($client) {
                $client->last_used_dt = date(DATE_RFC822);
                $client->update();
            }
            else {
                $client = new Client;
                $client->client_token = $token;
                $client->last_used_dt = date(DATE_RFC822);
                if (!$client->insert()) $client = null;
            }
            if ($client) {
                if ($client->user_id) {
                    $user_roles = User::findOne($client->user_id)->roles;
                    $user_name = User::findOne($client->user_id)->user_name;
                    $favorite_q = VUserData::find()->select('CAST(param_value as int)')->where(['user_id' => $client->user_id, 'param_name' => 'favorite_person']);
                }
                else  $favorite_q = VClientData::find()->select('CAST(param_value as int)')->where(['client_id' => $client->client_id, 'param_name' => 'favorite_person']);
            }
        }

        if ($orgs) {
            $orgs_q = PersonOrg::find()->select('person_id')->alias('po')->where("po.org_id in($orgs)");
            if ($orgs_q) $persons_q->andWhere(['p.person_id' => $orgs_q]);
        }

        if ($favorite) $persons_q->andWhere(['p.person_id' => $favorite_q]);

        if ($search) $persons_q->andWhere(['or', ['ilike', 'p.f', $search], ['ilike', 'p.i', $search], ['ilike', 'p.o', $search]]);

        try {
            $pers_count = $persons_q->count();
        }
        catch (\Throwable $e) {
            return ['error', $e->__toString()];
        }
        $page_count = ceil($pers_count / $size);
        $new_page = min($page, $page_count);
        $persons_q->orderBy($sort)->offset(($new_page - 1) * $size)->limit($size);
        $persons_ids = $persons_q->column();

        if (isset($favorite_q))
            $favorite_q->select('(param_value is not null)::bool')->andWhere('CAST(param_value as int)=p.person_id');
        else
            $favorite_q = new Expression('false');

//        $sort = array_merge($sort, ['po.org_id' => SORT_ASC, 'h.phone_type' => SORT_ASC, 'e.email' => SORT_ASC,]);
        $edit_q = (new Query)->select(new Expression("public.f_enable_person_action('edit_person', :token)", [':token' => $token]));
        $persons_q = Person::find()->alias('p')
            ->select(['p.*', 'favorite' => $favorite_q, 'editable' => $edit_q])
            ->joinWith(['personOrgs.org', 'personOrgs.otd', 'phones.location', 'emails'])
            ->where(['p.person_id' => $persons_ids])
            ->orderBy($sort);
//        $sql = $persons_q->createCommand()->getRawSql();

        $persons_a = $persons_q->asArray()->all();

        foreach ($persons_a as &$p) {
            $p['orgs'] = &$p['personOrgs'];
            unset($p['personOrgs'], $p['upd_opr'], $p['upd_dt']);
            foreach ($p['orgs'] as &$o) {
                unset($o['upd_opr'], $o['upd_dt']);
                unset($o['org']['upd_opr'], $o['org']['upd_dt']);
                unset($o['otd']['upd_opr'], $o['otd']['upd_dt']);
            }
            foreach ($p['phones'] as &$h) {
                unset($h['upd_opr'], $h['upd_dt']);
                if (!$p['editable'] && $h['phone_type']==1) {
                    $h['number'] = 'XXXXXX' . substr($h['number'], 6, 4);
                    $h['masked'] = true;
                }
                else $h['masked'] = false;
            }
            foreach ($p['emails'] as &$e) {
                unset($e['upd_opr'], $e['upd_dt']);
            }
        }

        if ($page_count) {
            $pages[] = ['id' => -2, 'link' => 1, 'label' => '1'];
            $pages[] = ['id' => -1, 'link' => max(1, $new_page - 1), 'label' => '<'];
            for ($i = max(1, $new_page - 4); $i <= min($page_count, $new_page + 4); $i++) {
                $pages[] = ['id' => $i, 'link' => $i, 'label' => (string)$i, 'active' => $page == $i];
            }
            $pages[] = ['id' => $page_count, 'link' => min($page_count, $new_page + 1), 'label' => '>'];
            $pages[] = ['id' => 10000, 'link' => $page_count, 'label' => (string)$page_count];
        }
        else $pages = [];

        $result['persons'] = $persons_a;
        $result['pages'] = $pages;
        $result['orgs'] =  Organization::find()->select('org_id, org_name')->where('show = true')->all();
        $result['user_name'] = $user_name;
        $result['user_roles'] = $user_roles;

        return $result;
    }

    /**
     * @throws InvalidRouteException
     */
    public function actionView($id): array
    {
        $allow = false;
        $rq = Yii::$app->request;
        $rs = Yii::$app->response;
        $token = $rq->get('t');

        $allow = Yii::$app->db->createCommand("select public.f_enable_person_action('edit_person', :token)")->bindValue('token', $token)->queryScalar();

        if (!$allow) {
            $rs->setStatusCode(403);
            return ['Ошибка!', 'У вас недостаточно прав для редактирования'];
        }

        try {
            $person = $this->runAction('viewParent', ['id' => $id]);
        }
        catch (\Throwable $e) {
            if ($e instanceof yii\web\NotFoundHttpException) {
                $rs->setStatusCode(404);
                return ['Ошибка!', 'Сотрудник не найден'];
            }
        }

        $result['person'] = $person;
        $result['org_list'] = Organization::find()->select('org_id, org_name, org_name_short')->where('show = true')->orderBy('org_name')->all();
        $result['otd_list'] = array_merge([['otd_id' => null, 'otd_name' => '<нет>']],
            Otdel::find()->select('otd_id, otd_name, org_id')->orderBy('otd_name')->asArray()->all());
        $result['loc_list'] = array_merge([['location_id' => null, 'location_name' => '<нет>']],
            Location::find()->select('location_id, location_name')->orderBy('location_name')->asArray()->all());

        $user_roles = [];
        if ($token) {
            $client = Client::find()->where(['client_token' => $token])->one();
            if ($client && $client->user_id) {
                $user_roles = User::findOne($client->user_id)->roles;
            }
        }
        $result['user_roles'] = $user_roles;

        return $result;
    }

    public function actionSetFavorite($user_id): void
    {
        $token = Yii::$app->request->get('t');
        if ($token) {
            $client = Client::findOne(['client_token' => $token]);
            if ($client) {
                $cd = new ClientData;
                $cd->client_id = $client->user_id ?: $client->client_id;
                $cd->param_name = 'favorite_person';
                $cd->param_value = $user_id;
                $cd->is_user = (bool)$client->user_id;
                if ($cd->save()) Yii::$app->response->setStatusCode(201);
            }
        }
    }

    public function actionDelFavorite($user_id): void
    {
        $token = Yii::$app->request->get('t');
        if ($token) {
            $client = Client::findOne(['client_token' => $token]);
            if ($client) {
                $cd = ClientData::deleteAll(
                    ['client_id' => $client->user_id ?: $client->client_id,
                        'param_name' => 'favorite_person',
                        'param_value' => $user_id,
                        'is_user' => (bool)$client->user_id,
                    ]);
                if ($cd) Yii::$app->response->setStatusCode(204);
            }
        }
    }

    /*public function checkAccess($action, $model=null, $params=[])
    {
        return true;
    }*/
}
