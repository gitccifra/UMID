<?php

namespace app\controllers;

use Yii;
use app\models\UMIDActiveBranch;
use app\models\UMIDActiveBranchSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\UMIDBranchTransactions;

/**
 * UmidactivebranchController implements the CRUD actions for UMIDActiveBranch model.
 */
class UmidactivebranchController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all UMIDActiveBranch models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new UMIDActiveBranchSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single UMIDActiveBranch model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new UMIDActiveBranch model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new UMIDActiveBranch();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }
    
    public function actionCreateTempBranch()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	
    		
    	if(isset($_POST))
    	{
    		$model = new UMIDActiveBranch();
    		
    		$connection = \Yii::$app->db;
    		$transaction = $connection->beginTransaction();
    		
    		
    		$newbranch =json_decode($_POST['branchdata']);
    		$model->attributes = (array)$newbranch;
    		$model->updated_by = \Yii::$app->user->identity->username;
    		$model->date_updated = date('Y-m-d H:i:s');
    		$model->approved_by = '';
    		$model->scenario='insert';
    		$mdlBranchTran = new UMIDBranchTransactions();
    		$mdlBranchTran->fk_umid = $model->fk_umid;
    		$mdlBranchTran->transaction_date = date('Y-m-d H:i:s');
    		$mdlBranchTran->transaction_type = 'NEWMEM';
    		$mdlBranchTran->requested_by = \Yii::$app->user->identity->username;
    		$mdlBranchTran->date_requested = date('Y-m-d H:i:s');
    		$mdlBranchTran->approved_by = '';
    		$mdlBranchTran->remarks = '-';
    		$mdlBranchTran->branch_code = $model->branch_code;
    		

	    	try {
	    		$errors = array();
	    		
	    		
	    		if($model->save() && $mdlBranchTran->save())
	    		{
	    			$transaction->commit();
	    			return  [
	    					'status' => 'okay',
	    			];
	    		}
	    		
	    		else
	    		{
	    			$transaction->rollback();
	    			$errors['umid_branch'] = $model->errors;
	    			$errors['umid_branchtran'] = $mdlBranchTran->errors;
	    			
	    			return [
	    					'status' => 'bad',
	    					'error' => $errors
	    			];
	    		}
	    		
		    	} catch (\Exception $e) {
		    		return [
		    				'status' => 'errorbad',
		    				'errorc' => $e->getMessage()
		    		];
		    		
		    	}
    	}
    	
    }

    /**
     * Updates an existing UMIDActiveBranch model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing UMIDActiveBranch model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the UMIDActiveBranch model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return UMIDActiveBranch the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = UMIDActiveBranch::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
