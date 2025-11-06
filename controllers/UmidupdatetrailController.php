<?php

namespace app\controllers;

use Yii;
use app\models\UMIDUpdateTrail;
use app\models\UMIDUpdateTrailSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\UMIDHeader;
use app\models\UMIDActiveBranch;
use app\models\UMIDAuditLogs;
use app\models\UMIDDependents;
use app\models\UMIDHeaderApproval;
use app\models\UMIDIdentificationDetails;
use app\models\UMIDVehicles;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;

/**
 * UmidupdatetrailController implements the CRUD actions for UMIDUpdateTrail model.
 */
class UmidupdatetrailController extends Controller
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
    
    
    public function beforeAction($action)
    {
    	if ($action->id == 'update-branch-account' || $action->id == 'provide-data' || $action->id == 'sync-unsynced'
    			|| $action->id == 'reclass-profile' || $action->id == 'alter-mem-type' || $action->id == 'backdoor-update-umid-profile'
    		) {
    		$this->enableCsrfValidation = false;
    	}
    	
    	else $this->enableCsrfValidation = true;
    	
		$username = isset(\Yii::$app->user->identity->username) ? \Yii::$app->user->identity->username : 'icas';
		$request = Yii::$app->request;
		$params = $request->get();
		array_push($params, $request->post());
		$finalParams = Json::encode([
			'action'=>'umidupdatetrail'.'/'.$action->id,
			'parameters'=>$params
		], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

		if (strlen($finalParams)>400)
		$finalParams = substr($finalParams, 0, 400);

		$model = new UMIDAuditLogs();
		$model->fk_username = $username;
		$model->operation = $finalParams;
		$model->source_ip = Yii::$app->request->userIP;
		$model->row_version = date('Y-m-d H:i:s');
		$model->save();

    	return parent::beforeAction($action);
    }
    
    public function actionMemberData($umid)
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	$qry="select top 1 * from _umidheader where umid = '".$umid."'";
    	$connection = Yii::$app->db;
    	$command = $connection->createCommand($qry);
    	$result = $command->queryOne();
    	
    	$qry="select *, case IsPrimary when 0 then 2 else IsPrimary end as Contingent from _UMIDDependents where fk_UMID='".$umid."'";
    	$connection = Yii::$app->db;
    	$command = $connection->createCommand($qry);
    	$result2 = $command->queryAll();
    	
    	$qry="select * from _UMIDVehicles where FK_UMID='".$umid."'";
    	$connection = Yii::$app->db;
    	$command = $connection->createCommand($qry);
    	$result3 = $command->queryAll();
    	
    	$qry="select * from _UMIDIdentificationDetails where fk_UMID='".$umid."'";
    	$connection = Yii::$app->db;
    	$command = $connection->createCommand($qry);
    	$result4 = $command->queryAll();
    	
    	$retval =
    	['memberInfo' => $result,
    			'vehicless' => $result3,
    			'dependents' => $result2,
    			'IdentificationCentral' => $result4
    	];
    	
    	
    	return $retval;
    	
    }
    
    public function actionReclassProfile()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	if(isset($_POST)){
    		
    		try {
    			//for branch account
    			$modelBranch = new UMIDActiveBranch();
    			 $modelBranch->fk_umid = $_POST['umid'];
    			 $modelBranch->mem_type = $_POST['memtype']== "0" ? "15" : $_POST['memtype']; //15 is associate member type in umid
    			 $modelBranch->customer_id = $_POST['customerid'];
    			 $modelBranch->date_entry = date('Y-m-d H:i:s');
    			 $modelBranch->status = 'APPROVED';
    			 $modelBranch->mem_status = 'ACTIVE';
    			 $modelBranch->branch_code= $_POST['branchcode'];
    			 $modelBranch->scenario='insert';
    			 
    			 if(!$modelBranch->save())
    			 {
    			 
    			 	return [
    					'status'=>'unsaved',
    					'message'=>'Did not synced to UMID branch account. Kindly check Profile existence in UMID.'
    					];
    			 
    			 }  
    			
    			//get dependents first
    			$command = Yii::$app->db->createCommand("select DependentsID as umid_id
														,[DepLastName]
													      ,[DepFirstName]
													      ,[DepMiddleName]
													      ,[Relationship]
													      ,[Gender]
													      ,[Birthdate]
													      ,[Profession]
													      ,[IsBeneficiary]
													      ,[IsDependent]
													      ,[IsGuardian]
													      ,[depUMID]
													      ,[civilstatus]
													      ,[isdeceased]
													      ,[occupation]
													      ,[ContactDetails]
														  ,[IsPrimary]
													      from _umiddependents
														 where fk_UMID='".$_POST['umid']."'");
    			$mdlDependents = $command->queryAll();
    			
    			
    			//get the IDs
    			$command = Yii::$app->db->createCommand("SELECT [IndexId] as umid_id
					      ,[BranchID]
					      ,[IdentificationTypeID]
					      ,[IDNumber]
					      ,[IsLifeTime]
					      ,[DateIssued]
					      ,[DateExpiry]
					      ,[IsUsed]
					      ,[Createdby]
					      ,[DateCreated]
					      ,[UpdatedBy]
					      ,[DateUpdated]
					      ,[Row_Version]
					  FROM [_UMIDIdentificationDetails] where fk_UMID='".$_POST['umid']."'");
    			$mdlIds = $command->queryAll();
    			
    			$command = Yii::$app->db->createCommand("SELECT [ID] as umid_id
					      ,[VEHICLE_TYPE]
					      ,[PLATE_NUMBER]
					      ,[IS_ACTIVE]
					      ,[DATETIME_ADDED]
					  FROM [_UMIDVehicles] where FK_UMID='".$_POST['umid']."'");
    			$mdlVehicles = $command->queryAll();
    			
    			
    			
    			
    			$retval = [
    					
    					'returndependents' => $mdlDependents,
    					'returnids' => $mdlIds,
    					'returnvehicles' => $mdlVehicles
    			];
    			
    			return [
    					'status'=>'saved',
    					'message'=>json_encode($retval, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE)
    			];
    			
    			
    		} catch (\Exception $e) {
    			
    			return [
    					'status'=>'unsaved',
    					'message'=>$e->getMessage()
    			];
    		}
    		
    		
    	}
    }
    
    
    public function actionAlterMemType()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	if(isset($_POST)){
    		
			$withdrawalType = isset($_POST['withdrawalType']) ? $_POST['withdrawalType'] : '-';
			$withdrawalDescription = isset($_POST['withdrawalSubReason']) ? $_POST['withdrawalSubReason'] : '-';

    		try {
    			$branchMembership = UMIDActiveBranch::find()->where(['customer_id'=>$_POST['customerid'], 'branch_code'=>$_POST['branchcode'], 'mem_status'=>'ACTIVE'])->one();
    			//change status to inactive
    			$connection = \Yii::$app->db;
    			$transaction = $connection->beginTransaction();
    			
    			
    			$command = Yii::$app->db->createCommand("select * from 
							(
							select * from membershipstatus
							where membershipstatus in (1,3,4,12,15,16,18,17)
							)fsd
							where membershipstatus = ".$_POST['memstatus']);
				$memstatus = $command->queryOne();
    			

    			if($branchMembership!=null)
    			{
    				$sent_mem_type = $_POST['newmemtype'] == "0" ? "15" : $_POST['newmemtype'];
    				
    				if($branchMembership->mem_type!=$sent_mem_type && $branchMembership->mem_status=='ACTIVE')
    				{
    					
    					
    					$branchMembership->mem_status='Close - ICASUpdate';
    					$branchMembership->updated_by = $_POST['updatedby'];
    					$branchMembership->date_updated = date('Y-m-d');
    					$branchMembership->approved_by = $_POST['approvedby'];
    					$branchMembership->date_approved = date('Y-m-d');
						$branchMembership->transaction_type = $withdrawalType;
						$branchMembership->transaction_description = $withdrawalDescription;
    					
    					if(!$branchMembership->save())
    					{
    						
    						$transaction->rollBack();
    						$errmsg = http_build_query($branchMembership->errors);
    						
    						return [
    								'status' => 'failed',
    								'message' => str_replace("%5B0%5D=", ": ", str_replace("+"," ",$errmsg))
    								
    								
    						];
    					}
    					
    					else
    					{
    						
    						
    						
    						$newBranchMemType = new UMIDActiveBranch();
    						$newBranchMemType->fk_umid = $branchMembership->fk_umid;
    						$newBranchMemType->mem_type = $_POST['newmemtype'] == "0" ? "15" : $_POST['newmemtype'];
    						$newBranchMemType->mem_status = 'ACTIVE';
    						$newBranchMemType->customer_id = $_POST['customerid'];
    						$newBranchMemType->date_entry = date('Y-m-d');
    						$newBranchMemType->status = 'APPROVED';
    						$newBranchMemType->branch_code = $_POST['branchcode'];
    						$newBranchMemType->encoded_by = $_POST['updatedby'];
    						$newBranchMemType->date_encoded = date('Y-m-d');
    						$newBranchMemType->updated_by = $_POST['updatedby'];
    						$newBranchMemType->date_updated = date('Y-m-d');
    						$newBranchMemType->approved_by = $_POST['approvedby'];
    						$newBranchMemType->date_approved = date('Y-m-d');
    						$newBranchMemType->scenario='insert';
    						
    						if(!$newBranchMemType->save())
    						{
    							$transaction->rollBack();
    							$errmsg = http_build_query($newBranchMemType->errors);
    							
    							return [
    									'status' => 'failed',
    									'message' => str_replace("%5B0%5D=", ": ", str_replace("+"," ",$errmsg))
    									
    									
    							];
    							
    						}
    						
    						else
    						{
    							$transaction->commit();
    							return [
    									'status'=>'saved',
    									'message'=>'Successfully Updated membership type to UMID'
    							];
    						}
    						
    						
    						
    					}
    					
    					
    				}
    				
    				else if($memstatus!==false)
    				{
    					$branchMembership->mem_status='Close - ICASUpdate';
    					$branchMembership->updated_by = $_POST['updatedby'];
    					$branchMembership->date_updated = date('Y-m-d');
    					$branchMembership->approved_by = $_POST['approvedby'];
    					$branchMembership->date_approved = date('Y-m-d');
						$branchMembership->transaction_type = $withdrawalType;
						$branchMembership->transaction_description = $withdrawalDescription;
    					
    					if(!$branchMembership->save())
    					{
    						
    						$transaction->rollBack();
    						$errmsg = http_build_query($branchMembership->errors);
    						
    						return [
    								'status' => 'failed',
    								'message' => str_replace("%5B0%5D=", ": ", str_replace("+"," ",$errmsg))
    								
    								
    						];
    					}
    					
    					else
    					{
    						$transaction->commit();
    						return [
    								'status'=>'saved',
    								'message'=>'Successfully Updated membership type to UMID'
    						];
    					}
    				}

					else if ($memstatus==false) {
							return [
								'status'=>'saved',
								'message'=>'empty'
							];
						// start here
						// if(!$branchMembership==null)
						//  {
						// 	return [
						// 		'status'=>'saved',
						// 		'message'=>'empty'
						// 	];
						//  }
						
						// $newBranchMemType = new UMIDActiveBranch();
						// $newBranchMemType->fk_umid = $branchMembership->fk_umid;
						// $newBranchMemType->mem_type = $_POST['newmemtype'] == "0" ? "15" : $_POST['newmemtype'];
						// $newBranchMemType->mem_status = 'ACTIVE';
						// $newBranchMemType->customer_id = $_POST['customerid'];
						// $newBranchMemType->date_entry = date('Y-m-d');
						// $newBranchMemType->status = 'APPROVED';
						// $newBranchMemType->branch_code = $_POST['branchcode'];
						// $newBranchMemType->encoded_by = $_POST['updatedby'];
						// $newBranchMemType->date_encoded = date('Y-m-d');
						// $newBranchMemType->updated_by = $_POST['updatedby'];
						// $newBranchMemType->date_updated = date('Y-m-d');
						// $newBranchMemType->approved_by = $_POST['approvedby'];
						// $newBranchMemType->date_approved = date('Y-m-d');
						// $newBranchMemType->scenario='insert';
						
						// if(!$newBranchMemType->save())
						// {
						// 	$transaction->rollBack();
						// 	$errmsg = http_build_query($newBranchMemType->errors);
							
						// 	return [
						// 			'status' => 'failed',
						// 			'message' => str_replace("%5B0%5D=", ": ", str_replace("+"," ",$errmsg))
									
									
						// 	];
							
						// }
						
						// else
						// {
						// 	$transaction->commit();
						// 	return [
						// 			'status'=>'saved',
						// 			'message'=>'Successfully Updated membership type to UMID'
						// 	];
						// }
						// end here
					}
    				
    				
    				
    				else
    				{
    					$transaction->rollBack();
    					
    					return [
    							'status'=>'saved',
    							'message'=>'Member is already has this membership type in UMID'
    					];
    				}
    				
    				

    				
    			}
    			
    			else
    			{
    			
    				
    				
    			 if($memstatus==false)
    			 {  
    			 	$getUMID = UMIDActiveBranch::find()->where(['customer_id'=>$_POST['customerid'], 'branch_code'=>$_POST['branchcode']])->one();
    			 	
    			 	if($getUMID==false)
    			 		return [
    			 				'status'=>'saved',
    			 				'message'=>'empty'
    			 		];
    			 	
    			 	$newBranchMemType = new UMIDActiveBranch();
    			 	$newBranchMemType->fk_umid = $getUMID->fk_umid;
    			 	$newBranchMemType->mem_type = $_POST['newmemtype'] == "0" ? "15" : $_POST['newmemtype'];
    			 	$newBranchMemType->mem_status = 'ACTIVE';
    			 	$newBranchMemType->customer_id = $_POST['customerid'];
    			 	$newBranchMemType->date_entry = date('Y-m-d');
    			 	$newBranchMemType->status = 'APPROVED';
    			 	$newBranchMemType->branch_code = $_POST['branchcode'];
    			 	$newBranchMemType->encoded_by = $_POST['updatedby'];
    			 	$newBranchMemType->date_encoded = date('Y-m-d');
    			 	$newBranchMemType->updated_by = $_POST['updatedby'];
    			 	$newBranchMemType->date_updated = date('Y-m-d');
    			 	$newBranchMemType->approved_by = $_POST['approvedby'];
    			 	$newBranchMemType->date_approved = date('Y-m-d');
    			 	$newBranchMemType->scenario='insert';
    			 	
    			 	if(!$newBranchMemType->save())
    			 	{
    			 		$transaction->rollBack();
    			 		$errmsg = http_build_query($newBranchMemType->errors);
    			 		
    			 		return [
    			 				'status' => 'failed',
    			 				'message' => str_replace("%5B0%5D=", ": ", str_replace("+"," ",$errmsg))
    			 				
    			 				
    			 		];
    			 		
    			 	}
    			 	
    			 	else
    			 	{
    			 		$transaction->commit();
    			 		return [
    			 				'status'=>'saved',
    			 				'message'=>'Successfully Updated membership type to UMID'
    			 		];
    			 	}
    			  }
    				
    				
    				return [
    						'status'=>'saved',
    						'message'=>'empty'
    				];
    			}
    			
    			
    			
    		} catch (\Exception $e) {
    			$transaction->rollBack();
    			return [
    					'status'=>'failed',
    					'message'=>$e->getMessage()
    			];
    		}
    	
    	}
    	
    }
    
    public function actionSyncUnsynced()
    {
    	/*
    	 * This function's sole purpose is to sync
    	 * the unsynced Profiles from the users' local ICAS to
    	 * UMID Central database.
    	 * 					--Author: Harold 10/28/2019
    	 */
    	
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	if(isset($_POST)){
    		$umidpersonal = json_decode($_POST['personalparam']);
    		$umiddependents = json_decode($_POST['dependentsparam']);
    		$umidid = json_decode($_POST['idparam']);
    		$umidvehicle = json_decode($_POST['vehicleparam']);
    		
    		$umidarraypersonal = (array)$umidpersonal[0];
    		$umidarraydependents = (array)$umiddependents;
    		$umidarrayid = (array)$umidid;
    		$umidarrayvehicle = (array)$umidvehicle;
    	
    		$umidpersonaldetails = $umidarraypersonal;
    		
    		//return values
    		$family_ids = [];
    		$id_ids = [];
    		$vehicle_ids = [];
    		
    	//	return $umidarraypersonal;
    		
    		$model = new UMIDHeader();
    		
    		$totalCount = $model->findBySql("select umid from _umidheader where left(umid,4)='".date('Y')."'")->count();
    		$connection = \Yii::$app->db;
    		$transaction = $connection->beginTransaction();
    		
    		$model->attributes = $umidpersonaldetails;
    		if(!isset($model->preferredMailing) or $model->preferredMailing==null)
    		{
    			$model->preferredMailing = 1;
    		}
    		if(!isset($model->residenceType) or $model->residenceType==null)
    		{
    			$model->residenceType= 1;
    		}
    		if(!isset($model->salaryType) or $model->salaryType==null)
    		{
    			$model->salaryType = 1;
    		}
    		if(!isset($model->position) or $model->position==null)
    		{
    			$model->position= 51;
    		}
    		if(!isset($model->segment) or $model->segment==null)
    		{
    			$model->segment= "0";
    		}
    		if(!isset($model->landBased) or $model->landBased==null)
    		{
    			$model->landBased= 0;
    		}
    		if(!isset($model->seaBased) or $model->seaBased==null)
    		{
    			$model->seaBased= 0;
    		}
    		if(!isset($model->dateHired) or $model->dateHired==null)
    		{
    			$model->dateHired = "1/1/1900";
    		}
    		if(!isset($model->regularization) or $model->regularization==null)
    		{
    			$model->regularization = "1/1/1900";
    		}
    		if(!isset($model->businessDateStart) or $model->businessDateStart==null)
    		{
    			$model->businessDateStart = "1/1/1900";
    		}
    		if(!isset($model->businessType) or $model->businessType==null)
    		{
    			$model->businessType= 51;
    		}
    		if(!isset($model->incomeBracket) or $model->incomeBracket==null)
    		{
    			$model->incomeBracket= 1;
    		}
    		if(!isset($model->occupationStatus) or $model->occupationStatus==null)
    		{
    			$model->occupationStatus= 7;
    		}
    		if(!isset($model->sourceIncome) or $model->sourceIncome==null)
    		{
    			$model->sourceIncome= 6;
    		}
    		
    		if($model->extensionname==null)
    		{
    			$model->extensionname = "";
    		}
    		
    		$model->umid = date('Y').'-'.str_pad($totalCount + 200000+1, 6, '0', STR_PAD_LEFT);
    		$model->scenario = 'uploadumid';
    		
    		
    	
    		
    		$error = array();
    		
    		try {
    			if(!$model->save())
    			{
    				
    				
    				
    				
    				$error['umid'] = $model->errors;
    				
    				$transaction->rollBack();
    				$errmsg = http_build_query($error['umid']);
    				
    				return [
    						'status' => 'failed',
    						'message' => str_replace("%5B0%5D=", ": ", str_replace("+"," ",$errmsg))
    						
    				];
    				
    				
    			}
    		} catch (\Exception $e) {
    			return [
    					'status'=>'failed',
    					'message'=>$e->getMessage()
    			];
    		}
    		
    	
    		
    		//for vehicles
    		foreach ($umidarrayvehicle as $row)
    		{
    			$mdlVehicle = new UMIDVehicles();
    			$mdlVehicle->FK_UMID = $model->umid;
    			$mdlVehicle->VEHICLE_TYPE = $row->VEHICLE_TYPE;
    			$mdlVehicle->PLATE_NUMBER = $row->PLATE_NUMBER;
    			$mdlVehicle->IS_ACTIVE = $row->IS_ACTIVE;
    			$mdlVehicle->DATETIME_ADDED = $row->DATETIME_ADDED;
    			
    			if(!$mdlVehicle->save(false))
    			{
    				$error['vehicle'] = $mdlVehicle->errors;
    				
    				$transaction->rollBack();
    				$errmsg = http_build_query($error['vehicle']);
    				
    				return [
    						'status' => 'failed',
    						'message' => str_replace("%5B0%5D=", ": ", str_replace("+"," ",$errmsg))	
    				];
    				
    				break;
    				
    				
    			}
    			
    			else  {
    				$push_vehicle = [
    						'icas_id' => $row->ID,
    						'umid_id' => $mdlVehicle->ID
    				];
    				
    				array_push($vehicle_ids, $push_vehicle);
    				unset($mdlVehicle);
    			}
    			
    		} 
    		
    		
    		
    		//for identification
    		foreach ($umidarrayid as $row)
    		{
    			$mdlIdentification = new UMIDIdentificationDetails();
    			$mdlIdentification->BranchID = $row->BranchID;
    			$mdlIdentification->fk_UMID = $model->umid;
    			$mdlIdentification->IdentificationTypeID = $row->IdentificationTypeID=="0" ? 22 : $row->IdentificationTypeID;
    			$mdlIdentification->IDNumber = $row->IDNumber;
    			$mdlIdentification->IsLifeTime = $row->IsLifeTime == 'YES' ? 1 : 0;
    			$mdlIdentification->DateIssued  = $row->DateIssued;
    			$mdlIdentification->DateExpiry = $row->DateExpiry;
    			$mdlIdentification->IsUsed = $row->IsUsed == 'YES' ? 1 : 0;
    			$mdlIdentification->Createdby = "hcalio";
    			$mdlIdentification->DateCreated = $row->DateCreated;
    			$mdlIdentification->UpdatedBy = "hcalio";
    			$mdlIdentification->DateUpdated	 = $row->DateUpdated;
    			$mdlIdentification->Row_Version = $row->Row_Version;
    			
    			if(!$mdlIdentification->save(false))
    			{
    				$error['identification'] = $mdlIdentification->errors;
    				
    				$transaction->rollBack();
    				$errmsg = http_build_query($error['identification']);
    				
    				return [
    						'status' => 'failed',
    						'message' => str_replace("%5B0%5D=", ": ", str_replace("+"," ",$errmsg))
    						
    						
    				];
    				
    				break;
    				
    			}
    			
    			else 
    			{
    				$push_id = [
    					'icas_id' => $row->IndexId,
    					'umid_id' => $mdlIdentification->IndexId
    				];
    				
    				array_push($id_ids, $push_id);
    				unset($mdlIdentification);
    			}
    			
    		}
    		
    		
    		
    		
    		//for dependents
    		foreach($umidarraydependents as $row)
    		{
    			$mdlFamily	= new UMIDDependents();
    			
				//clean the dependents details
    			if (strpos(strtolower($row->Gender), 'female') > -1) 
    			{
    				$row->Gender = 1;
    			}
    			
    			elseif(strpos(strtolower($row->Gender), 'male') > -1)
    			{
    				$row->Gender = 0;
    			}
    			
    			elseif(!is_numeric($row->Gender))
    			{
    				$row->Gender = 0;
    			}
    		
    			
    			if (strpos(strtolower($row->isdeceased), 'yes') !== false)
    			{
    				$row->isdeceased= 1;
    			}
    			
    			elseif (strpos(strtolower($row->isdeceased), 'no') !== false)
    			{
    				$row->isdeceased= 0;
    			}
    			
    			elseif (strpos(strtolower($row->isdeceased), 'true') !== false)
    			{
    				$row->isdeceased= 1;
    			}
    			
    			elseif (strpos(strtolower($row->isdeceased), 'false') !== false)
    			{
    				$row->isdeceased= 0;
    			}
    			
    			elseif(!is_numeric($row->isdeceased))
    			{
    				$row->isdeceased= 0;
    			}
    			
    			
    			
    			$mdlFamily->DepFirstName = $row->DepFirstName;
    			$mdlFamily->DepLastName = $row->DepLastName;
    			$mdlFamily->DepMiddleName = $row->DepMiddleName;
    			$mdlFamily->Gender = $row->Gender;
    			$mdlFamily->Birthdate = $row->Birthdate;
    			$mdlFamily->Profession = 51;
    			$mdlFamily->IsBeneficiary = $row->IsBeneficiary ? 1 : 0;
    			$mdlFamily->IsDependent = $row->IsDependent ? 1 : 0;
    			$mdlFamily->IsGuardian = $row->IsGuardian ? 1 : 0;
    			$mdlFamily->civilstatus = is_numeric($row->civilstatus) ? $row->civilstatus : 4;
    			$mdlFamily->isdeceased = $row->isdeceased;
    			$mdlFamily->occupation = 51;
    			$mdlFamily->ContactDetails = $row->ContactDetails;
    			$mdlFamily->Relationship = $row->Relationship;
    			$mdlFamily->depUMID = '';
    			$mdlFamily->fk_UMID = $model->umid;
    			
    			
    			if(!$mdlFamily->save(false))
    			{
    				$error['family'] = $mdlFamily->errors;
    				
    				$transaction->rollBack();
    				$errmsg = http_build_query($error['family']);
    				
    				return [
    						'status' => 'failed',
    						'message' => str_replace("%5B0%5D=", ": ", str_replace("+"," ",$errmsg))
    						
    						
    				];
    				
    				break;
    				
    			}
    			
    			else  {
    				$push_dependent = [
    						'icas_id' => $row->DependentsID,
    						'umid_id' => $mdlFamily->DependentsID
    				];
    				
    				array_push($family_ids, $push_dependent);
    				unset($mdlFamily);
    			
    			}
    		}

			//check status if valid for 
    		$inactiveStatuses = [1,3,4,12,15,16,18,17];

			$isActive = !in_array($umidpersonaldetails['membershipstatus'], $inactiveStatuses);


    		//for branch account
    		$modelBranch = new UMIDActiveBranch();
    		$modelBranch->fk_umid = $model->umid;    		
    		$modelBranch->customer_id = $umidarraypersonal['customerid'];
    		$modelBranch->mem_type = $umidarraypersonal['typeofmembeship'] == "0" ? "15" : $umidarraypersonal['typeofmembeship']; //15 is associate member type in umid
    		$modelBranch->date_entry = date('Y-m-d H:i:s');
    		$modelBranch->status = 'APPROVED';
    		$modelBranch->mem_status = $isActive ? 'ACTIVE' : 'Close - Inactive';
    		$modelBranch->branch_code= $umidarraypersonal['branchcode'];
    		$modelBranch->scenario='insert';
    		
    		if(!$modelBranch->save())
    		{
    			
    			$error['umidbranch'] = $modelBranch->errors;

    		}
    		
    		
    		if(count($error)>=1)
    		{
    			$transaction->rollBack();
    			$errmsg = http_build_query($error['umid'])." ".http_build_query($error['umidbranch']);
    			
    			return [
    					'status' => 'failed',
    					'message' => str_replace("%5B0%5D=", ": ", str_replace("+"," ",$errmsg))
    					
    					
    			];
    			
    		}
    		
    		else
    		{
    			$transaction->commit();
    			
    			$retval = [
    					'umidID' => [
    							'umid_id'=>$model->umid
    					],
    					'returndependents' => $family_ids,
    					'returnids' => $id_ids,
    					'returnvehicles' => $vehicle_ids
    			]; 
    			
    			return [
    					'status'=>'saved',
    					'message'=>json_encode($retval, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE)
    			];
    		}

    	}
    	
    	else
    	{
    		return [
    			'status'=>'not post',
    			'message'=>'im a sample data'
    		];
    	}
    	
    	
    	
    }
    
    public function actionUpdateBranchAccount()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	try {
    		
    		$model = new UMIDActiveBranch();
    		$model->fk_umid = $_POST['umid'];
    		$model->mem_type = $_POST['memtype'] == "0" ? "15" : $_POST['memtype']; //15 is associate member type in umid
    		$model->customer_id = $_POST['customerid'];
    		$model->date_entry = date('Y-m-d H:i:s');
    		$model->status = 'APPROVED';
    		$model->mem_status = 'ACTIVE';
    		$model->branch_code= $_POST['branchcode'];
    		$model->scenario='insert';
    		
    		if($model->save())
    		{
    			return [
    					'status' => 'saved',
    					'message' => 'Data successfully linked to UMID.'
    					
    			];
    			
    		}
    		
    		else
    		{
    			$errmsg = http_build_query($model->errors);
    			return [
    					'status' => 'notsaved',
    					'message' => str_replace("+"," ",$errmsg)
    			];
    		}
    		
    	} catch (\Exception $e) {
    		return [
    				'status' => 'notsavedallow',
    				'message' => $e->getMessage().". IMPORTANT!!: manually add Mem. Type to UMID Facility"
    		];
    	}
    	
    }

	public function actionBackdoorUpdateUmidProfile() {
		\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
		
		if (isset($_POST)) {

		} else {
			return [
				'status'=>'bad',
				'message'=>'POST Request is empty'
			];
		}

		$activeBranch = UMIDActiveBranch::find()->where(['customer_id'=>$_POST['customerid']])->with('fkUm')->one();

		$umidToUpdate = new UMIDHeaderApproval();
	    $umidToUpdate->attributes = ArrayHelper::toArray($activeBranch->fkUm);

		if (isset($_POST['lastname'])) {
			if($_POST['lastname']!=='')
			$umidToUpdate->lastname = $_POST['lastname'];
		}

		if (isset($_POST['middlename'])) {
			if($_POST['middlename']!=='')
			$umidToUpdate->middlename = $_POST['middlename'];
		}
		
		if (isset($_POST['mobilenumber']))
		$umidToUpdate->mobileNumber = $_POST['mobilenumber'];

		if (isset($_POST['civilstatus']))
		$umidToUpdate->civilstatus = $_POST['civilstatus'];


		$umidToUpdate->homeNumber = $umidToUpdate->homeNumber ?? '';
		$umidToUpdate->contactNoEmployer = $umidToUpdate->contactNoEmployer ?? '00';
		$umidToUpdate->businessTrunk = $umidToUpdate->businessTrunk ?? '00';
		$umidToUpdate->mobileNumber = $umidToUpdate->mobileNumber ?? '00';
		$umidToUpdate->contact_no = $umidToUpdate->contact_no ?? '00';
		$umidToUpdate->officeNumber = $umidToUpdate->officeNumber ?? '';
		$umidToUpdate->homeAbroad = $umidToUpdate->homeAbroad ?? '';
		$umidToUpdate->mobileAbroad = $umidToUpdate->mobileAbroad ?? '';
		$umidToUpdate->businessDirect = $umidToUpdate->businessDirect ?? '';
		$umidToUpdate->roomNo = $umidToUpdate->roomNo ?? '';
		$umidToUpdate->bldgName = $umidToUpdate->bldgName ?? '';
		$umidToUpdate->phase = $umidToUpdate->phase ?? '';
		$umidToUpdate->houseNo = $umidToUpdate->houseNo ?? '';
		$umidToUpdate->subdivision = $umidToUpdate->subdivision ?? '';

		$umidToUpdate->p_Purok = $umidToUpdate->p_Purok ?? '';
		$umidToUpdate->p_roomNo = $umidToUpdate->p_roomNo ?? '';
		$umidToUpdate->p_bldgname = $umidToUpdate->p_bldgname ?? '';
		$umidToUpdate->p_phase = $umidToUpdate->p_phase ?? '';
		$umidToUpdate->p_houseNo = $umidToUpdate->p_houseNo ?? '';
		$umidToUpdate->p_subdivision = $umidToUpdate->p_subdivision ?? '';

		$umidToUpdate->businessContactNo = $umidToUpdate->businessContactNo ?? '';



		$umidToUpdate->approveStatus='PENDING';
		$umidToUpdate->created_by = 'mobileapp';
    	$umidToUpdate->date_created = date('Y-m-d H:i:s');
    	$umidToUpdate->scenario = 'update';

		if (!$umidToUpdate->save()) {
			return [
				'status'=>'bad',
				'message'=>$umidToUpdate->errors
			];
		} else {
			return [
				'status'=>'ok',
				'message'=> [
					'id'=>$umidToUpdate->id
				]
			];
		}


		// return $activeBranch;
		//cid, firstname, middlename, lastname, civilstatus
	}
    

    /**
     * Lists all UMIDUpdateTrail models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new UMIDUpdateTrailSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single UMIDUpdateTrail model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
    	$this->layout = 'main-vue';
    	
    	
        return $this->render('view', [
        		'model' => UMIDUpdateTrail::findOne($id)->toArray()
        ]);
    }
    
    
    
    
    public function actionProvideData($name, $branch)
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	$qry="select top 30 umid, (lastname +  ', ' + firstname + ' ' + isnull(extensionname,'') + ' ' + isnull(middlename,''))fullname, birthday,
				CASE WHEN(select top 1 id from _UMIDActiveBranch where fk_umid = uh.umid and mem_status='ACTIVE' and branch_code='".$branch."') > 0 THEN 1
				ELSE 0
				END AS isLinked
				from _umidheader uh
				where (lastname + ', ' + firstname + case when extensionname is null or extensionname='' then ' ' else ' ' + extensionname + ' ' END + isnull(middlename,'')) like '".$name."%'
				and (isActive=1 or isActive is null)";
    	$connection = Yii::$app->db;
    	$command = $connection->createCommand($qry);
    	$result = $command->queryAll();
    	
    	return $result;
    	/*$retval = array();
    	
    	
    	
    	
    	$retval = [
    	['name' => 'harold',
    	'age' => '26'
    	],
    	['name' => 'mcbell',
    	'age' => '36'
    	],
    	];
    	
    	return $retval; */
    }
    
    
    public function actionApproveProfileUpdate()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	try {
    		if(isset($_POST)){
    			
    			$member = json_decode($_POST['to_approve_info']);
    			
    			$model = new UMIDHeader();
    			
    			$connection = \Yii::$app->db;
    			$transaction = $connection->beginTransaction();
    			
    			$totalCount = $model->findBySql("select umid from _umidheader where left(umid,4)='2018'")->count();
    			
    			$model->umid = '2018-'.str_pad($totalCount, 3, '0', STR_PAD_LEFT);
    			$model->firstname  = $member->firstname;
    			$model->middlename	= $member->middlename;
    			$model->lastname = $member->lastname;
    			$model->extensionname = '';
    			$model->birthday = $member->birthday;
    			$model->contact_no = $member->contact_no;
    			
    			
    			$mdlUpdateInfo = UMIDUpdateTrail::findOne($member->id);
    			$mdlUpdateInfo->approved_by = \Yii::$app->user->identity->username;
    			$mdlUpdateInfo->date_approved = date('Y-m-d H:i:s');
    			$mdlUpdateInfo->status = 'APPROVED';
    			
    			
    			
    			
    			$errors = array();
    			
    			if($model->save() && $mdlUpdateInfo->save())
    			{
    				$transaction->commit();
    				return [
    						'status'=>'okay'
    				];
    				
    			}
    			
    			else
    			{
    				$transaction->rollback();
    				$errors['umid_header'] = $model->errors;
    				$errors['umid_update'] = $mdlUpdateInfo->errors;
    				
    				return [
    						'status'=>'bad',
    						'error' => $errors
    				];
    			}
    			
    			
    			
    			
    			
    			
    		}
    	} catch (\Exception $e) {
    		return [
    				'status' => 'errorbad',
    				'error' => $e
    		];
    	}
    	
    	
    	
    	
    }

    /**
     * Creates a new UMIDUpdateTrail model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new UMIDUpdateTrail();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing UMIDUpdateTrail model.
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
     * Deletes an existing UMIDUpdateTrail model.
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
     * Finds the UMIDUpdateTrail model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return UMIDUpdateTrail the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = UMIDUpdateTrail::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
