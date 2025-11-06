<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\UMIDHeader;
use app\models\User;

class SiteController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex($message='notedited')
    {
       // $member = new \app\models\Member();
       // $countAll = $member->getMemberCount(0, 0, 'All');
        //$countLastYear = $member->getMemberCount("2017-01-01", "2017-12-31");
        
    	$members = UMIDHeader::find()->count();
    	
        return $this->render('index',[
        	'countAll'      => $members,
            'countLastYear' => 45,
        	'message' => $message
        ]);
    }

    /**
     * Login action.
     *
     * @return string
     */
    public function actionLogin()
    {
        
        $this->layout = 'main-login';
        if (!Yii::$app->user->isGuest) 
        {
            return $this->goHome();
        }


        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) 
        {
            return $this->goBack();
        }
        
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return string
     */
    public function actionLogout()
    {
        @session_regenerate_id(true);
        Yii::$app->user->logout();
        Yii::$app->getSession()->destroy();
        
        return $this->goHome();
    }
    
    public function actionChangePassword()
    {
    	$model = User::findOne(\Yii::$app->user->identity->id);
    	$model->prevPassword = $model->password;
    			
    	if ($model->load(Yii::$app->request->post())) {
    		
    		$model->password = $model->newPassword;
    		$model->scenario = 'change_pass';
    		
    		if($model->save())
    			return $this->redirect(['index', 'message' => 'edited']);
    		
    		else
    		{
    			return $this->render('changepassword', [
    					'model' => $model,
    			]);
    		}
    		
    		
    	} else {
    		
    		return $this->render('changepassword', [
    				'model' => $model,
    		]);
    	}
    	
    	
    	
    }

    /**
     * Displays contact page.
     *
     * @return string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }
}
