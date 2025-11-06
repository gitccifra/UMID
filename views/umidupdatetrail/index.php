<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel app\models\UMIDUpdateTrailSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Umidupdate Trails';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="umidupdate-trail-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>


<?php Pjax::begin(); ?>    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
        	[
        			'attribute'=>'fullName',
        			'value'=>function ($model, $key, $index, $column){
        			return $model->FullName;
					}
			],
           // 'fk_umid',
            //'firstname',
            //'middlename',
            //'lastname',
             'extensionname',
             'birthday',
            // 'contact_no',
            // 'transacted_by',
            // 'date_transacted',
            // 'approved_by',
            // 'date_approved',
             'status',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
<?php Pjax::end(); ?></div>
