<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use app\models\UMIDActiveBranch;
use app\models\MembershipType;

/* @var $this yii\web\View */
/* @var $model app\models\UMIDHeader */

$this->title = $model['umid']."  (".$model['lastname'].", ".$model['firstname']." ".$model['extensionname']." ".$model['middlename'].")";
$this->params['breadcrumbs'][] = ['label' => 'Umidheaders', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;


$command = Yii::$app->db->createCommand("select ab.*, description from _umidactivebranch ab inner join membershiptype mt
on ab.mem_type=mt.typeofmembeship where fk_umid='".$model['umid']."' and status<>'DISAPPROVED'");
$branches= $command->queryAll();



$command = Yii::$app->db->createCommand("
select * from
(

select id, date_created, created_by, 'PERSONAL INFO' as mode, approvedBy, dateApproved from _UMIDHeaderApproval where umid='".$model['umid']."'
union all
select id, DateCreated as date_created, Createdby as created_by, 'IDENTIFICATION DETAILS' as mode, UpdatedBy as approvedBy, DateUpdated as dateApproved from _UMIDIdentificationDetailsTrail where fk_UMID='".$model['umid']."'
union all
select DependentsID as id, dateUpdated, updatedBy, 'FAMILY/DEPENDENTS' as mode, approvedBy, dateApproved from _UMIDDependentsTrail where fk_UMID='".$model['umid']."'

)table1 order by date_created desc
");
$updateTrails= $command->queryAll();

for ($i=0; $i < count($updateTrails); $i++) {
	$updateTrails[$i]['updateDetails'] = [];
	$updateTrails[$i]['isLoading'] = false;
	# code...
}

$memtype = MembershipType::find()->asArray()->all();



$mdltran = array();
$mdltran['fk_umid'] = $model['umid'];
$mdltran['transaction_type'] = null;
$mdltran['remarks'] = null;
$mdltran['branch_code'] = null;

$deactStatus = [
		'Close - Membership Withdrawal',
		'Close - For Transfer to MAIN Branch',
		'Close - For Transfer to NABUN Branch',
		'Close - For Transfer to CARMEN Branch',
		'Close - For Transfer to BAJADA Branch',
		'Close - For Transfer to MATINA Branch',
		'Close - For Transfer to MINTAL Branch',
		'Close - For Transfer to PANABO Branch',
		'Close - For Transfer to MARKET Branch',
		'Close - For Transfer to STM Branch',
		'Close - For Transfer to DIGOS Branch',
		'Close - For Transfer to SAN FRANS Branch',
		'Close - For Transfer to BUTUAN Branch',
		'Close - For Transfer to MATI Branch',
		'Close - For Transfer to GENSAN Branch',
		'Close - For Transfer to VALENCIA Branch',
		'Close - For Transfer to KORONADAL Branch',
		'Close - For Transfer to MALITA Branch',
		'Close - For Transfer to BAYUGAN Branch',
		'Close - For Transfer to KIDAPAWAN Branch',
		'Close - For Transfer to SURIGAO Branch',
		'Close - For Transfer to SAMAL Branch',
		'Close - For Transfer to SURIGAO Branch',
		'Close - For Transfer to GINGOOG Branch',
		'Close - For Transfer to TANDAG Branch',
		'Close - For Transfer to BISLIG Branch',
		'Close - For Transfer to MALAYBALAY Branch',
		'Close - For Transfer to PAGADIAN Branch',
		'Close - For Transfer to DIPOLOG Branch',
		'Close - For Transfer to OZAMIS Branch',
		'Close - For Transfer to ILIGAN Branch',
		'Close - For Transfer to IPIL Branch',
		'Close - For Transfer to IPIL Branch',
		'Close - Charge-off',
		'Close - Rejected',
		'Close - Deceased',
		'Close - Terminated',
		'Close - Inactive',
		'Close - Expelled'
];


$obj  = new stdClass;
$obj->role = Yii::$app->user->identity->role;
$obj->branch_id = Yii::$app->user->identity->branch_code;


$user = yii\helpers\Html::encode(json_encode($obj, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$branchdata = yii\helpers\Html::encode(json_encode($branches, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$mdltran= yii\helpers\Html::encode(json_encode($mdltran, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$deactStatus= yii\helpers\Html::encode(json_encode($deactStatus, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$umid = yii\helpers\Html::encode(json_encode($model['umid'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$memtype = yii\helpers\Html::encode(json_encode($memtype, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$mdlVehicle= yii\helpers\Html::encode(json_encode($mdlVehicle, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$mdlIdentification= yii\helpers\Html::encode(json_encode($mdlIdentification, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
//$mdlVehicle= yii\helpers\Html::encode(json_encode($mdlVehicle, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$mdlDependents= yii\helpers\Html::encode(json_encode($mdlDependents, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$modelhead= yii\helpers\Html::encode(json_encode($model, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
$updateTrails= yii\helpers\Html::encode(json_encode($updateTrails, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
?>
<div class="umidheader-view">








    <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title text-light-blue"><?= Html::encode($this->title) ?></h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
            	
            	<?= Html::a('Update', ['update', 'id' => $model['umid']], ['class' => 'btn btn-primary']) ?>
         
           

                        <branch-accounts style="margin-top:10px;"
                        :base-url='<?= json_encode(Yii::$app->request->baseUrl) ?>'
                        :branch-data='<?= $branchdata ?>'
                        :deactivation-status='<?= $deactStatus ?>'
                        :branch-transaction='<?= $mdltran ?>'
                        :umid = '<?= $umid ?>'
                        :mem-type = '<?= $memtype ?>'
                        :model-head = '<?= $modelhead ?>'
                        :model-vehicle = '<?= $mdlVehicle ?>'
                        :model-identification = '<?= $mdlIdentification ?>'
                        :model-dependents  = '<?= $mdlDependents ?>'
                        :update-trails  = '<?= $updateTrails?>'
						:user-data = '<?= $user ?>'
                        >

                        </branch-accounts>
            </div>
    </div>
            <!-- /.box-body -->
</div>




