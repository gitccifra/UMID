<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\UMIDHeaderSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Umidheaders';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="umidheader-index">



	<div class="box box-solid">
            <div class="box-header with-border">
              <i class="fa fa-text-width"></i>

              <h3 class="box-title">TC Membership Masterlist</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <p>
			        <?= Html::a(Yii::t('app', 'Create New Member'), ['create'], [
						    'class' => 'btn btn-success',
						    'data' => [
						        'confirm' => 'Please verify that there were no matches for the aspirant that existed in the Facility. Click OK to continue.',
						        'method' => 'post',
						    ]
						]);?>
			    </p>
			    <?= GridView::widget([
			        'dataProvider' => $dataProvider,
					'filterModel' => $searchModel,
					'tableOptions' => [
						'class'=>'table table-hover'
					],
			        'columns' => [
			            ['class' => 'yii\grid\SerialColumn'],
			
			            'umid',
			        		[
			        				'attribute'=>'fullName',
			        				'value'=>function ($model, $key, $index, $column){
			        				return $model->FullName;
			    }
			    ],
			           // 'firstname',
			            //'middlename',
			           // 'lastname',
			           // 'extensionname',
			             'birthday',
			            // 'contact_no',
			
			            ['class' => 'yii\grid\ActionColumn',
			            		'visibleButtons' => [
			            				'delete' => false
							    ]
			    		],
			        ],
			    ]); ?>
            </div>
            <!-- /.box-body -->
    </div>






   
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    
</div>
