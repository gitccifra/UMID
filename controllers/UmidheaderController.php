<?php

namespace app\controllers;

use Yii;
use app\models\UMIDHeader;
use app\models\UMIDHeaderSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\UMIDUpdateTrail;
use app\models\REGION;
use app\models\PROVINCE;
use app\models\CITYMUNICIPAL;
use app\models\BARANGAY;
use app\models\UMIDVehicles;
use app\models\UMIDIdentificationDetails;
use app\models\UMIDDependents;
use app\models\UMIDActiveBranch;
use app\models\UMIDAuditLogs;
use yii\filters\AccessControl;
use app\models\UMIDHeaderApproval;
use app\models\UMIDHeaderBranchUpdate;
use app\models\UMIDIdentificationDetailsTrail;
use app\models\UMIDIdentificationDetailsBranchUpdate;
use app\models\UMIDDependentsTrail;
use app\models\UMIDDependentsBranchUpdate;
use app\models\UMIDVehiclesTrail;
use app\models\UMIDVehiclesBranchUpdate;
use app\models\UMIDBranchconn;
use app\models\UMIDBranchTransactions;
use app\models\UMIDDeactivateBranchAccount;
use yii\helpers\Json;

/**
 * UmidheaderController implements the CRUD actions for UMIDHeader model.
 */
class UmidheaderController extends Controller
{

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
       /* return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ]; */
    	
    	$jamming = isset(\Yii::$app->user->identity->role) ? \Yii::$app->user->identity->role : "";
    	
    	return [
    			
    			'access' => [
		    					'class' => AccessControl::className(),
		    					'only' => ['create', 'view-header-update', 'index', 'view', 'update'],
		    					'rules' => [
				    							[
				    							 'actions' => ['index', 'view'],
				    							 'allow' => $jamming=='MSS' || $jamming=='SOHEAD' || $jamming=='GUEST',
				    							 'roles' => ['@'],
				    							],
												[
												 'actions' => ['create', 'update'],
												 'allow' => $jamming=='MSS' || $jamming=='SOHEAD',
												 'roles' => ['@'],
												],
				    							[
				    									'actions' => ['view-header-update'],
				    									'allow' => $jamming=='SOHEAD',
				    									'roles' => ['@'],
				    							],
												

		    								],
    						],
    		 ];
    }

    /**
     * Lists all UMIDHeader models.
     * @return mixed
     */
    public function actionIndex()
    {
        

		// if(\Yii::$app->user->identity->role!='GUEST') {
			$searchModel = new UMIDHeaderSearch();
        	$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
			return $this->render('index', [
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
			]);
		//	}

		// else {
		// 	$searchModel = new UMIDHeaderSearch();
		// 	$user = \Yii::$app->user->identity->username;
        // 	$dataProvider = $searchModel->searchGuest(Yii::$app->request->queryParams, $user);
		// 	return $this->render('index', [
		// 		'searchModel' => $searchModel,
		// 		'dataProvider' => $dataProvider,
		// 	]); 
		// }
    }

    /**
     * Displays a single UMIDHeader model.
     * @param string $id
     * @return mixed
     */
    public function actionView($id)
    {
    	$this->layout = 'main-vue';
    	
    	$command = Yii::$app->db->createCommand("
		SELECT umid, firstname, middlename, lastname, extensionname, birthday,
		case gender when 0 then 'MALE' else 'FEMALE' end as gender, created_by,
		isnull((select top 1 ReligionName from ClientReligion where ReligionID = uh.religion),'')religion,
		isnull((select top 1 NationalityName from _nationalitylist where NationalityID = uh.nationality),'')nationality,
		isnull((select top 1 CivilStatusName from _civilstatustype where CivilStatusID = uh.civilstatus),'')civilstatus,
		birthcertificate, motherlastname, motherfirstname, mothermiddlename,
		isnull((select top 1 BRGY_NAME from _barangay where BRGY_CODE = uh.birthbarangay),'')birthbarangaylabel,
		isnull((select top 1 city_mun_desc from _city_municipal where city_mun_CODE = uh.birthcity),'')birthcitylabel,
		isnull((select top 1 province_name from _province where prov_code = uh.birthprovince),'')birthprovincelabel,
		isnull((select top 1 region_name from _region where region_code = uh.birthregion),'')birthregionlabel,
		
		isnull((select top 1 BRGY_NAME from _barangay where BRGY_CODE = uh.addressBarangay),'')permbarangaylabel,
		isnull((select top 1 city_mun_desc from _city_municipal where city_mun_CODE = uh.addressCity),'')permcitylabel,
		isnull((select top 1 province_name from _province where prov_code = uh.addressProvince),'')permprovincelabel,
		isnull((select top 1 region_name from _region where region_code = uh.addressRegion),'')permregionlabel,
		
		isnull((select top 1 BRGY_NAME from _barangay where BRGY_CODE = uh.p_addressBarangay),'')presbarangaylabel,
		isnull((select top 1 city_mun_desc from _city_municipal where city_mun_CODE = uh.p_addressCity),'')prescitylabel,
		isnull((select top 1 province_name from _province where prov_code = uh.p_addressProvince),'')presprovincelabel,
		isnull((select top 1 region_name from _region where region_code = uh.p_addressRegion),'')presregionlabel,
		
		isnull((select top 1 PSIC_NAME from _psic where CodeK = uh.psic),'')psiclabel,
		isnull((select top 1 PSOC_NAME from _psoc where CodeK = uh.psoc),'')psoclabel,
		mobileNumber, homeNumber, officeNumber, email, homeAbroad, mobileAbroad, businessDirect, businessTrunk, roomNo, bldgName, phase, houseNo, Purok, subdivision, addressDateOccupied,
		addressZipCode, p_roomNo, p_phase, p_houseNo, p_Purok, p_bldgname, p_subdivision, p_addressDateOccupied, p_addressZipcode,
		employer,
		isnull((select top 1 SalaryTypeSecName from _salarysecuritytype where SalaryTypeSecID = uh.salaryType),'')salaryType,
		isnull((select top 1 OccupationName from ClientOccupationType where OccupationType = uh.position),'')position,
		otherPosition, segment, dateHired, regularization, addressEmployer, contactNoEmployer,
		isnull((select top 1 CountryName from _countrylist where CountryID = uh.seaBased),'')seaBased,
		isnull((select top 1 CountryName from _countrylist where CountryID = uh.landBased),'')landBased,
		businessName, businessDateStart, businessAddress,
		isnull((select top 1 CodeValue from EducationalDegree where CodeID = uh.educationallevel),'')educationallevel,
		isnull((select top 1 CodeValue from businesstype where CodeID = uh.businessType),'')businessType,
		isnull((select top 1 IncomeBracketName from _grossincomebracket where IncomeBracketID = uh.incomeBracket),'')incomeBracket,
		isnull((select top 1 CodeValue from EmploymentStatus where CodeID = uh.occupationStatus),'')occupationStatus,
		isnull((select top 1 SourceOfIncomeName from _ClientSourceOfIncome where SourceIncomeID = uh.sourceIncome),'')sourceIncome,
		businessContactNo
		FROM _umidheader uh where uh.umid='".$id."'
		");
    	
    	$model = $command->queryOne();
    	
    	$command = Yii::$app->db->createCommand("select uv.ID, FK_UMID, VEHICLE_TYPE_DESC AS VEHICLE_TYPE, PLATE_NUMBER,
												CASE WHEN uv.IS_ACTIVE = 1 THEN 'YES' ELSE 'NO' END AS IS_ACTIVE, DATETIME_ADDED
												from _umidvehicles uv
												inner join _VehicleTypes vt on uv.VEHICLE_TYPE = vt.ID wHERE FK_UMID = '".$id."'");
    	$mdlVehicle= $command->queryAll();
    	
    	
    	$command = Yii::$app->db->createCommand("select CodeValue as IdentificationTypeID, IDNumber,
													case when IsLifeTime=1 then 'YES' ELSE  'NO' END AS IsLifeTime,
													DateIssued, DateExpiry, case when IsUsed=1 then 'YES' ELSE  'NO' END AS IsUsed
													from _umididentificationdetails uid
													inner join IdentificationDocument id on uid.IdentificationTypeID = id.CodeID where fk_UMID='".$id."'");
		
    	$mdlIdentification = $command->queryAll();
    	
    	$command = Yii::$app->db->createCommand("select DependentsID, DepLastName, DepFirstName, DepMiddleName,
													cr.CodeValue as Relationship,
													gt.GenderName as Gender,
													Birthdate,
													ot.OccupationName,
													case when IsBeneficiary = 1 then 'YES'
													else 'NO' end as IsBeneficiary,
													case when IsDependent = 1 then 'YES'
													else 'NO' end as IsDependent,
													case when IsGuardian = 1 then 'YES'
													else 'NO' end as IsGuardian,
													case when IsPrimary = 1 then 'Primary'
													else 'Contingent' end as IsPrimary,
													depUMID,
													cs.CivilStatusName as civilstatus,
													case when isdeceased = 1 then 'YES'
													else 'NO' end as isdeceased,
													'-' as occupation, ContactDetails, fk_UMID
													 from _UMIDDependents dt
													inner join clientrelationship cr on dt.Relationship = cr.CodeID
													inner join _ClientGenderType gt on dt.Gender = gt.GenderID
													inner join ClientOccupationType ot on dt.Profession = ot.OccupationType
													inner join _CivilStatusType cs on cs.CivilStatusID = dt.civilstatus
													where fk_UMID='".$id."'");
    	
    	$mdlDependents = $command->queryAll();

        return $this->render('view', [
            'model' => $model, 'mdlVehicle' => $mdlVehicle, 'mdlIdentification' => $mdlIdentification,
        	'mdlDependents' => $mdlDependents
        ]);
    }
    
    public function actionCameraTest()
    {	$this->layout = 'main-vue';
    	return $this->render('cameratest');
    }
    
	public function actionUserLogs()
	{
		$this->layout = 'main-vue';
		return $this->render('userlogs');
	}

    public function actionViewHeaderUpdate()
    {
    	$this->layout = 'main-vue';
    	
    	$command = Yii::$app->db->createCommand("select fasd.* from
						(
						select id, umid, (lastname + ', ' + firstname + ' ' + middlename)as fullname, 'BASIC INFO' as module,  date_created, 0 as isSelected, created_by as updated_by from _UMIDHeaderApproval WHERE approveStatus='PENDING'
											union all
											select id.id, fk_UMID as umid, (lastname + ', ' + firstname + ' ' + middlename)as fullname, 'ID UPDATE' as module, DateCreated as date_created, 0 as isSelected, createdby as updated_by  from _UMIDIdentificationDetailsTrail id 
											inner join _UMIDHeader h on id.fk_UMID = h.umid where UpdateStatus='PENDING'
											union all
											select dependentsid as id, fk_UMID as umid, (lastname + ', ' + firstname + ' ' + middlename)as fullname, 'FAM UPDATE' as module, dateUpdated as date_created, 0 as isSelected, updatedby as updated_by from _umiddependentstrail dt
											inner join _UMIDHeader h on dt.fk_UMID = h.umid where updateStatus='PENDING'
											union all
											select id, fk_umid, (lastname + ', ' + firstname + ' ' + middlename)as fullname, 'VEHICLE UPDATE' as module, dateupdated, 0 as selected, updatedby as updated_by from _umidvehiclestrail vt
											inner join _UMIDHeader h on vt.fk_UMID = h.umid where updateStatus='PENDING'
						)fasd
						inner join users u on updated_by = username
						where branch_code='".\Yii::$app->user->identity->branch_code."'
					");
    	$forUpdates= $command->queryAll();
    	
    	return $this->render('/umidupdatetrail/updateheaderview', [
    	 'forUpdates' =>$forUpdates
    	]);
    	
    }
    
    public function actionShowBranchUpdates()
    {
    	$this->layout = 'main-vue';
    	$command = Yii::$app->db->createCommand("select ubt.id, fk_umid, date_requested, transaction_type, requested_by, ubt.branch_code,
											(lastname + ', ' + firstname + ' ' + isnull(middlename,''))fullname, ubt.remarks, 'DEACT' as module, fk_branchaccount_id as source from _umiddeactivatebranchaccount ubt
											inner join _umidheader uh on ubt.fk_umid = uh.umid
											inner join users u on ubt.requested_by = u.username
											where ubt.status='PENDING' and u.branch_code='".\Yii::$app->user->identity->branch_code."'
											
											
											UNION ALL
											
											select ubt.id, fk_umid, date_updated, 'NEWACCT' as transaction_type, updated_by, ubt.branch_code,
											(lastname + ', ' + firstname + ' ' + isnull(middlename,''))fullname, '-' as remarks, 'NEWACCT' as module, 0 as source
											from _umidactivebranch ubt
											inner join _umidheader uh on ubt.fk_umid = uh.umid
										    inner join users u on ubt.updated_by = u.username
											where status='PENDING' and u.branch_code='".\Yii::$app->user->identity->branch_code."'");
    	
    	$forUpdates= $command->queryAll();
    	
    	return $this->render('/umidupdatetrail/showbranchupdates', [
    			'forUpdates'=>$forUpdates
    	]);
    	
    }
    
    public function actionDisapproveSelectedBranchUpdates()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	if(isset($_POST))
    	{
    		try {
    			$members =json_decode($_POST['approvedData']);
    			$connection = \Yii::$app->db;
    			$transaction = $connection->beginTransaction();
    			
    			$errors = array();
    			
    			for($x=0; $x<count($members); $x++){
    				if($members[$x]->module == "NEWACCT")
    				{
    					$activeBranch = UMIDActiveBranch::findOne(['fk_umid'=>$members[$x]->fk_umid, 'id'=>$members[$x]->id,'status'=>'PENDING']);
    					
    					if($activeBranch)
    					{
    						$activeBranch->status = 'DISAPPROVED';
    						$activeBranch->approved_by = \Yii::$app->user->identity->username;
    						$activeBranch->date_approved = date('Y-m-d');
    						
    						
    						if(!$activeBranch->save())
    						{
    							$transaction->rollBack();
    							return [
    									'status' => 'error1',
    									'error' => $activeBranch->errors
    							];
    							break;
    						}
    					}
    					
    				}
    				
    				else if($members[$x]->module == "DEACT")
    				{
    					$deactUpdate = UMIDDeactivateBranchAccount::findOne($members[$x]->id);
    					$deactUpdate->status = 'DISAPPROVED';
    					$deactUpdate->approved_by = \Yii::$app->user->identity->username;
    					$deactUpdate->date_approved = date('Y-m-d');
    					
    					if(!$deactUpdate->save())
    					{
    						$transaction->rollBack();
    						return [
    								'status' => 'error1',
    								'error' => $deactUpdate->errors
    						];
    						break;
    					}
    				}
    				
    			}
    			
    			
    			if(!count($errors)>=1)
    			{
    				$transaction->commit();
    				return [
    						'status'=>'saved',
    						'message'=>'disapprove successfull'
    				];
    			}
    			
    			else
    			{
    				$transaction->rollBack();
    				return [
    						'status' => 'error3',
    						'error' => $errors
    				];
    			}
    			
    			
    		} catch (\Exception $e) {
    			
    			$transaction->rollBack();
    			return [
    					'status' => 'errorbad',
    					'error' => $e->getMessage()
    			];
    		}
    	}
    }
    
    public function actionApproveSelectedBranchUpdates()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	if(isset($_POST))
    	{
    		try {
    			$members =json_decode($_POST['approvedData']);
    			$connection = \Yii::$app->db;
    			$transaction = $connection->beginTransaction();
    			
    			$errors = array();
    			
    	
    			

    			
    			for($x=0; $x<count($members); $x++){
    				
    				
    				
    				if($members[$x]->module == "NEWACCT")
    				{
    				  $activeBranch = UMIDActiveBranch::findOne(['fk_umid'=>$members[$x]->fk_umid, 'id'=>$members[$x]->id,'status'=>'PENDING']);
    				 
    				  if($activeBranch)
    				  {
    				  	$activeBranch->status = 'APPROVED';
    				  	$activeBranch->approved_by = \Yii::$app->user->identity->username;
    				  	$activeBranch->date_approved = date('Y-m-d');
    				  	$activeBranch->transaction_type = $members[$x]->transaction_type;
						$activeBranch->transaction_description = $members[$x]->remarks;
    				  	
    				  	if(!$activeBranch->save())
    				  	{
    				  		$transaction->rollBack();
    				  		return [
    				  				'status' => 'error1',
    				  				'error' => $activeBranch->errors
    				  		];
    				  		break;
    				  	}
    				  }
    				  
    				}
    				
    				else if($members[$x]->module == "DEACT")
    				{
    					$activeBranchx = UMIDActiveBranch::findOne(['fk_umid'=>$members[$x]->fk_umid, 'id'=>$members[$x]->source, 'status'=>'APPROVED']);
    					

    					$activeBranchx->mem_status = $members[$x]->transaction_type;
    					$activeBranchx->transaction_type = $members[$x]->transaction_type;
						$activeBranchx->transaction_description = $members[$x]->remarks;
    					
    					if(!$activeBranchx->save())
    					{
    						$errors['branchupdate'] = $activeBranchx->errors;
    					}
    					
    					$branchtransactions = new UMIDBranchTransactions();
    					$branchtransactions->fk_umid = $members[$x]->fk_umid;
    					$branchtransactions->transaction_date = date('Y-m-d H:i:s');
    					$branchtransactions->transaction_type = $members[$x]->transaction_type;
    					$branchtransactions->requested_by = $members[$x]->requested_by;
    					$branchtransactions->date_requested = $members[$x]->date_requested;
    					$branchtransactions->approved_by = \Yii::$app->user->identity->username;
    					$branchtransactions->date_approved = date('Y-m-d');
    					$branchtransactions->remarks = $members[$x]->remarks;
    					$branchtransactions->branch_code = $members[$x]->branch_code;
						
    					
    					if(!$branchtransactions->save())
    					{
    						$errors['branchtransaction'] = $branchtransactions->errors;
    						
    					}
    					
    					
    					$deactUpdate = UMIDDeactivateBranchAccount::findOne($members[$x]->id);
    					$deactUpdate->status = 'APPROVED';
    					$deactUpdate->approved_by = \Yii::$app->user->identity->username;
    					$deactUpdate->date_approved = date('Y-m-d');
    					
    					if(!$deactUpdate->save())
    					{
    						$errors['branchdeactivation'] = $deactUpdate->errors;
    					}
    					
    					
    				}
    				
    				if(count($errors)>=1)
    				{
    					$transaction->rollBack();
    					return [
    							'status' => 'error2',
    							'error' => $errors
    					];
    					
    					break;
    				}
    				
    				
    			}
    			
    			if(!count($errors)>=1)
    			{
    				$transaction->commit();
    				return [
    					'status'=>'saved',
    					'message'=>'approve successfull'
    				];
    			}
    			
    			else
    			{
    				$transaction->rollBack();
    				return [
    						'status' => 'error3',
    						'error' => $errors
    				];
    			}
    			
    			
    			
    			
    		} catch (\Exception $e) {
    			
    			$transaction->rollBack();
    			return [
    					'status' => 'errorbad',
    					'error' => $e->getMessage()
    			];
    		}
    		
    	}
    }
    
    
    public function actionSaveDeactivate()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	
    	
    	
    	if(isset($_POST))
    	{
	    	 try {
	    	 	$members =json_decode($_POST['forapproval']);
	    	 	
	    	 	$mdlBranchTran = new UMIDDeactivateBranchAccount();
	    	 	$mdlBranchTran->scenario = 'insert';
	    	 	$mdlBranchTran->fk_umid = $members->fk_umid;
	    	 //	$mdlBranchTran->transaction_date = date('Y-m-d H:i:s');
	    	 	$mdlBranchTran->transaction_type = $members->transaction_type;
	    	 	$mdlBranchTran->requested_by = \Yii::$app->user->identity->username;
	    	 	$mdlBranchTran->date_requested = date('Y-m-d H:i:s');
	    	 	$mdlBranchTran->approved_by = '-';
	    	 	$mdlBranchTran->date_approved='1/1/1900';
	    	 	$mdlBranchTran->status='PENDING';
	    	 	$mdlBranchTran->remarks = $members->remarks;
	    	 	$mdlBranchTran->branch_code = $members->branch_code;
	    	 	$mdlBranchTran->fk_branchaccount_id = $members->fk_branchaccount_id;
	    	 	
	    	 	if($mdlBranchTran->save())
	    	 	{
	    	 		return  [
	    	 				'status' => 'okay',
	    	 		];
	    	 	}
	    	 	
	    	 	else
	    	 	{
	    	 		return [
	    	 			'status'=>'bad',
	    	 			'error'=>$mdlBranchTran->errors
	    	 		];
	    	 	}
	    	 	
	    	 	return $members;
	    	 } catch (\Exception $e) {
	    	 	return [
	    	 			'status'=>'error',
	    	 			'message'=>$e->getMessage()
	    	 	];
	    	 }
    		
    	}
    }
    
    //start of tragic disapprove
    public function actionDisapproveUpdatePersonal()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	if(isset($_POST)){
    		try {
    			
    			$members =json_decode($_POST['approvedData']);
    			$connection = \Yii::$app->db;
    			$transaction = $connection->beginTransaction();
    			
    			$errors = array();
    			
    			for($x=0; $x<count($members); $x++) {
    				
    				if($members[$x]->module=="BASIC INFO")
    				{
    					
    					$modelApproval = UMIDHeaderApproval::findOne(['umid'=>$members[$x]->umid, 'id'=>$members[$x]->id]);
    					$modelApproval->approveStatus = 'DISAPPROVED';
    					$modelApproval->approvedBy = \Yii::$app->user->identity->username;
    					$modelApproval->dateApproved = date('Y-m-d H:i:s');
    					
    					/*$toPut = UMIDHeaderApproval::findOne(['umid'=>$members[$x]->umid, 'id'=>$members[$x]->id])->toArray();
    					
    					$modelumid = UMIDHeader::findOne($members[$x]->umid);
    					$modelumid->attributes = $toPut; */
    					
    					
    					if($modelApproval->update(false))
    					{
    						
    					}
    					
    					else
    					{
    						$errors['umidapproval'] = $modelApproval->errors;
    					//	$errors['umidheader'] = $modelumid->errors;
    						$transaction->rollBack();
    						return [
    								'status' => 'errorsave',
    								'error' => $errors
    						];
    						
    						break;
    					}
    					
    				
    					
    					
    					unset($modelumid);
    					unset($modelApproval);
    					
    					
    				}
    				
    				
    				else if($members[$x]->module=="ID UPDATE")
    				{
    					
    					$idApproval = UMIDIdentificationDetailsTrail::findOne(['id'=>$members[$x]->id, 'fk_UMID'=>$members[$x]->umid]);
    					
    					
    					
    					$idApproval->UpdateStatus = 'DISAPPROVED';
    					$idApproval->UpdatedBy = \Yii::$app->user->identity->username;
    					$idApproval->DateUpdated = date('Y-m-d');
    					
    					if($idApproval->save(false))
    					{
    						
    					}
    					
    					else
    					{
    						//$error['idmodel'] = $idModel->errors;
    						$error['idapproval'] = $idApproval->errors;
    						$transaction->rollBack();
    						return [
    								'status' => 'not saved',
    								'error' => $error
    						];
    						break;
    					}
    					
    					
    				}
    				
    				//begin fam here
    				else if($members[$x]->module=="FAM UPDATE")
    				{
    					
    					$famApproval = UMIDDependentsTrail::findOne(['DependentsID'=>$members[$x]->id, 'fk_UMID'=>$members[$x]->umid]);
    					
    						$famApproval->approvedBy = \Yii::$app->user->identity->username;
    						$famApproval->dateApproved = date('Y-m-d');
    					//	$famApproval->fk_dependentsID = $famModel->DependentsID;
    						$famApproval->updateStatus = 'DISAPPROVED';
    						
    						if($famApproval->save(false))
    						{
    							
    						}
    						
    						else
    						{
    							$error['famapproval'] = $famApproval->errors;
    							$transaction->rollBack();
    							return [
    									'status' => 'not saved',
    									'error' => $error
    							];
    							break;
    						}
    				}
    				//end fam here
    				
    				
    				else if($members[$x]->module=="VEHICLE UPDATE")
    				{
    					
    					$vehicleApproval = UMIDVehiclesTrail::findOne(['ID'=>$members[$x]->id, 'FK_UMID'=>$members[$x]->umid]);
    					
    					$vehicleApproval->APPROVEDBY = \Yii::$app->user->identity->username;
    					$vehicleApproval->UPDATESTATUS = "DISAPPROVED";
    					$vehicleApproval->DATEAPPROVED = date('Y-m-d');
    					
    					if($vehicleApproval->save(false))
    					{
    						
    					}
    					
    					else
    					{
    						//$error['vehiclemodel'] = $vehicleModel->errors;
    						$error['vehicleapproval'] = $vehicleApproval->errors;
    						$transaction->rollBack();
    						return [
    								'status' => 'not saved',
    								'error' => $error
    						];
    						break;
    					}
 
    				}
    				
    			}
    			
    			
    			if(!count($errors)>=1)
    			{
    				
    				$transaction->commit();
    				return [
    						'status' => 'saved'
    				];
    			}
    			
    			else
    			{
    				$transaction->rollBack();
    				return [
    						'status' => 'not saveds',
    						'error' => $errors
    				];
    			}
    			
    			
    		} catch (\Exception $e) {
    			return [
    					'status' => 'errorbad',
    					'error' => $e->getMessage()
    			];
    		}
    		
    	}
    }
    //end of tragic disapprove
    
    
    public function actionApproveUpdatePersonal()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	if(isset($_POST)){
    		try {
    			
    			$members =json_decode($_POST['approvedData']);
    			$connection = \Yii::$app->db;
    			$transaction = $connection->beginTransaction();
    			
    			$errors = array();
    	
    			for($x=0; $x<count($members); $x++) {
    				
    				if($members[$x]->module=="BASIC INFO")
    				{
    					
    					$modelApproval = UMIDHeaderApproval::findOne(['umid'=>$members[$x]->umid, 'id'=>$members[$x]->id]);
    					$modelApproval->approveStatus = 'APPROVED';
    					$modelApproval->approvedBy = \Yii::$app->user->identity->username;
    					$modelApproval->dateApproved = date('Y-m-d H:i:s');
    					
    					$toPut = UMIDHeaderApproval::findOne(['umid'=>$members[$x]->umid, 'id'=>$members[$x]->id])->toArray();
    					
    					$modelumid = UMIDHeader::findOne($members[$x]->umid);
    					$modelumid->attributes = $toPut;
    					
    					
    					if($modelApproval->update() && $modelumid->save())
    					{
    						
    					}
    					
    					else
    					{
    						$errors['umidapproval'] = $modelApproval->errors;
    						$errors['umidheader'] = $modelumid->errors;
    						$transaction->rollBack();
    						return [
    								'status' => 'errorsave',
    								'error' => $errors
    						];
    						
    						break;
    					}
    					
    					//trigger this only when approved.
    					$modelactivebranch = UMIDActiveBranch::find()->where(['fk_umid'=>$members[$x]->umid, 'mem_status'=>'ACTIVE'])->all();
    					
    					foreach($modelactivebranch as $row)
    					{
    						$umidbranchupdate = new UMIDHeaderBranchUpdate();
    						$umidbranchupdate->attributes = $toPut;
    						$umidbranchupdate->branchcode = $row['branch_code'];
    						$umidbranchupdate->isSync = 0;
    						$umidbranchupdate->customerid = $row['customer_id'];
    						
    						if(!$umidbranchupdate->save())
    						{
    							$errors['umidbranch'] = $umidbranchupdate->errors;
    							$transaction->rollBack();
    							return [
    									'status' => 'not saved',
    									'error' => $errors
    							];
    							break;
    						}
    						
    					}
    					
    					
    					
    					unset($modelumid);
    					unset($modelApproval);
    					
    					
    				}
    				
    				
    				else if($members[$x]->module=="ID UPDATE")
    				{
    					
    					$idApproval = UMIDIdentificationDetailsTrail::findOne(['id'=>$members[$x]->id, 'fk_UMID'=>$members[$x]->umid]);
    					
    					$idModel = UMIDIdentificationDetails::findOne($idApproval->fk_indexID);
    					
    					$isEmptyID = empty($idModel);
    					
    					if(!$isEmptyID)
    					{
    						$idModel->IdentificationTypeID = $idApproval->IdentificationTypeID;
    						$idModel->IDNumber = $idApproval->IDNumber;
    						$idModel->IsLifeTime = $idApproval->IsLifeTime;
    						$idModel->DateIssued = $idApproval->DateIssued;
    						$idModel->DateExpiry = $idApproval->DateExpiry;
    						$idModel->IsUsed = $idApproval->IsUsed;
    						$idModel->UpdatedBy = \Yii::$app->user->identity->username;
    						$idModel->DateUpdated = date('Y-m-d');
    						$idModel->Row_Version = date('Y-m-d H:i:s');
    					}
    					
    					else
    					{
    						$idModel = new UMIDIdentificationDetails();
    						$idModel->IdentificationTypeID = $idApproval->IdentificationTypeID;
    						$idModel->BranchID = '001';
    						$idModel->fk_UMID = $idApproval->fk_UMID;
    						$idModel->Createdby = $idApproval->Createdby;
    						$idModel->DateCreated = $idApproval->DateCreated;
    						$idModel->IDNumber = $idApproval->IDNumber;
    						$idModel->IsLifeTime = $idApproval->IsLifeTime;
    						$idModel->DateIssued = $idApproval->DateIssued;
    						$idModel->DateExpiry = $idApproval->DateExpiry;
    						$idModel->IsUsed = $idApproval->IsUsed== 'YES' ? 1 : 0;
    						$idModel->UpdatedBy = \Yii::$app->user->identity->username;
    						$idModel->DateUpdated = date('Y-m-d');
    						$idModel->Row_Version = date('Y-m-d H:i:s');
    					}
    					
    					
    					
    					if($idModel->save())
    					{
    						$idApproval->UpdateStatus = 'APPROVED';
    						$idApproval->UpdatedBy = \Yii::$app->user->identity->username;
    						$idApproval->DateUpdated = date('Y-m-d');
    						$idApproval->fk_indexID = $idModel->IndexId;
    						
    						if(!$idApproval->save())
    						{
    							$error['idapproval'] = $idApproval->errors;
    							$transaction->rollBack();
    							return [
    									'status' => 'not saved',
    									'error' => $error
    							];
    							break;
    						}
    						
    					}
    					
    					
    					
    					else
    					{
    						$error['idmodel'] = $idModel->errors;
    					//	$error['idapproval'] = $idApproval->errors;
    						$transaction->rollBack();
    						return [
    								'status' => 'not saved',
    								'error' => $error
    						];
    						break;
    					}
    					
    					
    					
    					$modelactivebranch = UMIDActiveBranch::find()->where(['fk_umid'=>$members[$x]->umid, 'mem_status'=>'ACTIVE'])->all();
    					
    					foreach($modelactivebranch as $row)
    					{
    						
    						$idBranch = new UMIDIdentificationDetailsBranchUpdate();
    						$idBranch->BranchID = '001';
    						$idBranch->fk_UMID = $members[$x]->umid;
    						$idBranch->IdentificationTypeID = $idApproval->IdentificationTypeID;
    						$idBranch->IDNumber = $idApproval->IDNumber;
    						$idBranch->IsLifeTime = $idApproval->IsLifeTime;
    						$idBranch->DateIssued = $idApproval->DateIssued;
    						$idBranch->DateExpiry = $idApproval->DateExpiry;
    						$idBranch->IsUsed = $idApproval->IsUsed;
    						$idBranch->UpdatedBy = \Yii::$app->user->identity->username;
    						$idBranch->DateUpdated = date('Y-m-d');
    						$idBranch->Row_Version = date('Y-m-d H:i:s');
    						$idBranch->Createdby = \Yii::$app->user->identity->username;
    						$idBranch->method= $isEmptyID ? 'INSERT' : 'UPDATE';
    						$idBranch->branchcode = $row['branch_code'];
    						$idBranch->DateCreated = date('Y-m-d');
    						$idBranch->fk_IndexId = $idApproval->fk_indexID;
    						$idBranch->isSync = 0;
    						$idBranch->customerid = $row['customer_id'];
    						
    					
    						
    						if(!$idBranch->save())
    						{
    							$error['idbranch'] = $idBranch->errors;
    							$transaction->rollBack();
    							return [
    									'status' => 'not saved',
    									'error' => $error
    							];
    							break;
    						}
    						
    					}
    				}
    				
    				//begin fam here
    				else if($members[$x]->module=="FAM UPDATE")
    				{
    					
    					$famApproval = UMIDDependentsTrail::findOne(['DependentsID'=>$members[$x]->id, 'fk_UMID'=>$members[$x]->umid]);
    					
    					
    					$famModel = UMIDDependents::findOne($famApproval->fk_dependentsID);
    					
    					$isEmptyFam = empty($famModel);
    					
    					if(!$isEmptyFam)
    					{
    						/*$idModel->IdentificationTypeID = $idApproval->IdentificationTypeID;
    						$idModel->IDNumber = $idApproval->IDNumber;
    						$idModel->IsLifeTime = $idApproval->IsLifeTime== 'YES' ? 1 : 0;
    						$idModel->DateIssued = $idApproval->DateIssued;
    						$idModel->DateExpiry = $idApproval->DateExpiry;
    						$idModel->IsUsed = $idApproval->IsUsed== 'YES' ? 1 : 0;
    						$idModel->UpdatedBy = \Yii::$app->user->identity->username;
    						$idModel->DateUpdated = date('Y-m-d');
    						$idModel->Row_Version = date('Y-m-d H:i:s'); */
    						
    					//	$famModel->fk_dependentsID = $member->famdetails->DependentsID;
    						$famModel->DepLastName = $famApproval->DepLastName;
    						$famModel->DepFirstName = $famApproval->DepFirstName;
    						$famModel->DepMiddleName = $famApproval->DepMiddleName;
    						$famModel->Relationship = $famApproval->Relationship;
    						$famModel->Gender = $famApproval->Gender;
    						$famModel->Birthdate = $famApproval->Birthdate;
    						//$famModel->Profession = 51;
    						$famModel->IsBeneficiary = $famApproval->IsBeneficiary;
    						$famModel->IsDependent = $famApproval->IsDependent;
    						$famModel->IsGuardian = $famApproval->IsGuardian;
							$famModel->IsPrimary = $famApproval->IsPrimary;
    					//	$famModel->depUMID = $member->famdetails->depUMID;
    						$famModel->civilstatus = $famApproval->civilstatus;
    						$famModel->isdeceased = $famApproval->isdeceased;
    						$famModel->occupation = 51;
    						$famModel->ContactDetails = $famApproval->ContactDetails;
    						$famModel->fk_UMID = $famApproval->fk_UMID;
							$famModel->IsPrimary = $famApproval->IsPrimary;
    					//	$famModel->updateStatus='PENDING';
    					//	$famModel->updatedBy = \Yii::$app->user->identity->username;
    					//	$famModel->dateUpdated = date('Y-m-d');
    					}
    					
    					else
    					{
    						$famModel = new UMIDDependents();
    						$famModel->attributes = $famApproval->attributes;
    					}
    					
    					
    					
    					
    					if($famModel->save())
    					{
    						$famApproval->approvedBy = \Yii::$app->user->identity->username;
    						$famApproval->dateApproved = date('Y-m-d');
    						$famApproval->fk_dependentsID = $famModel->DependentsID;
    						$famApproval->updateStatus = 'APPROVED';
    						
    						if($famApproval->save())
    						{
    							
    						}
    						
    						else
    						{
    							$error['famapproval'] = $famApproval->errors;
    							$transaction->rollBack();
    							return [
    									'status' => 'not saved',
    									'error' => $error
    							];
    							break;
    						}
    						
    					}
    					
    					else
    					{
    						$error['fammodel'] = $famModel->errors;
    						
    						$transaction->rollBack();
    						return [
    								'status' => 'not saved',
    								'error' => $error
    						];
    						break;
    					}
    					
    					
    					
    					$modelactivebranch = UMIDActiveBranch::find()->where(['fk_umid'=>$members[$x]->umid, 'mem_status'=>'ACTIVE'])->all();
    					
    					foreach($modelactivebranch as $row)
    					{
    						
    						$famBranch = new UMIDDependentsBranchUpdate();
    						$famBranch->attributes = $famApproval->attributes;
							$famBranch->IsPrimary = $famApproval->IsPrimary;
    						$famBranch->branchcode = $row['branch_code'];
    						$famBranch->isSync = 0;
    						$famBranch->method = $isEmptyFam ? 'INSERT' : 'UPDATE';
    						$famBranch->customerid = $row['customer_id'];
    				
    						/*$idBranch = new UMIDIdentificationDetailsBranchUpdate();
    						$idBranch->BranchID = '001';
    						$idBranch->fk_UMID = $members[$x]->umid;
    						$idBranch->IdentificationTypeID = $idApproval->IdentificationTypeID;
    						$idBranch->IDNumber = $idApproval->IDNumber;
    						$idBranch->IsLifeTime = $idApproval->IsLifeTime== 'YES' ? 1 : 0;
    						$idBranch->DateIssued = $idApproval->DateIssued;
    						$idBranch->DateExpiry = $idApproval->DateExpiry;
    						$idBranch->IsUsed = $idApproval->IsUsed== 'YES' ? 1 : 0;
    						$idBranch->UpdatedBy = \Yii::$app->user->identity->username;
    						$idBranch->DateUpdated = date('Y-m-d');
    						$idBranch->Row_Version = date('Y-m-d H:i:s');
    						$idBranch->Createdby = \Yii::$app->user->identity->username;
    						$idBranch->method= $isEmptyID ? 'INSERT' : 'UPDATE';
    						$idBranch->branchcode = $row['branch_code'];
    						$idBranch->DateCreated = date('Y-m-d');
    						$idBranch->fk_IndexId = $idApproval->fk_indexID;
    						$idBranch->isSync = 0;
    						$idBranch->customerid = $row['customer_id']; */
    						
    						/*	$umidbranchupdate->attributes = (array)$member;
    						 $umidbranchupdate->branchcode = $row['branch_code'];
    						 $umidbranchupdate->isSync = 0;
    						 $umidbranchupdate->customerid = $row['customer_id'];
    						 */
    						if(!$famBranch->save())
    						{
    							$error['fambranch'] = $famBranch->errors;
    							$transaction->rollBack();
    							return [
    									'status' => 'not saved',
    									'error' => $error
    							];
    							break;
    						}
    						
    					}
    				}
    				//end fam here
    				
    				
    				else if($members[$x]->module=="VEHICLE UPDATE")
    				{
    					
    					$vehicleApproval = UMIDVehiclesTrail::findOne(['ID'=>$members[$x]->id, 'FK_UMID'=>$members[$x]->umid]);
    					$vehicleModel = UMIDVehicles::findOne($vehicleApproval->FK_ID);
    					
    					
    					$isEmptyVehicle = empty($vehicleModel);
    					
    					if(!$isEmptyVehicle)
    					{
    						$vehicleModel->attributes = $vehicleApproval->attributes;
    					}
    					
    					else
    					{
    						$vehicleModel = new UMIDVehicles();
    						$vehicleModel->attributes = $vehicleApproval->attributes;
    					}
    					
    					
    					
    					if($vehicleModel->save())
    					{
    						$vehicleApproval->APPROVEDBY = \Yii::$app->user->identity->username;
    						$vehicleApproval->UPDATESTATUS = "APPROVED";
    						$vehicleApproval->DATEAPPROVED = date('Y-m-d');
    						$vehicleApproval->FK_ID = $vehicleModel->ID;
    						
    						if(!$vehicleApproval->save())
    						{
    							//$error['vehiclemodel'] = $vehicleModel->errors;
    							$error['vehicleapproval'] = $vehicleApproval->errors;
    							$transaction->rollBack();
    							return [
    									'status' => 'not saved',
    									'error' => $error
    							];
    							break;
    						}
    						
    						
    					}
    					
    					else
    					{
    						$error['vehiclemodel'] = $vehicleModel->errors;
    						//$error['vehicleapproval'] = $vehicleApproval->errors;
    						$transaction->rollBack();
    						return [
    								'status' => 'not saved',
    								'error' => $error
    						];
    						break;
    					}
    					
    					
    					
    					$modelactivebranch = UMIDActiveBranch::find()->where(['fk_umid'=>$members[$x]->umid, 'mem_status'=>'ACTIVE'])->all();
    					
    					foreach($modelactivebranch as $row)
    					{
    						
    						$vehicleBranch = new UMIDVehiclesBranchUpdate();
    						
    						$vehicleBranch->attributes = $vehicleApproval->attributes;
    						$vehicleBranch->fk_vehicleID = $vehicleApproval->FK_ID;
    						$vehicleBranch->branchcode = $row['branch_code'];
    						$vehicleBranch->isSync = 0;
    						$vehicleBranch->customerid = $row['customer_id'];
    						$vehicleBranch->method = $isEmptyVehicle ? 'INSERT' : 'UPDATE';
    						
    						
    						
    						if(!$vehicleBranch->save())
    						{
    							$error['vehiclebranch'] = $vehicleBranch->errors;
    							$transaction->rollBack();
    							return [
    									'status' => 'not saved',
    									'error' => $error
    							];
    							break;
    						}
    						
    					}
    				}
    				
    			}
    			
    			
    			if(!count($errors)>=1)
    			{
    				
    				$transaction->commit();
    				return [
    						'status' => 'saved'
    				];
    			}
    			
    			else
    			{
    				$transaction->rollBack();
    				return [
    						'status' => 'not saveds',
    						'error' => $errors
    				];
    			}
    			
    			
    		} catch (\Exception $e) {
    			return [
    					'status' => 'errorbad',
    					'error' => $e->getMessage()
    			];
    		}
    		
    	}
    }

    
    public function actionUpdateUmidPersonal()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	if(isset($_POST)){
    	
    		$member =json_decode($_POST['personalinfo']);
    		
    		try {
				

    			//direct approve sa para matest ang sync
    			$modelApproval = new UMIDHeaderApproval();
    			$connection = \Yii::$app->db;
    			$transaction = $connection->beginTransaction();
    			$modelApproval->attributes = array_map('strtoupper', (array)$member);
    			$modelApproval->email = $member->email;
    			if(!isset($modelApproval->preferredMailing) || $modelApproval->preferredMailing==null)
    			{
    				$modelApproval->preferredMailing = 1;
    			}
    			if(!isset($modelApproval->residenceType) || $modelApproval->residenceType==null)
    			{
    				$modelApproval->residenceType= 1;
    			}
    			if(!isset($modelApproval->salaryType) || $modelApproval->salaryType==null)
    			{
    				$modelApproval->salaryType = 1;
    			}
    			if(!isset($modelApproval->position) || $modelApproval->position==null)
    			{
    				$modelApproval->position= 51;
    			}
    			if(!isset($modelApproval->segment) || $modelApproval->segment==null)
    			{
    				$modelApproval->segment= "0";
    			}
    			if(!isset($modelApproval->landBased) || $modelApproval->landBased==null)
    			{
    				$modelApproval->landBased= 0;
    			}
    			if(!isset($modelApproval->seaBased) || $modelApproval->seaBased==null)
    			{
    				$modelApproval->seaBased= 0;
    			}
    			if(!isset($modelApproval->dateHired) || $modelApproval->dateHired==null)
    			{
    				$modelApproval->dateHired = "1/1/1900";
    			}
    			if(!isset($modelApproval->regularization) || $modelApproval->regularization==null)
    			{
    				$modelApproval->regularization = "1/1/1900";
    			}
    			if(!isset($modelApproval->businessDateStart) || $modelApproval->businessDateStart==null)
    			{
    				$modelApproval->businessDateStart = "1/1/1900";
    			}
    			if(!isset($modelApproval->businessType) || $modelApproval->businessType==null)
    			{
    				$modelApproval->businessType= 51;
    			}
    			if(!isset($modelApproval->incomeBracket) || $modelApproval->incomeBracket==null)
    			{
    				$modelApproval->incomeBracket= 1;
    			}
    			if(!isset($modelApproval->occupationStatus) || $modelApproval->occupationStatus==null)
    			{
    				$modelApproval->occupationStatus= 7;
    			}
    			if(!isset($modelApproval->sourceIncome) || $modelApproval->sourceIncome==null)
    			{
    				$modelApproval->sourceIncome= 6;
    			}
    			
    			if($modelApproval->extensionname==null)
    			{
    				$modelApproval->extensionname = "";
    			}
    			
    			
    			
    			$modelApproval->approveStatus = 'PENDING';
    			$modelApproval->created_by = \Yii::$app->user->identity->username;
    			$modelApproval->date_created = date('Y-m-d H:i:s');
    			$modelApproval->scenario = 'update';
    			

				if (\Yii::$app->user->identity->role=='GUEST') {
					$modelumid = UMIDHeader::findOne($member->umid); //->>INCLUDE THIS ONLY AFTER APPROVAL
    				$modelumid->attributes = (array)$member;

					if ($modelumid->save()) {

					} else {
						$errors['umidapproval'] = $modelumid->errors;
						return [
							'status' => 'failed',
							'error' => $errors
						];
					}
				}
    			
    			$errors = array();
    			if($modelApproval->save()) //&& $modelumid->update() ->>INCLUDE THIS ONLY AFTER APPROVAL
    			{
    				
    			}
    			
    			else
    			{
    				
    				
    				$errors['umidapproval'] = $modelApproval->errors;
    				return [
    						'status' => 'failed',
    						'error' => $errors
    				];
    			}
    			
    			
    			
    			
    			if(!count($errors)>=1)
    			{
    		
    				$transaction->commit();
    				return [
    						'status' => 'saved'
    				];
    			}
    			
    			else
    			{
    				$transaction->rollBack();
    				return [
    						'status' => 'failed',
    						'error' => $errors
    				];
    			}
    			
    			
    			
    		} catch (\Exception $e) {
    			return [
    					'status' => 'failedException',
    					'error' => $e->getMessage()
    			];
    		}

    		
    	}
    	
    }
    
    public function actionTestEntry()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	if(isset($_POST)){
    		$member =json_decode($_POST['memberdata']);
    		$errtype = "";
    		try {
    			$model = new UMIDHeader();
    			
    			
    			
    			
    			$totalCount = $model->findBySql("select umid from _umidheader where left(umid,4)='".date('Y')."'")->count();
    			
    			
    			
    			$connection = \Yii::$app->db;
    			$transaction = $connection->beginTransaction();
    			$errtype="personal";
    			$model->attributes = array_map('strtoupper', (array)$member->umid);
    			$model->email = $member->umid->email==null ? '' : $member->umid->email;
    		    			
    			if(!isset($model->preferredMailing) || $model->preferredMailing==null)
    			{
    				$model->preferredMailing = 1;
    			}
    			if(!isset($model->residenceType) || $model->residenceType==null)
    			{
    				$model->residenceType= 1;
    			}
    			if(!isset($model->salaryType) || $model->salaryType==null)
    			{
    				$model->salaryType = 1;
    			}
    			if(!isset($model->position) || $model->position==null)
    			{
    				$model->position= 51;
    			}
    			if(!isset($model->segment) || $model->segment==null)
    			{
    				$model->segment= "0";
    			}
    			if(!isset($model->landBased) || $model->landBased==null)
    			{
    				$model->landBased= 0;
    			}
    			if(!isset($model->seaBased) || $model->seaBased==null)
    			{
    				$model->seaBased= 0;
    			}
    			if(!isset($model->dateHired) || $model->dateHired==null)
    			{
    				$model->dateHired = "1/1/1900";
    			}
    			if(!isset($model->regularization) || $model->regularization==null)
    			{
    				$model->regularization = "1/1/1900";
    			}
    			if(!isset($model->businessDateStart) || $model->businessDateStart==null)
    			{
    				$model->businessDateStart = "1/1/1900";
    			}
    			if(!isset($model->businessType) || $model->businessType==null)
    			{
    				$model->businessType= 51;
    			}
    			if(!isset($model->incomeBracket) || $model->incomeBracket==null)
    			{
    				$model->incomeBracket= 1;
    			}
    			if(!isset($model->occupationStatus) || $model->occupationStatus==null)
    			{
    				$model->occupationStatus= 7;
    			}
    			if(!isset($model->sourceIncome) || $model->sourceIncome==null)
    			{
    				$model->sourceIncome= 6;
    			}
    			
    			if($model->extensionname==null)
    			{
    				$model->extensionname = "";
    			}
    			
    			$model->created_by = \Yii::$app->user->identity->username;
    			$model->date_created = date('Y-m-d H:i:s');
    			$model->umid = date('Y').'-'.str_pad($totalCount + 200001, 6, '0', STR_PAD_LEFT);
    			$model->scenario = 'insert';
    		
    			
    			
    			$error = array();
    			
    			if(!$model->save())
    			{
    				$error['umid'] = $model->errors;
    				
    			}
    			$errtype="famely";
    			$famely = (array)$member->family;
    			
    			$i = 0;
    			foreach($famely as $row)
    			{
    				//$row = array_map('strtoupper', $famely[0]);
    			//	$i++;
    				$mdlFamily	= new UMIDDependents();
    				
    				$mdlFamily->DepFirstName = strtoupper($row->DepFirstName);
    				$mdlFamily->DepLastName = strtoupper($row->DepLastName);
    				$mdlFamily->DepMiddleName = strtoupper($row->DepMiddleName);
    				$mdlFamily->Gender = $row->DepGender;
    				$mdlFamily->Birthdate = $row->DepBirthDate;
    				$mdlFamily->Profession = 51;
    				$mdlFamily->IsBeneficiary = $row->IsBeneficiary == "YES" ? 1: 0;
    				$mdlFamily->IsDependent = $row->IsDependent == "YES" ? 1 : 0;
    				$mdlFamily->IsGuardian = $row->IsGuardian == "YES" ? 1 : 0;
    				$mdlFamily->civilstatus = $row->Depcivilstatus;
    				$mdlFamily->isdeceased = $row->isDeceased == "YES" ? 1 : 0;
    				$mdlFamily->occupation = 51;
    				$mdlFamily->ContactDetails = $row->DepContact;
    				$mdlFamily->Relationship = $row->Relationship;
    				$mdlFamily->depUMID = $row->depUMID;
    				$mdlFamily->fk_UMID = $model->umid;
					$mdlFamily->IsPrimary = $row->IsPrimary == "Primary" ? 1 : 0;
    				
    				
    				if(!$mdlFamily->save())
    				{
    					$error['family'] = $mdlFamily->errors;
    					break;
    					
    				}
    				
    				else  unset($mdlFamily);
    			}
    			
    			
    			//identification
    			foreach((array)$member->identity as $row)
    			{
    				$mdlIdentification = new UMIDIdentificationDetails();
    				$mdlIdentification->BranchID = "001";
    				$mdlIdentification->fk_UMID = $model->umid;
    				$mdlIdentification->IdentificationTypeID = $row->idType;
    				$mdlIdentification->IDNumber = $row->idNumber;
    				$mdlIdentification->IsLifeTime = $row->isLifetime == 'YES' ? 1 : 0;
    				$mdlIdentification->DateIssued  = $row->dateIssued;
    				$mdlIdentification->DateExpiry = $row->dateExpiry;
    				$mdlIdentification->IsUsed = $row->isUsed == 'YES' ? 1 : 0;
    				$mdlIdentification->Createdby = "hcalio";
    				$mdlIdentification->DateCreated = date('Y-m-d');
    				$mdlIdentification->UpdatedBy = "hcalio";
    				$mdlIdentification->DateUpdated	 = date('Y-m-d');
    				$mdlIdentification->Row_Version = date('Y-m-d H:i:s');
    				
    				if(!$mdlIdentification->save())
    				{
    					$error['identification'] = $mdlIdentification->errors;
    					break;
    					
    				}
    				
    				else  unset($mdlIdentification);
    			}
    			
    			
    			
    			foreach ((array)$member->vehicle as $row)
    			{
    				$mdlVehicle = new UMIDVehicles();
    				$mdlVehicle->FK_UMID = $model->umid;
    				$mdlVehicle->VEHICLE_TYPE = $row->vehicleType;
    				$mdlVehicle->PLATE_NUMBER = $row->plateNo;
    				$mdlVehicle->IS_ACTIVE = $row->vehicleIsUsed;
    				$mdlVehicle->DATETIME_ADDED = date('Y-m-d H:i:s');
    				
    				if(!$mdlVehicle->save())
    				{
    					$error['vehicle'] = $mdlVehicle->errors;
    					break;
    					
    				}
    				
    				else  unset($mdlVehicle);
    				
    			} 
    			
    			
    			if(count($error)>=1)
    			{
    				$transaction->rollBack();
    				return [
    					'status' => 'failed',
    					'error' => $error
    						
    				];
    				
    			}
    			
    			else
    			{
    				$transaction->commit();
    				return [
    						'status'=> 'saved',
    						'umid' => $model->umid,
    					//	'haynaku' => count($famely),
    					//	'what' => $member->family
    				];
    			}
    			
    			
    			
    			
    		} catch (\Exception $e) {
    			return [
    					'status' => 'failedException',
    					'error' => $e->getMessage()." ".$errtype
    			];
    		}
    		
    		
    		return $member;
    	}
    }
    
    
    
    public function actionInsertFamily()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	
    	if(isset($_POST))
    	{
    		$member =json_decode($_POST['famdata']);
    		
    		try {
    			
    			$connection = \Yii::$app->db;
    			$transaction = $connection->beginTransaction();
    			
    			$famApproval = new UMIDDependentsTrail();
    			$famApproval->fk_dependentsID = $member->famdetails->DependentsID;
    			$famApproval->DepLastName = strtoupper($member->famdetails->DepLastName);
    			$famApproval->DepFirstName = strtoupper($member->famdetails->DepFirstName);
    			$famApproval->DepMiddleName = strtoupper($member->famdetails->DepMiddleName);
    			$famApproval->Relationship = $member->famdetails->Relationship;
    			$famApproval->Gender = $member->famdetails->DepGender;
    			$famApproval->Birthdate = $member->famdetails->DepBirthDate;
    			$famApproval->Profession = 51;
    			$famApproval->IsBeneficiary = $member->famdetails->IsBeneficiary == 'YES' ? 1 : 0;
    			$famApproval->IsDependent = $member->famdetails->IsDependent == 'YES' ? 1 : 0;
    			$famApproval->IsGuardian = $member->famdetails->IsGuardian == 'YES' ? 1 : 0;
    			$famApproval->depUMID = $member->famdetails->depUMID;
    			$famApproval->civilstatus = $member->famdetails->Depcivilstatus;
    			$famApproval->isdeceased = $member->famdetails->isDeceased == 'YES' ? 1 : 0;
    			$famApproval->occupation = 51;
    			$famApproval->ContactDetails = $member->famdetails->DepContact;
    			$famApproval->fk_UMID = $member->umid;
    			$famApproval->updateStatus='PENDING';
    			$famApproval->updatedBy = \Yii::$app->user->identity->username;
    			$famApproval->dateUpdated = date('Y-m-d');
    			$famApproval->IsPrimary = $member->famdetails->IsPrimary == 'Primary' ? 1 : 0;
    			$error = array();
    			
    			
    			if($famApproval->save())
    			{
    				$transaction->commit();
    				return [
    						'status'=>'okay',
    						'values'=>$member
    				];
    			}
    			
    			else
    			{
    				$error['approval'] = $famApproval->errors;
    				
    				$transaction->rollBack();
    				return [
    						'status' =>'bad',
    						'error' => $error
    				];
    				
    			}
    			
    			
    			
    		} catch (\Exception $e) {
    			$transaction->rollBack();
    			return [
    					'status' =>'verybad',
    					'error' => $e->getMessage()
    			];
    		}
    		
    	}
    	
    }
    
    
    
   
    
    public function actionInsertIdentification()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	if(isset($_POST)){
    		$member =json_decode($_POST['iddata']);
    		
    		
    		try {
    			
    			$connection = \Yii::$app->db;
    			$transaction = $connection->beginTransaction();
    			
    			
    			//assume its already approved
    			$idApproval = new UMIDIdentificationDetailsTrail();
    			$idApproval->IdentificationTypeID = $member->iddetails->idType;
    			$idApproval->IDNumber = $member->iddetails->idNumber;
    			$idApproval->IsLifeTime = $member->iddetails->isLifetime == 'YES' ? 1 : 0;
    			$idApproval->DateIssued = $member->iddetails->dateIssued;
    			$idApproval->DateExpiry = $member->iddetails->dateExpiry;
    			$idApproval->IsUsed = $member->iddetails->isUsed == 'YES' ? 1 : 0;
    			$idApproval->UpdatedBy = \Yii::$app->user->identity->username;
    			$idApproval->DateUpdated = date('Y-m-d');
    			$idApproval->Row_Version = date('Y-m-d H:i:s');
    			$idApproval->fk_indexID = $member->iddetails->IndexId;
    			$idApproval->BranchID = '001';
    			$idApproval->Createdby = \Yii::$app->user->identity->username;
    			$idApproval->DateCreated = date('Y-m-d');
    			$idApproval->fk_UMID = $member->umid;
    			$idApproval->UpdateStatus='PENDING';
    			
    			
    			
    			
    			$error = array();
    			
    			
    			if($idApproval->save()) //&& $idModel->save()
    			{
    				$transaction->commit();
    				return [
    						'status'=>'saved',
    						
    						'values'=>$member
    				];
    					
    			}
    				
    	
    				
    				
    			
    			
    			else
    			{
    				
    				$error['approval'] = $idApproval->errors;
    			//	$error['idmodel'] = $idModel->errors;
    			}
    			
    			
    			if(count($error)>=1)
    			{
    				$transaction->rollBack();
    				return [
    						'status' =>'bad',
    						'error' => $error
    				];
    			}
    			
    			
    			
    		} catch (\Exception $e) {
    			$transaction->rollBack();
    			return [
    					'status' => 'errorbad',
    					'error' => $e->getMessage()
    			];
    		}
    	}
    	
    }
    
    public function actionUpdateVehicle()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	if(isset($_POST)){
    		$member =json_decode($_POST['vehicledata']);
    		
    		try {
    			
    			$connection = \Yii::$app->db;
    			$transaction = $connection->beginTransaction();
    			
    			$vehicleApproval = new UMIDVehiclesTrail();
    			if($member->vehicledetails->ID!=0)
    			$vehicleApproval->scenario = 'update';
    			$vehicleApproval->FK_UMID = $member->umid;
    			$vehicleApproval->VEHICLE_TYPE = $member->vehicledetails->vehicleType;
    			$vehicleApproval->PLATE_NUMBER = $member->vehicledetails->plateNo;
    			$vehicleApproval->IS_ACTIVE = $member->vehicledetails->vehicleIsUsedLabel == 'YES' ? 1 : 0;
    			$vehicleApproval->DATETIME_ADDED = date('Y-m-d H:i:s');
    			$vehicleApproval->UPDATESTATUS = "PENDING";
    			$vehicleApproval->UPDATEDBY = \Yii::$app->user->identity->username;
    			$vehicleApproval->DATEUPDATED = date('Y-m-d');
    			$vehicleApproval->FK_ID = $member->vehicledetails->ID;

    			$error = array();
    			
    			
    			if($vehicleApproval->save())
    			{
    				$transaction->commit();
    				return [
    						'status'=>'okay',
    						'values'=>$member
    				];
    			}
    			
    			else
    			{
    				$error = $vehicleApproval->errors;
    				
    				$transaction->rollBack();
    				return [
    						'status' =>'bad',
    						'error' => $error
    				];
    				
    			}
    			
    		} catch (\Exception $e) {
    			$transaction->rollBack();
    			return [
    					'status' =>'bad',
    					'error' => $e->getMessage()
    			];
    		}
    		
    	}
    	
    	
    }
    
   public function actionUpdateFamily()
   {
   		\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
   	
	   	if(isset($_POST)){
	   		$member =json_decode($_POST['famdata']);
	   	
	   		try {
	   			
	   			$connection = \Yii::$app->db;
	   			$transaction = $connection->beginTransaction();
	   			
	   			$famApproval = new UMIDDependentsTrail();
	   			$famApproval->scenario = 'update';
	   			$famApproval->fk_dependentsID = $member->famdetails->DependentsID;
	   			$famApproval->DepLastName = strtoupper($member->famdetails->DepLastName);
	   			$famApproval->DepFirstName = strtoupper($member->famdetails->DepFirstName);
	   			$famApproval->DepMiddleName = strtoupper($member->famdetails->DepMiddleName);
	   			$famApproval->Relationship = $member->famdetails->Relationship;
	   			$famApproval->Gender = $member->famdetails->DepGender;
	   			$famApproval->Birthdate = $member->famdetails->DepBirthDate;
	   			$famApproval->Profession = 51;
	   			$famApproval->IsBeneficiary = $member->famdetails->IsBeneficiary == 'YES' ? 1 : 0;
				$famApproval->IsPrimary = $member->famdetails->IsPrimary == 'Primary' ? 1 : 0;
	   			$famApproval->IsDependent = $member->famdetails->IsDependent == 'YES' ? 1 : 0;
	   			$famApproval->IsGuardian = $member->famdetails->IsGuardian == 'YES' ? 1 : 0;
	   			$famApproval->depUMID = $member->famdetails->depUMID;
	   			$famApproval->civilstatus = $member->famdetails->Depcivilstatus;
	   			$famApproval->isdeceased = $member->famdetails->isDeceased == 'YES' ? 1 : 0;
	   			$famApproval->occupation = 51;
	   			$famApproval->ContactDetails = $member->famdetails->DepContact;
	   			$famApproval->fk_UMID = $member->umid;
	   			$famApproval->updateStatus= Yii::$app->user->identity->role=='GUEST' ? 'POSTED' : 'PENDING';
	   			$famApproval->updatedBy = \Yii::$app->user->identity->username;
	   			$famApproval->dateUpdated = date('Y-m-d');

				
	  			
	   			$error = array();

				if (Yii::$app->user->identity->role=='GUEST') {
					$famModel = UMIDDependents::findOne($member->famdetails->DependentsID);
					$famModel->scenario = 'update';
					$famModel->fk_dependentsID = $member->famdetails->DependentsID;
					$famModel->DepLastName = strtoupper($member->famdetails->DepLastName);
					$famModel->DepFirstName = strtoupper($member->famdetails->DepFirstName);
					$famModel->DepMiddleName = strtoupper($member->famdetails->DepMiddleName);
					$famModel->Relationship = $member->famdetails->Relationship;
					$famModel->Gender = $member->famdetails->DepGender;
					$famModel->Birthdate = $member->famdetails->DepBirthDate;
					$famModel->Profession = 51;
					$famModel->IsBeneficiary = $member->famdetails->IsBeneficiary == 'YES' ? 1 : 0;
					$famModel->IsDependent = $member->famdetails->IsDependent == 'YES' ? 1 : 0;
					$famModel->IsGuardian = $member->famdetails->IsGuardian == 'YES' ? 1 : 0;
					$famModel->depUMID = $member->famdetails->depUMID;
					$famModel->civilstatus = $member->famdetails->Depcivilstatus;
					$famModel->isdeceased = $member->famdetails->isDeceased == 'YES' ? 1 : 0;
					$famModel->occupation = 51;
					$famModel->ContactDetails = $member->famdetails->DepContact;
					$famModel->fk_UMID = $member->umid;
					// $famModel->updateStatus='PENDING';
					// $famModel->updatedBy = \Yii::$app->user->identity->username;
					// $famModel->dateUpdated = date('Y-m-d');

					if(!$famModel->save()) {
						$transaction->rollBack();
						$error = $famModel->errors;
						return [
							'status'=>'bad',
							'error'=>$error
						];
					}
				}
	   			
	   			
	   			if($famApproval->save())
	   			{
	   				$transaction->commit();
	   				return [
	   						'status'=>'okay',
	   						'values'=>$member,
							'test' => $member->famdetails->IsPrimary == 'Primary' ? 1 : 0,
	   				];
	   			}
	   			
	   			else
	   			{
	   				$error = $famApproval->errors;
	   				
	   				$transaction->rollBack();
	   				return [
	   						'status' =>'bad',
	   						'error' => $error
	   				];
	   				
	   			}
	   			
	   		} catch (\Exception $e) {
	   			$transaction->rollBack();
	   			return [
	   					'status' =>'bad',
	   					'error' => $e->getMessage()
	   			];
	   		}
	   	
	   	}
	   	
	   	
   }
    
    public function actionUpdateIdentification()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	if(isset($_POST)){
    		$member =json_decode($_POST['iddata']);
    		
    		
    		try {
    			
    			$connection = \Yii::$app->db;
    			$transaction = $connection->beginTransaction();
    			
    			
    			//assume its already approved
    			$idApproval = new UMIDIdentificationDetailsTrail();
    			$idApproval->scenario = 'update';
    			$idApproval->IdentificationTypeID = $member->iddetails->idType;
    			$idApproval->IDNumber = $member->iddetails->idNumber;
    			$idApproval->IsLifeTime = $member->iddetails->isLifetime == 'YES' ? 1 : 0;
    			$idApproval->DateIssued = $member->iddetails->dateIssued;
    			$idApproval->DateExpiry = $member->iddetails->dateExpiry;
    			$idApproval->IsUsed = $member->iddetails->isUsed == 'YES' ? 1 : 0;
    			//$idApproval->UpdatedBy = "";
    			//$idApproval->DateUpdated = '1900-01-01';
    			$idApproval->Row_Version = date('Y-m-d H:i:s');
    			$idApproval->fk_indexID = $member->iddetails->IndexId;
    			$idApproval->BranchID = '001';
    			$idApproval->Createdby = \Yii::$app->user->identity->username;
    			$idApproval->DateCreated = date('Y-m-d');
    			$idApproval->fk_UMID = $member->umid;
    			$idApproval->UpdateStatus= \Yii::$app->user->identity->role=='GUEST' ? 'POSTED' : 'PENDING';
    			
    			$error = array();

				if (\Yii::$app->user->identity->role=='GUEST') {
					$idModel = UMIDIdentificationDetails::findOne($member->iddetails->IndexId);
					$idModel->IdentificationTypeID = $member->iddetails->idType;
					$idModel->IDNumber = $member->iddetails->idNumber;
					$idModel->IsLifeTime = $member->iddetails->isLifetime == 'YES' ? 1 : 0;
					$idModel->DateIssued = $member->iddetails->dateIssued;
					$idModel->DateExpiry = $member->iddetails->dateExpiry;
					$idModel->IsUsed = $member->iddetails->isUsed == 'YES' ? 1 : 0;
					$idModel->UpdatedBy = \Yii::$app->user->identity->username;
					$idModel->DateUpdated = date('Y-m-d');
					$idModel->Row_Version = date('Y-m-d H:i:s');

					if (!$idModel->save()) {
						$error = $idModel->errors;
						$transaction->rollBack();
						return [
							'status' =>'bad',
							'error' => $error
						];
					}
				}
    			

    			if($idApproval->save()) //->&& $idModel->save() for approval
				{
					
					if(!count($error)>=1)
					{
						$transaction->commit();
						return [
								'status'=>'okay',
								'values'=>$member
						];
						
					}
					
					
				}
    			
				else
				{
					
					$error = $idApproval->errors;
					$transaction->rollBack();
					return [
							'status' =>'bad',
							'error' => $error
					];
					
				}
    			
 
    			
    		
    			
    		} catch (\Exception $e) {
    			$transaction->rollBack();
    			return [
    					'status' => 'bad',
    					'error' => $e->getMessage()
    			];
    		}
    	}
    	
    }
    
    
 
    
    public function actionGetIdForUpdate()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	if(isset($_POST))
    	{
    		try {
    			$member =json_decode($_POST['typedata']);
    			
    			
    			$qry="select id, fk_indexID, BranchID, fk_UMID, CodeValue as IdentificationTypeID, IDNumber, IsLifeTime, DateIssued, DateExpiry, IsUsed, Createdby, DateCreated, UpdatedBy, DateUpdated, Row_Version from _UMIDIdentificationDetailstrail idt
					  left join identificationdocument id on idt.IdentificationTypeID = id.CodeID
					  where fk_umid='".$member->umid."' and id = ".$member->id;
    			$connection = Yii::$app->db;
    			$command = $connection->createCommand($qry);
    			$result3 = $command->queryOne();
    			
    			
    			$result4 = array();
    			
    			if($result3['fk_indexID']!=0)
    			{
    				
    				$qry="select 1 as id, IndexId as fk_indexID, BranchID, fk_UMID, CodeValue as IdentificationTypeID, IDNumber, IsLifeTime, DateIssued, DateExpiry, IsUsed, Createdby, DateCreated, UpdatedBy, DateUpdated, Row_Version from _umididentificationdetails idt
					  left join identificationdocument id on idt.IdentificationTypeID = id.CodeID
						where fk_UMID='".$member->umid."' and IndexId=".$result3['fk_indexID'];
    				$connection = Yii::$app->db;
    				$command = $connection->createCommand($qry);
    				$result4 = $command->queryOne();
    				
    			}
    			
    			$retval =
    			['currentData' => $result4,
    			 'updatedData' => $result3
    			];
    			
    			
    			
    			return $retval;
    			
    			
    		} catch (\Exception $e) {
    			return [
    					'status'=>'error',
    					'error'=>$e->getMessage()
    			];
    		}
    		
    		
    	}
    }
    
    public function actionGetVehicleForUpdate()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	if(isset($_POST))
    	{
    		try {
    			$member =json_decode($_POST['typedata']);
    			
    			
    			$qry="select v.ID as ID, FK_UMID, VEHICLE_TYPE_DESC AS VEHICLE_TYPE, PLATE_NUMBER,
						CASE WHEN v.IS_ACTIVE = 1 THEN 'YES'
						ELSE 'NO' END AS IS_ACTIVE, DATETIME_ADDED, FK_ID
						from _umidvehiclestrail v
						inner join _VehicleTypes vt on v.VEHICLE_TYPE = vt.ID
						where FK_UMID='".$member->umid."' and v.ID=".$member->id;
    			$connection = Yii::$app->db;
    			$command = $connection->createCommand($qry);
    			$result3 = $command->queryOne();
    			
    			
    			$result4 = array();
    			
    			if($result3['FK_ID']!=0)
    			{
    				
    				$qry="select v.ID as ID, FK_UMID, VEHICLE_TYPE_DESC AS VEHICLE_TYPE, PLATE_NUMBER,
							CASE WHEN v.IS_ACTIVE = 1 THEN 'YES'
							ELSE 'NO' END AS IS_ACTIVE, DATETIME_ADDED
							from _umidvehicles v
							inner join _VehicleTypes vt on v.VEHICLE_TYPE = vt.ID
							where FK_UMID='".$member->umid."' AND v.ID=".$result3['FK_ID'];
    				$connection = Yii::$app->db;
    				$command = $connection->createCommand($qry);
    				$result4 = $command->queryOne();
    				
    			}
    			
    			$retval =
    			['currentData' => $result4,
    					'updatedData' => $result3,
    			];
    			
    			
    			
    			return $retval;
    			
    			
    		} catch (\Exception $e) {
    			return [
    					'status'=>'error',
    					'error'=>$e->getMessage()
    			];
    		}
    		
    		
    	}
    }
    
    
    public function actionGetFamForUpdate()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	if(isset($_POST))
    	{
    		try {
    			$member =json_decode($_POST['typedata']);
    			
    		
    			$qry="select DependentsID, fk_dependentsID, DepLastName, DepFirstName, DepMiddleName,
						cr.CodeValue as Relationship,
						gt.GenderName as Gender,
						Birthdate,
						ot.OccupationName,
						case when IsBeneficiary = 1 then 'YES'
						else 'NO' end as IsBeneficiary,
						case when IsDependent = 1 then 'YES'
						else 'NO' end as IsDependent,
						case when IsGuardian = 1 then 'YES'
						else 'NO' end as IsGuardian,
						case when IsPrimary = 1 then 'Primary'
						else 'Contingent' end as IsPrimary,
						depUMID,
						cs.CivilStatusName as civilstatus,
						case when isdeceased = 1 then 'YES'
						else 'NO' end as isdeceased,
						'-' as occupation, ContactDetails, fk_UMID, updateStatus, updatedBy, dateUpdated, approvedBy, dateApproved, row_version
						 from _UMIDDependentsTrail dt
						inner join clientrelationship cr on dt.Relationship = cr.CodeID
						inner join _CivilStatusType cs on cs.CivilStatusID = dt.civilstatus
						inner join _ClientGenderType gt on dt.Gender = gt.GenderID
						inner join ClientOccupationType ot on dt.Profession = ot.OccupationType where fk_umid='".$member->umid."' and DependentsID = ".$member->id;
    			$connection = Yii::$app->db;
    			$command = $connection->createCommand($qry);
    			$result3 = $command->queryOne();
    			
    			
    			$result4 = array();
    			
    			if($result3['fk_dependentsID']!=0)
    			{
    				
    				$qry="select DependentsID, DepLastName, DepFirstName, DepMiddleName,
						cr.CodeValue as Relationship,
						gt.GenderName as Gender,
						Birthdate,
						ot.OccupationName,
						case when IsBeneficiary = 1 then 'YES'
						else 'NO' end as IsBeneficiary,
						case when IsDependent = 1 then 'YES'
						else 'NO' end as IsDependent,
						case when IsGuardian = 1 then 'YES'
						else 'NO' end as IsGuardian,
						case when IsPrimary = 1 then 'Primary'
						else 'Contingent' end as IsPrimary,
						depUMID,
						cs.CivilStatusName as civilstatus,
						case when isdeceased = 1 then 'YES'
						else 'NO' end as isdeceased,
						'-' as occupation, ContactDetails, fk_UMID
						 from _UMIDDependents dt
						inner join clientrelationship cr on dt.Relationship = cr.CodeID
						inner join _CivilStatusType cs on cs.CivilStatusID = dt.civilstatus
						inner join _ClientGenderType gt on dt.Gender = gt.GenderID
						inner join ClientOccupationType ot on dt.Profession = ot.OccupationType where fk_UMID='".$member->umid."' and DependentsID=".$result3['fk_dependentsID'];
    				$connection = Yii::$app->db;
    				$command = $connection->createCommand($qry);
    				$result4 = $command->queryOne();
    				
    			}
    			
    			$retval =
    			['currentData' => $result4,
    			 'updatedData' => $result3,
    			];
    			
    			
    			
    			return $retval;
    			
    			
    		} catch (\Exception $e) {
    			return [
    					'status'=>'error',
    					'error'=>$e->getMessage()
    			];
    		}
    		
    		
    	}
    }
    
    
    public function actionGetHeaderForUpdate()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	if(isset($_POST))
    	{
    		try {
    			$member =json_decode($_POST['typedata']);
    			
    			
    			$qry="SELECT [umid]
				      ,[firstname]
				      ,[middlename]
				      ,[lastname]
				      ,[extensionname]
				      ,[birthday]
				      ,[contact_no]
				      ,[gender]
				      ,[created_by]
				      ,[date_created]
				      ,[remarks]
				      ,ReligionName as [religion]
				      ,nl.NationalityName as [nationality]
				      ,cst.CivilStatusName as [civilstatus]
				      ,[birthcertificate]
				      ,[motherlastname]
				      ,[motherfirstname]
				      ,[mothermiddlename]
					  ,isnull((select top 1 BRGY_NAME from _barangay where BRGY_CODE = uh.birthbarangay),'')birthbarangay
					  ,isnull((select top 1 city_mun_desc from _city_municipal where city_mun_CODE = uh.birthcity),'')birthcity
					  ,isnull((select top 1 province_name from _province where prov_code = uh.birthprovince),'')birthprovince
					  ,isnull((select top 1 region_name from _region where region_code = uh.birthregion),'')birthregion
				      ,[mobileNumber]
				      ,[homeNumber]
				      ,[officeNumber]
				      ,[email]
				      ,[homeAbroad]
				      ,[mobileAbroad]
				      ,[businessDirect]
				      ,[businessTrunk]
				      ,[roomNo]
				      ,[bldgName]
				      ,[phase]
				      ,[houseNo]
				      ,[Purok]
				      ,[subdivision]
				      ,[addressDateOccupied]
				      ,[addressZipCode]
				      ,isnull((select top 1 BRGY_NAME from _barangay where BRGY_CODE = uh.addressBarangay),'')addressBarangay
					  ,isnull((select top 1 city_mun_desc from _city_municipal where city_mun_CODE = uh.addressCity),'')addressCity
					  ,isnull((select top 1 province_name from _province where prov_code = uh.addressProvince),'')addressProvince
					  ,isnull((select top 1 region_name from _region where region_code = uh.addressRegion),'')addressRegion
				      ,[p_roomNo]
				      ,[p_bldgname]
				      ,[p_phase]
				      ,[p_houseNo]
				      ,[p_Purok]
				      ,[p_subdivision]
				      ,isnull((select top 1 BRGY_NAME from _barangay where BRGY_CODE = uh.p_addressBarangay),'')p_addressBarangay
					  ,isnull((select top 1 city_mun_desc from _city_municipal where city_mun_CODE = uh.p_addressCity),'')p_addressCity
					  ,isnull((select top 1 province_name from _province where prov_code = uh.p_addressProvince),'')p_addressProvince
					  ,isnull((select top 1 region_name from _region where region_code = uh.p_addressRegion),'')p_addressRegion
				      ,[p_addressDateOccupied]
				      ,[p_addressZipcode]
				      ,[preferredMailing]
				      ,crt.ResidenceDesc as [residenceType]
				      ,[addressCode]
				      ,[groupCode]
				      ,[employer]
				      ,sst.SalaryTypeSecName as [salaryType]
				      ,ot.OccupationName as [position]
				      ,[otherPosition]
				      ,[SegmentName] as segment
				      ,[dateHired]
				      ,[regularization]
				      ,[addressEmployer]
				      ,[contactNoEmployer]
				      ,[PSIC]
				      ,[PSOC]
				      ,cllb.CountryName as [landBased]
				      ,clsb.CountryName as [seaBased]
				      ,[businessName]
				      ,[businessDateStart]
				      ,[businessAddress]
				      ,bt.CodeValue as [businessType]
				      ,[businessContactNo]
				      ,gib.IncomeBracketName as [incomeBracket]
				      ,es.CodeValue as [occupationStatus]
				      ,si.SourceOfIncomeName as [sourceIncome]
				      ,clc.CountryName as [country]
				      ,ed.CodeValue as [educationallevel]
				  FROM _UMIDHeader uh
					left join ClientReligion cr on uh.religion = cr.ReligionID
				    left join BusinessType bt on uh.businessType = bt.CodeID
					left join _GrossIncomeBracket gib on uh.incomeBracket = gib.IncomeBracketID
				    left join _NationalityList nl on nl.NationalityID = uh.nationality
					left join EducationalDegree ed on ed.CodeID = uh.educationallevel
					left join ClientResidenceType crt on crt.ResidenceTypeID = uh.residenceType
					left join _SalarySecurityType sst on sst.SalaryTypeSecID = uh.salaryType
					left join ClientOccupationType ot on ot.OccupationType = uh.position
					left join EmploymentStatus es on es.CodeID = uh.occupationStatus
					left join _ClientSourceOfIncome si on si.SourceIncomeID = uh.sourceIncome
					left join _CivilStatusType cst on cst.CivilStatusID = uh.civilstatus	
					left join _CountryList clc on clc.CountryID = uh.country
					left join _CountryList clsb on clsb.CountryID = uh.landBased
					left join _CountryList cllb on cllb.CountryID = uh.seaBased
					left join _SegmentType st on st.SegmentIDType = uh.segment
				 where umid='".$member->umid."'";
    			$connection = Yii::$app->db;
    			$command = $connection->createCommand($qry);
    			$result3 = $command->queryAll();
    			
    			$qry="SELECT [umid]
				      ,[firstname]
				      ,[middlename]
				      ,[lastname]
				      ,[extensionname]
				      ,[birthday]
				      ,[contact_no]
				      ,[gender]
				      ,[created_by]
				      ,[date_created]
				      ,[remarks]
				      ,ReligionName as [religion]
				      ,nl.NationalityName as [nationality]
				      ,cst.CivilStatusName as [civilstatus]
				      ,[birthcertificate]
				      ,[motherlastname]
				      ,[motherfirstname]
				      ,[mothermiddlename]
					  ,isnull((select top 1 BRGY_NAME from _barangay where BRGY_CODE = uh.birthbarangay),'')birthbarangay
					  ,isnull((select top 1 city_mun_desc from _city_municipal where city_mun_CODE = uh.birthcity),'')birthcity
					  ,isnull((select top 1 province_name from _province where prov_code = uh.birthprovince),'')birthprovince
					  ,isnull((select top 1 region_name from _region where region_code = uh.birthregion),'')birthregion
				      ,[mobileNumber]
				      ,[homeNumber]
				      ,[officeNumber]
				      ,[email]
				      ,[homeAbroad]
				      ,[mobileAbroad]
				      ,[businessDirect]
				      ,[businessTrunk]
				      ,[roomNo]
				      ,[bldgName]
				      ,[phase]
				      ,[houseNo]
				      ,[Purok]
				      ,[subdivision]
				      ,[addressDateOccupied]
				      ,[addressZipCode]
			  	      ,isnull((select top 1 BRGY_NAME from _barangay where BRGY_CODE = uh.addressBarangay),'')addressBarangay
					  ,isnull((select top 1 city_mun_desc from _city_municipal where city_mun_CODE = uh.addressCity),'')addressCity
					  ,isnull((select top 1 province_name from _province where prov_code = uh.addressProvince),'')addressProvince
					  ,isnull((select top 1 region_name from _region where region_code = uh.addressRegion),'')addressRegion
				      ,[p_roomNo]
				      ,[p_bldgname]
				      ,[p_phase]
				      ,[p_houseNo]
				      ,[p_Purok]
				      ,[p_subdivision]
				      ,[p_addressDateOccupied]
				      ,[p_addressZipcode]
					  ,isnull((select top 1 BRGY_NAME from _barangay where BRGY_CODE = uh.p_addressBarangay),'')p_addressBarangay
					  ,isnull((select top 1 city_mun_desc from _city_municipal where city_mun_CODE = uh.p_addressCity),'')p_addressCity
					  ,isnull((select top 1 province_name from _province where prov_code = uh.p_addressProvince),'')p_addressProvince
					  ,isnull((select top 1 region_name from _region where region_code = uh.p_addressRegion),'')p_addressRegion
				      ,[preferredMailing]
				      ,crt.ResidenceDesc as [residenceType]
				      ,[addressCode]
				      ,[groupCode]
				      ,[employer]
				      ,sst.SalaryTypeSecName as [salaryType]
				      ,ot.OccupationName as [position]
				      ,[otherPosition]
				      ,[SegmentName] as segment
				      ,[dateHired]
				      ,[regularization]
				      ,[addressEmployer]
				      ,[contactNoEmployer]
				      ,[PSIC]
				      ,[PSOC]
				      ,cllb.CountryName as [landBased]
				      ,clsb.CountryName as [seaBased]
				      ,[businessName]
				      ,[businessDateStart]
				      ,[businessAddress]
				      ,bt.CodeValue as [businessType]
				      ,[businessContactNo]
				      ,gib.IncomeBracketName as [incomeBracket]
				      ,es.CodeValue as [occupationStatus]
				      ,si.SourceOfIncomeName as [sourceIncome]
				      ,clc.CountryName as [country]
				      ,ed.CodeValue as [educationallevel]
				  FROM _UMIDHeaderApproval uh
					left join ClientReligion cr on uh.religion = cr.ReligionID
				    left join BusinessType bt on uh.businessType = bt.CodeID
					left join _GrossIncomeBracket gib on uh.incomeBracket = gib.IncomeBracketID
				    left join _NationalityList nl on nl.NationalityID = uh.nationality
					left join EducationalDegree ed on ed.CodeID = uh.educationallevel
					left join ClientResidenceType crt on crt.ResidenceTypeID = uh.residenceType
					left join _SalarySecurityType sst on sst.SalaryTypeSecID = uh.salaryType
					left join ClientOccupationType ot on ot.OccupationType = uh.position
					left join EmploymentStatus es on es.CodeID = uh.occupationStatus
					left join _ClientSourceOfIncome si on si.SourceIncomeID = uh.sourceIncome
					left join _CivilStatusType cst on cst.CivilStatusID = uh.civilstatus	
					left join _CountryList clc on clc.CountryID = uh.country
					left join _CountryList clsb on clsb.CountryID = uh.landBased
					left join _CountryList cllb on cllb.CountryID = uh.seaBased
					left join _SegmentType st on st.SegmentIDType = uh.segment
					where umid='".$member->umid."' and id=".$member->id;
    			$connection = Yii::$app->db;
    			$command = $connection->createCommand($qry);
    			$result4 = $command->queryAll();
    			
    			$retval =
    			['currentData' => $result3,
    			 'updatedData' => $result4
    			]; 
    			
    			
    			
    			return $retval; 
    		
    			
    		} catch (\Exception $e) {
    			return $e->getMessage();
    		}
    		
    		
    	}
    }
    
    
    
    
    public function beforeAction($action)
    {
    	if ($action->id == 'update-branch-account' || $action->id == 'get-branch-statement-account-mba') {
    		$this->enableCsrfValidation = false;
    	}
    	
    	else $this->enableCsrfValidation = true;

		$username = isset(\Yii::$app->user->identity->username) ? \Yii::$app->user->identity->username : 'ronin';
		$request = Yii::$app->request;
		$params = $request->get();
		array_push($params, $request->post());

		$finalParams = Json::encode([
			'action'=>'umidheader'.'/'.$action->id,
			'parameters'=>$params
		], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

		//$finalParams = str_replace("\\", "", $finalParams);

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
    
 
    
    
    public function actionCreateTempAccount()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	if(isset($_POST)){
    		$member =json_decode($_POST['memberdata']);
    		
    		$model = new UMIDUpdateTrail();
    		$model->attributes = (array)$member;
    		$model->extensionname = '';
    		$model->transacted_by = \Yii::$app->user->identity->username;
    		$model->date_transacted = date('Y-m-d H:i:s');
    		$model->approved_by='';
    		$model->status='NEWFORAPPROVAL';
    		
    		try {
    			if($model->save())
    			{
    				return  [
    						'status' => 'okay',
    				];
    			}
    			
    			else
    			{
    				return [
    						'status' => 'bad',
    						'error' => $model->errors
    				];
    			}
    		} catch (\Exception $e) {
    			return [
    					'status' => 'errorbad',
    					'error' => $e
    			];
    			
    			
    		} 
    		
    		
    	//	return $model->firstname;
    	
    	}
    	
    }
    
    public function actionGetOtherLocations()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	if(isset($_POST)){
    		
    		$result = [];
    		
    		if($_POST['location_type']=='region')
    		{
    			$command = Yii::$app->db->createCommand("select * from _province where FK_REGION_CODE=".$_POST['parent_source']);
    			$result= $command->queryAll();
    		}
    		
    		else if($_POST['location_type']=='province')
    		{
    			$command = Yii::$app->db->createCommand("select * from _city_municipal where FK_PROV_CODE=".$_POST['parent_source']);
    			$result= $command->queryAll();
    		}
    		
    		else if($_POST['location_type']=='city')
    		{
    			$command = Yii::$app->db->createCommand("select * from _barangay where CITY_MUN_CODE=".$_POST['parent_source']);
    			$result= $command->queryAll();
    		}
    		
    		
    		
    		return [
    				'result' => $result
    		];
    		
    	}
    	
    }
    
    
    public function actionGetLocationList()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	if(isset($_POST)){
    		
    		/*
    		 * new thing
    		 */
    		
    		$region = [];
    		$province = [];
    		$city = [];
    		$barangay = [];
    		
    		$command = Yii::$app->db->createCommand("select * from _REGION");
    		$region = $command->queryAll();
    		
    		/*$command = Yii::$app->db->createCommand("select * from _province");
    		$province= $command->queryAll();
    		
    		$command = Yii::$app->db->createCommand("select * from _city_municipal");
    		$city= $command->queryAll();
    		
    		$command = Yii::$app->db->createCommand("select * from _barangay");
    		$barangay= $command->queryAll(); */
    		
    		
    		return [
    			'regionlist' => $region,
    			/*'provincelist' => $province,
    			'citylist' => $city,
    			'barangaylist' => $barangay */
    		];
    		
    		/*
    		 * end of new thing
    		 */
    	
    		
    	}
    }
    
    public function actionGetBranchStatementAccount()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	$savings = [];
    	$loans = [];
    	
		
    	
    	
    	if(isset($_POST))
    	{
    		$param = json_decode($_POST['typedata']);
    		
    		$branchcon = UMIDBranchconn::findOne(['branch_code'=>$param->branch]);
    		
    		$connection = new \yii\db\Connection([
    				'dsn' => $param->isLive ? $branchcon->dsn : $branchcon->backup_dsn,
    				'username' => $param->isLive ? $branchcon->username: $branchcon->backup_username,
    				'password' => $param->isLive ? $branchcon->password: $branchcon->backup_password,
    		]);
    		
    		
    		
    		try {

				//$filters = "accountnumber, scproductname, accountstatus, openingdate, openedby, balance";
				if (Yii::$app->user->identity->role!=='SOHEAD' && Yii::$app->user->identity->branch_code !== $param->branch) {
					$filters = "'xxx-xxxx-xxxxxxxxxx' as accountnumber, scproductname, accountstatus, 'xxxx-xx-xx' as openingdate, 'xxxxxx' as openedby,  'x' as balance";
					$filtersSavings = "'xxx-xxxx-xxxxxxxxxx' as accountnumber, saproductname, accountstatus, 'xxxx-xx-xx' as openingdate, 'xxxxxx' as openedby,  'x' as balance";
					$filtersTD = "'xxx-xxxx-xxxxxxxxxx' as accountnumber, tdproductname, accountstatus, 'xxxx-xx-xx' as openingdate, 'xxxxxx' as openedby,  'x' as balance";
					$filterLoans = "'xxx-xxxx-xxxxxxxxxx' as accountnumber, loanproductname, 'x' as principal, 'x' as principalbalance, 'xxx' as accountstatus, 'xxxx-xx-xx' as disburseddate, 'x' as numberofterm, 'xxxx-xx-xx' as maturitydate, 'x' as del_age";
				} else {
					$filters = "accountnumber, scproductname, accountstatus, openingdate, openedby,  balance";
					$filtersSavings = "accountnumber, saproductname, accountstatus, openingdate, openedby, balance";
					$filtersTD = "accountnumber, tdproductname, accountstatus, openingdate, openedby, balance";
					$filterLoans = "accountnumber, loanproductname, principal, principalbalance, accountstatus, disburseddate, numberofterm, maturitydate, 0 as del_age";
				}

    			$command = $connection->createCommand("select top 1 $filters  from shareaccount sa
													inner join shareproduct sp on sa.fkscproductidaccount = sp.SCProductID
													where fkcustomeridaccount='".$param->customer."' and accountstatus='Active'
													union all
													select $filtersSavings  from savingsaccount sa
													inner join savingsproduct sp on sa.fksaproductidaccount = sp.saproductid
													where fkcustomeridaccount='".$param->customer."' and accountstatus='Active'
													union all
													select $filtersTD  from tdaccount sa
													inner join tdproduct sp on sa.fktdproductidaccount = sp.tdproductid
													where fkcustomeridaccount='".$param->customer."' and accountstatus='Active'
													");
    			$savings = $command->queryAll();
    			
    			
    			$command = $connection->createCommand("select $filterLoans from loanaccount la
													inner join loanproduct lp on la.fkloanproductidacct = lp.loanproductid
													where fkcustomeridloan='".$param->customer."' and left(accountstatus,3) in ('CUR', 'PAS')");
    			$loans = $command->queryAll();
    			
    			
    			$command = $connection->createCommand("Execute _CACInfo '".$param->customer."', '3/10/2020'");
    			$hpp_mortuary = $command->queryAll();
    			
    			
    			$command = Yii::$app->db_cac->createCommand("SELECT AccountNumber, FkProductID, ProductName, InsuredName, CoverageStartDate, CoverageEndDate, PolicyNo, fkInsuredID, 
									CASE WHEN ActualAmountPaid = 0 THEN BasicPremium ELSE ActualAmountPaid END AS InsurancePaid 
									FROM dbo.[_MBAListProductAvailed] 
									WHERE FKASSUREDID = '".$param->customer."'");
    			$region = $command->queryAll();
    			return [
    					'savings' => $savings,
    					'loans' => $loans,
    					'hpp_mortuary' => $hpp_mortuary,
    					'other_insurances'=> $region	
    			];
    			
    		} catch (\Exception $e) {
    			
    			return [
    					'error' => $e->getMessage()
    			];
    		}
    		
    	}
    	
    }

	public function actionGetBranchStatementAccountMba()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	$savings = [];
    	$loans = [];
    	
		
    	
    	
    	if(isset($_POST))
    	{
    		$param = json_decode($_POST['typedata']);
    		
    		$branchcon = UMIDBranchconn::findOne(['branch_code'=>$param->branch]);
    		
    		$connection = new \yii\db\Connection([
    				'dsn' => $param->isLive ? $branchcon->dsn : $branchcon->backup_dsn,
    				'username' => $param->isLive ? $branchcon->username: $branchcon->backup_username,
    				'password' => $param->isLive ? $branchcon->password: $branchcon->backup_password,
    		]);
    		
    		
    		
    		try {
					$filters = "accountnumber, scproductname, accountstatus, openingdate, openedby,  balance";
					$filtersSavings = "accountnumber, saproductname, accountstatus, openingdate, openedby, balance";
					$filtersTD = "accountnumber, tdproductname, accountstatus, openingdate, openedby, balance";
					$filterLoans = "accountnumber, loanproductname, principal, principalbalance, accountstatus, disburseddate, numberofterm, maturitydate, 0 as del_age";


    			$command = $connection->createCommand("select top 1 $filters  from shareaccount sa
													inner join shareproduct sp on sa.fkscproductidaccount = sp.SCProductID
													where fkcustomeridaccount='".$param->customer."' and accountstatus='Active'
													union all
													select $filtersSavings  from savingsaccount sa
													inner join savingsproduct sp on sa.fksaproductidaccount = sp.saproductid
													where fkcustomeridaccount='".$param->customer."' and accountstatus='Active'
													union all
													select $filtersTD  from tdaccount sa
													inner join tdproduct sp on sa.fktdproductidaccount = sp.tdproductid
													where fkcustomeridaccount='".$param->customer."' and accountstatus='Active'
													");
    			$savings = $command->queryAll();
    			
    			
    			$command = $connection->createCommand("select $filterLoans from loanaccount la
													inner join loanproduct lp on la.fkloanproductidacct = lp.loanproductid
													where fkcustomeridloan='".$param->customer."' and left(accountstatus,3) in ('CUR', 'PAS')");
    			$loans = $command->queryAll();
    			
    			
    			$command = $connection->createCommand("Execute _CACInfo '".$param->customer."', '3/10/2020'");
    			$hpp_mortuary = $command->queryAll();
    			
    			
    			$command = Yii::$app->db_cac->createCommand("SELECT AccountNumber, FkProductID, ProductName, InsuredName, CoverageStartDate, CoverageEndDate, PolicyNo, fkInsuredID, 
									CASE WHEN ActualAmountPaid = 0 THEN BasicPremium ELSE ActualAmountPaid END AS InsurancePaid 
									FROM dbo.[_MBAListProductAvailed] 
									WHERE FKASSUREDID = '".$param->customer."'");
    			$region = $command->queryAll();
    			return [
    					'savings' => $savings,
    					'loans' => $loans,
    					'hpp_mortuary' => $hpp_mortuary,
    					'other_insurances'=> $region	
    			];
    			
    		} catch (\Exception $e) {
    			
    			return [
    					'error' => $e->getMessage()
    			];
    		}
    		
    	}
    	
    }
    
    public function actionGetPhilStandard()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
   			$retval = "";
    	
    	if(isset($_POST)){
    		if($_POST['typedata']=="PSIC")
    		{
    			$command = Yii::$app->db->createCommand("SELECT * FROM 
							(
							SELECT CodeK as Code, A.PSIC_NAME AS Description, 
							(SELECT TOP 1 B.PSIC_NAME FROM _PSIC B WHERE 
							B.Code2 = LEFT(A.CodeK,4)) AS SecondLevel, 
							(SELECT TOP 1 B.PSIC_NAME FROM _PSIC B WHERE 
							B.Code1 = LEFT(A.CodeK,3)) AS FirstLevel 
							FROM dbo._PSIC A 
							WHERE CodeLevel = 3 
							)PSIC 
							ORDER BY Description ");
    			$retval= $command->queryAll();
    			
    		}
    		
    		
    		else if($_POST['typedata']=="PSOC")
    		{
    			$command = Yii::$app->db->createCommand("SELECT * 
								FROM 
								( 
								SELECT A.CODEK AS Code, 
								A.PSOC_NAME AS Description, 
								(SELECT TOP 1 B.PSOC_NAME FROM _PSOC B WHERE 
								B.Code3 = LEFT(A.CodeK,3)) AS SecondLevel, 
								ISNULL((SELECT TOP 1 B.PSOC_NAME FROM _PSOC B WHERE 
								B.Code2 = LEFT(A.Code3,2)), 
								(SELECT TOP 1 B.PSOC_NAME FROM _PSOC B WHERE 
								B.Code1 = LEFT(A.Code2,1))) 
								AS FirstLevel 
								FROM dbo._PSOC A 
								WHERE A.CodeLevel = 4 
								)PSOC 
								ORDER BY Description");
    			$retval= $command->queryAll();
    			
    		}
    		
    	}
    	
    	
    	
    	
    	return $retval;
    	
    }
    
    
    public function actionGetFamilylink()
    {
    	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    	
    	$nameqry = json_decode($_POST['employee']);
    	$retval = array();
    	
    	
    	
    	if(isset($_POST)){
    		
    			$command = Yii::$app->db->createCommand("
					select top 30 umid, (lastname + ', ' + firstname + ' ' + isnull(middlename,''))fullname,
					lastname, firstname, middlename, birthday, gender, isnull(mobileNumber,'')mobileNumber, civilstatus from _umidheader
					where (lastname + ', ' + firstname + ' ' + isnull(middlename,'')) like '%".$nameqry."%'
					");
    			$retval= $command->queryAll();
    		
    	}
    	
    	
    	
    	
    	return $retval;
    	
    }

    /**
     * Creates a new UMIDHeader model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $this->layout = 'main-vue';
        $model = new UMIDHeader();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->umid]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing UMIDHeader model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
    	$this->layout = 'main-vue';
    	
        $model = $this->findModel($id);
        
        $hasBranch = UMIDActiveBranch::find()->where(['fk_umid'=>$id, 'mem_status'=>'ACTIVE'])->count();
        
        
        $branchCount = $hasBranch == 0 ? 1 : UMIDActiveBranch::find()->where(['fk_umid'=>$id, 'branch_code'=>\Yii::$app->user->identity->branch_code, 'status'=>'APPROVED'])->count();
        
        if(!$branchCount>=1)
        throw new \yii\web\ForbiddenHttpException("You are not allowed to Update this Profile.");

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->umid]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

	public function actionGetProfileUpdates() {
		\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
		$request = Yii::$app->request;

		$profileUpdatedModule = $request->get('module');
		$profileUpdatedId = $request->get('id');
		$umid = $request->get('umid');


		if ($profileUpdatedModule=='personal') {
			$profileUpdated = UMIDHeaderApproval::findOne([
				'id'=>$profileUpdatedId,
				'umid'=> $umid
			]);
			$previousUpdate = UMIDHeaderApproval::find()->where(['<', 'id', $profileUpdatedId])->andWhere(['umid' => $umid])->orderBy(['id'=>SORT_DESC])->one();
			$differences = array();
	
			if ($previousUpdate == null) {
				return [
					'prev' => $previousUpdate,
					'changes' => $profileUpdated
				];
			}
	
			else {
				foreach ($profileUpdated->attributes as $key => $value) {
					if ($previousUpdate->attributes[$key] !== $value) {
						$differences[$key] = $value;
					}	
				}
	
			}
		} else if ($profileUpdatedModule == 'identification') {
			$differences = UMIDIdentificationDetailsTrail::findOne([
				'id'=>$profileUpdatedId,
				'fk_UMID'=>$umid
			]);
		} else if ($profileUpdatedModule == 'family') {
			$differences = UMIDDependentsTrail::findOne($profileUpdatedId);
		}



		return [
			'changes' => $differences
		];



	}

	public function actionGetUserLogs () {
		\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
		$request = Yii::$app->request;
		$fromDate = date('Y-m-d', strtotime($request->get('dateFrom')));
		$toDate = date('Y-m-d', strtotime($request->get('dateTo')));

		$userlogs = UMIDAuditLogs::find()
		->where(['>=', 'row_version', $fromDate])
		->andWhere(['<=', 'row_version', $toDate.' 23:59:59'])
		->andWhere(['fk_username'=>$request->get('username')])
		->asArray()->all();

		return $userlogs;
	}

    /**
     * Deletes an existing UMIDHeader model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param string $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the UMIDHeader model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return UMIDHeader the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = UMIDHeader::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
