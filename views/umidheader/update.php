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

$this->title = 'Update Umidheader: ' . $model->umid;
$this->params['breadcrumbs'][] = ['label' => 'Umidheaders', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->umid, 'url' => ['view', 'id' => $model->umid]];
$this->params['breadcrumbs'][] = 'Update';

//new query for IDs
$command = Yii::$app->db->createCommand("select IndexId, IdentificationTypeID as idType,
IDNumber as idNumber,
case isLifeTime
when 1 then 'YES'
else 'NO' end as isLifetime,
dateissued as dateIssued,
dateexpiry as dateExpiry,
case IsUsed
when 1 then 'YES'
else 'NO' end as isUsed,
CodeValue as idTypeDisplay,
row_number() OVER (ORDER BY IndexId ASC) as idcount, 'NO' as isNew

from _umididentificationdetails

inner join IdentificationDocument on codeid = identificationtypeid
where fk_umid='".$model->umid."'");
$idlist = $command->queryAll();


//new query for Familys
$command = Yii::$app->db->createCommand("SELECT Birthdate as DepBirthDate, ContactDetails as DepContact,
DepFirstName, DepLastName, DepMiddleName, Gender as DepGender, civilstatus as Depcivilstatus,
CivilStatusName as DepcivilstatusLabel, 
case IsBeneficiary
when 1 then 'YES'
else 'NO' end as IsBeneficiary,
case IsDependent
when 1 then 'YES'
else 'NO' end as IsDependent,
case IsGuardian
when 1 then 'YES'
else 'NO' end as IsGuardian,
case IsPrimary
when 1 then 'Primary'
else 'Contingent' end as IsPrimary,
Relationship,
cr.CodeValue as RelationshipLabel, 
case isDeceased
when 1 then 'YES'
else 'NO' end as isDeceased,
'NO' as isNewFam,
DependentsID,
GenderName as DepGenderLabel,
depUMID
FROM _UMIDDependents ud
inner join _CivilStatusType st on ud.civilstatus = st.CivilStatusID
inner join clientrelationship cr on ud.relationship = cr.CodeID
inner join _ClientGenderType gt on ud.Gender = gt.GenderID
where ud.fk_umid='".$model->umid."'");
$famlist = $command->queryAll();


//new query for Vehicles
$command = Yii::$app->db->createCommand("select uv.ID, PLATE_NUMBER AS plateNo, uv.VEHICLE_TYPE as vehicleType,
vt.VEHICLE_TYPE_DESC as vehicleTypeLabel, 
CASE uv.IS_ACTIVE WHEN 1 THEN 'YES' ELSE 'NO' END AS vehicleIsUsedLabel, 'NO' as isNewVehicle from _umidvehicles uv
INNER JOIN _VehicleTypes vt on uv.VEHICLE_TYPE = vt.ID
where uv.fk_umid='".$model->umid."'");
$vehiclelist = $command->queryAll();



$command = Yii::$app->db->createCommand("select *,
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
isnull((select top 1 PSOC_NAME from _psoc where CodeK = uh.psoc),'')psoclabel


from _umidheader uh where umid='".$model->umid."'");
$modelumid = $command->queryOne();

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
$clientgroup = [];
$clientaddress = [];
$salarytype = SalarySecurityType::find(['IsUsed'=>1])->asArray()->all();






$segment = SegmentType::find()->asArray()->all();


$mdlID = array();
$mdlFamily = array();
$mdlVehicle = array();

//identification
$mdlID['idtype'] = null;
$mdlID['idnumber'] = null;
$mdlID['isLifetime'] = null;
$mdlID['DateIssued'] = null;
$mdlID['DateExpiry'] = null;
$mdlID['isUsed'] = true;
$mdlID['identifier'] = null;
$mdlID['IndexId'] = null;
$mdlID['isNew'] = null;

//family members
$mdlFamily['DepLastName'] = null;
$mdlFamily['DepFirstName'] = null;
$mdlFamily['DepMiddleName'] = null;
$mdlFamily['Relationship'] = null;
$mdlFamily['DepGender'] = null;
$mdlFamily['DepBirthDate'] = null;
$mdlFamily['IsBeneficiary'] = null;
$mdlFamily['IsPrimary'] = false;
$mdlFamily['IsDependent'] = null;
$mdlFamily['IsGuardian'] = null;
$mdlFamily['depUMID'] = null;
$mdlFamily['Depcivilstatus'] = null;
$mdlFamily['isDeceased'] = null;
$mdlFamily['Depoccupation'] = 51;
$mdlFamily['DepContact'] = null;
$mdlFamily['DependentsID'] = null;
$mdlFamily['isNewFam'] = null;
$mdlFamily['IsPrimary'] = false;


//vehicles
$mdlVehicle['vehicleType'] = null;
$mdlVehicle['plateNo'] = null;
$mdlVehicle['vehicleIsUsed'] = null;
$mdlVehicle['isNewVehicle'] = null;
$mdlVehicle['ID'] = null;

$residence= yii\helpers\Html::encode(json_encode($residence, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$mdlumid= yii\helpers\Html::encode(json_encode($modelumid, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$religion= yii\helpers\Html::encode(json_encode($religion, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$nationality= yii\helpers\Html::encode(json_encode($nationality, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$education= yii\helpers\Html::encode(json_encode($education, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$idtype= yii\helpers\Html::encode(json_encode($idtype, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$clientgroup= yii\helpers\Html::encode(json_encode($clientgroup, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$clientaddress= yii\helpers\Html::encode(json_encode($clientaddress, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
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
$idlist= yii\helpers\Html::encode(json_encode($idlist, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$famlist= yii\helpers\Html::encode(json_encode($famlist, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$vehiclelist= yii\helpers\Html::encode(json_encode($vehiclelist, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));

?>
<div class="umidheader-update">


   <umid-update-form
	:base-url='<?= json_encode(Yii::$app->request->baseUrl) ?>'
	:sample-variable='<?= $mdlumid ?>'
	:religion='<?= $religion ?>'
	:nationality='<?= $nationality ?>'
	:education='<?= $education?>'
	:idtype='<?= $idtype ?>'
	:residence-type='<?= $residence?>'
	:client-group='<?= $clientgroup?>'
	:client-address='<?= $clientaddress?>'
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
	:iddata='<?=$idlist?>'
	:famlist='<?=$famlist?>'
	:vehiclelist='<?=$vehiclelist?>'
	>
	
	
	</umid-update-form>
	
	
</div>
