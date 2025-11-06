<?php

use yii\helpers\Html;
use app\models\ClientReligion;
use app\models\NationalityList;
use app\models\EducationalDegree;
use app\models\IdentificationDocument;
use app\models\ClientResidenceType;
use app\models\ClientGroup;
use app\models\ClientAddressCode;
use app\models\SalarySecurityType;
use app\models\ClientOccupationType;
use app\models\SegmentType;


/* @var $this yii\web\View */
/* @var $model app\models\UMIDHeader */

$this->title = 'Create Umidheader';
$this->params['breadcrumbs'][] = ['label' => 'Umidheaders', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$shareProducts = ['param' => 'harold cute'];
$share = yii\helpers\Html::encode(json_encode($shareProducts, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));

$command = Yii::$app->db->createCommand("select * from ClientReligion");
$religion= $command->queryAll();

$command = Yii::$app->db->createCommand("select * from ClientOccupationType");
$employeeposition= $command->queryAll();

$command = Yii::$app->db->createCommand("SELECT * FROM BusinessType ");
$businesstype= $command->queryAll();

$command = Yii::$app->db->createCommand("SELECT * FROM _GrossIncomeBracket where IsUsed=1 ");
$incomebracket= $command->queryAll();

$command = Yii::$app->db->createCommand("SELECT * FROM dbo.EmploymentStatus WHERE CodeID NOT IN (0, 1) ");
$occupationstatus= $command->queryAll();


$command = Yii::$app->db->createCommand("SELECT * FROM dbo._ClientSourceOfIncome ");
$incomesource= $command->queryAll();

$command = Yii::$app->db->createCommand("SELECT * FROM dbo._CivilStatusType wHERE ISUsed = 1");
$civilstatus= $command->queryAll();


$command = Yii::$app->db->createCommand(" SELECT * FROM dbo._VehicleTypes WHERE Is_Active = 1");
$vehicletype= $command->queryAll();


$command = Yii::$app->db->createCommand("SELECT * FROM _CountryList");
$country= $command->queryAll();


$command = Yii::$app->db->createCommand("select * from clientrelationship");
$relationship= $command->queryAll();

$nationality = NationalityList::find(['IsUsed'=>1])->asArray()->all();
$education = EducationalDegree::find()->where(['<>','CodeId', '5'])->asArray()->all();
$idtype = IdentificationDocument::find()->asArray()->all();
$residence = ClientResidenceType::find()->asArray()->all();
/*$clientgroup = ClientGroup::find()->asArray()->all();
$clientaddress = ClientAddressCode::find()->asArray()->all(); */
$salarytype = SalarySecurityType::find(['IsUsed'=>1])->asArray()->all();






$segment = SegmentType::find()->asArray()->all();



$mdlumid = array();
$mdlID = array();
$mdlFamily = array();
$mdlVehicle = array();

//personal
$mdlumid['fk_umid'] = '-';
$mdlumid['firstname'] = "";
$mdlumid['middlename'] = "";
$mdlumid['lastname'] = "";
$mdlumid['extensionname'] = "";
$mdlumid['birthday'] = null;
$mdlumid['country'] = null;
$mdlumid['religion'] = null;
$mdlumid['gender'] = null;
$mdlumid['nationality'] = null;
$mdlumid['civilstatus'] = null;
$mdlumid['educationallevel'] = null;

//birthcertdata
$mdlumid['birthcertificate'] = null;
$mdlumid['isSame'] = false;

//mother data
$mdlumid['motherlastname'] = null;
$mdlumid['motherfirstname'] = null;
$mdlumid['mothermiddlename'] = null;

//birth place
$mdlumid['birthregion'] = null;
$mdlumid['birthprovince'] = null;
$mdlumid['birthcity'] = null;
$mdlumid['birthbarangay'] = null;

//identification
$mdlID['idtype'] = null;
$mdlID['idnumber'] = null;
$mdlID['isLifetime'] = null;
$mdlID['DateIssued'] = null;
$mdlID['DateExpiry'] = null;
$mdlID['isUsed'] = true;
$mdlID['identifier'] = null;

//contacts
$mdlumid['mobileNumber'] = null;
$mdlumid['homeNumber'] = null;
$mdlumid['officeNumber'] = null;
$mdlumid['email'] = null;
$mdlumid['homeAbroad'] = null;
$mdlumid['mobileAbroad'] = null;
$mdlumid['businessDirect'] = null;
$mdlumid['businessTrunk'] = null;


//addresses
$mdlumid['roomNo'] = null;
$mdlumid['bldgName'] = null;
$mdlumid['phase'] = null;
$mdlumid['houseNo'] = null;
$mdlumid['Purok'] = null;
$mdlumid['subdivision'] = null;
$mdlumid['addressRegion'] = null;
$mdlumid['addressProvince'] = null;
$mdlumid['addressBarangay'] = null;
$mdlumid['addressCity'] = null;
$mdlumid['addressDateOccupied'] = null;
$mdlumid['addressZipCode'] = null;

$mdlumid['p_roomNo'] = null;
$mdlumid['p_bldgname'] = null;
$mdlumid['p_phase'] = null;
$mdlumid['p_houseNo'] = null;
$mdlumid['p_Purok'] = null;
$mdlumid['p_subdivision'] = null;
$mdlumid['p_addressRegion'] = null;
$mdlumid['p_addressProvince'] = null;
$mdlumid['p_addressBarangay'] = null;
$mdlumid['p_addressCity'] = null;
$mdlumid['p_addressDateOccupied'] = null;
$mdlumid['p_addressZipcode'] = null;
$mdlumid['isSameAddress'] = false;

$mdlumid['preferredMailing'] = null;
$mdlumid['residenceType'] = null;
$mdlumid['addressCode'] = null;
$mdlumid['groupCode'] = null;


//Employment
$mdlumid['employer'] = null;
$mdlumid['salaryType'] = null;
$mdlumid['position'] = null;
$mdlumid['otherPosition'] = null;
$mdlumid['segment'] = null;
$mdlumid['dateHired'] = null;
$mdlumid['regularization'] = null;
$mdlumid['addressEmployer'] = null;
$mdlumid['contactNoEmployer'] = null;
$mdlumid['PSIC'] = null;
$mdlumid['PSOC'] = null;
$mdlumid['landBased'] = null;
$mdlumid['seaBased'] = null;

//Business
$mdlumid['businessName'] = null;
$mdlumid['businessDateStart'] = null;
$mdlumid['businessAddress'] = null;
$mdlumid['businessType'] = null;
$mdlumid['businessContactNo'] = null;


$mdlumid['incomeBracket'] = null;
$mdlumid['occupationStatus'] = null;
$mdlumid['sourceIncome'] = null;


//family members
$mdlFamily['DepLastName'] = null;
$mdlFamily['DepFirstName'] = null;
$mdlFamily['DepMiddleName'] = null;
$mdlFamily['Relationship'] = null;
$mdlFamily['DepGender'] = null;
$mdlFamily['DepBirthDate'] = null;
$mdlFamily['IsBeneficiary'] = null;
$mdlFamily['IsDependent'] = null;
$mdlFamily['IsGuardian'] = null;
$mdlFamily['depUMID'] = "-";
$mdlFamily['Depcivilstatus'] = null;
$mdlFamily['isDeceased'] = null;
$mdlFamily['IsPrimary'] = false;
$mdlFamily['Depoccupation'] = 51;
$mdlFamily['DepContact'] = null;

//vehicles
$mdlVehicle['vehicleType'] = null;
$mdlVehicle['plateNo'] = null;
$mdlVehicle['vehicleIsUsed'] = true;

$residence= yii\helpers\Html::encode(json_encode($residence, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$mdlumid= yii\helpers\Html::encode(json_encode($mdlumid, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$religion= yii\helpers\Html::encode(json_encode($religion, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$nationality= yii\helpers\Html::encode(json_encode($nationality, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$education= yii\helpers\Html::encode(json_encode($education, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$idtype= yii\helpers\Html::encode(json_encode($idtype, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
//$clientgroup= yii\helpers\Html::encode(json_encode($clientgroup, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
//$clientaddress= yii\helpers\Html::encode(json_encode($clientaddress, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$salarytype= yii\helpers\Html::encode(json_encode($salarytype, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$employeeposition= yii\helpers\Html::encode(json_encode($employeeposition, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$segment= yii\helpers\Html::encode(json_encode($segment, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$country= yii\helpers\Html::encode(json_encode($country, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$businesstype= yii\helpers\Html::encode(json_encode($businesstype, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$incomebracket= yii\helpers\Html::encode(json_encode($incomebracket, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$occupationstatus= yii\helpers\Html::encode(json_encode($occupationstatus, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$incomesource= yii\helpers\Html::encode(json_encode($incomesource, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$civilstatus= yii\helpers\Html::encode(json_encode($civilstatus, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$vehicletype= yii\helpers\Html::encode(json_encode($vehicletype, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$mdlID= yii\helpers\Html::encode(json_encode($mdlID, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$mdlFamily= yii\helpers\Html::encode(json_encode($mdlFamily, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$mdlVehicle= yii\helpers\Html::encode(json_encode($mdlVehicle, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$relationship= yii\helpers\Html::encode(json_encode($relationship, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
?>
	<umid-form
	:base-url='<?= json_encode(Yii::$app->request->baseUrl) ?>'
	:sample-variable='<?= $mdlumid ?>'
	:religion='<?= $religion ?>'
	:nationality='<?= $nationality ?>'
	:education='<?= $education?>'
	:idtype='<?= $idtype ?>'
	:residence-type='<?= $residence?>'
	:salary-type='<?= $salarytype ?>'
	:employee-position='<?= $employeeposition ?>'
	:segment-type='<?=$segment ?>'
	:country-list='<?=$country ?>'
	:business-type='<?=$businesstype ?>'
	:income-bracket='<?=$incomebracket ?>'
	:occupation-status='<?=$occupationstatus?>'
	:income-source='<?=$incomesource?>'
	:civil-status='<?=$civilstatus?>'
	:vehicle-type='<?=$vehicletype?>'
	:mem-Family='<?=$mdlFamily?>'
	:mem-identification='<?=$mdlID?>'
	:mem-Vehicle='<?=$mdlVehicle?>'
	:relationship='<?=$relationship?>'
	>
	
	
	</umid-form>
