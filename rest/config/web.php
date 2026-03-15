<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db_pgsql.php';

$config = [
    'id' => 'resurs-rest',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'language' => 'ru-RU',
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => '8enSipRk2l6Kb3WzYDVv_O9raTnPFuhU',
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],
        ],
        'response' => [
            'formatters' => [
                'json' => [
                    'class' => 'yii\web\JsonResponseFormatter',
                    'prettyPrint' => YII_DEBUG,
                    'encodeOptions' => JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE,
                ],
            ],
        ],
        'cache' => [
            // 'class' => 'yii\caching\FileCache',
            'class' => 'yii\caching\DummyCache',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => true,
            // 'enableSession' => false,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@app/mail',
            'useFileTransport' => true,     // send all mails to a file by default.
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'flushInterval' => 1,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
                /*[
                    'class' => 'root\components\MyFileTarget',
//                    'class' => 'yii\log\FileTarget',
                    'exportInterval' => 1,
                    'levels' => ['info'],
                    'categories' => ['yii\db\*'],
                    'logFile' => '@app/runtime/logs/db.log',
                    'logVars' => [],
//                    'prefix' => function ($message) {
//                        if (strpos($message, 'pg_class')) { $message[0] = '----'; }
//                        return null;
//                    }
                ],*/
        
            ],
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'enableStrictParsing' => true,
            'showScriptName' => false,
            'rules' => [
                'POST person/login/<name:\w+>/<pass:\w+>' => 'login/login',
                'DELETE person/login' => 'login/logout',
                'OPTIONS person/login' => 'login/options',
                ['class' => 'yii\rest\UrlRule',
                    'controller' => 'person',
                    'extraPatterns' => [
                        'POST favorite/<user_id:\d+>' => 'set-favorite',
                        'DELETE favorite/<user_id:\d+>' => 'del-favorite',
                        'OPTIONS favorite/<user_id:\d+>' => 'options',
                    ],
                    'pluralize' => false,
                ],
                ['class' => 'yii\rest\UrlRule',
                    'controller' => ['person-org', 'person-phone', 'person-email', 'organization', 'otdel', 'location'],
                    'pluralize' => false,
                ],
            ],
        ],
        'db' => $db,
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        'allowedIPs' => ['127.0.0.1', '::1',],
    ];

//    $config['bootstrap'][] = 'gii';
//    $config['modules']['gii'] = [
//        'class' => 'yii\gii\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
//    ];
}

return $config;
