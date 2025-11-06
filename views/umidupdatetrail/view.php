<?php

use yii\helpers\Html;
use yii\widgets\DetailView;


/* @var $this yii\web\View */
/* @var $model app\models\UMIDUpdateTrail */

$this->title = 'sdsd';
$this->params['breadcrumbs'][] = ['label' => 'Umidupdate Trails', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$model = yii\helpers\Html::encode(json_encode($model, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));



?>
<div class="umidupdate-trail-view">


		
    

   <umid-profile-approval
   :base-url='<?= json_encode(Yii::$app->request->baseUrl) ?>'
   :member-info='<?= $model ?>'
   
   >
   
   </umid-profile-approval>

</div>
