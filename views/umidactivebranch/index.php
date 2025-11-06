<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel app\models\UMIDActiveBranchSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Umidactive Branches';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="umidactive-branch-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Umidactive Branch', ['create'], ['class' => 'btn btn-success']) ?>
    </p>
<?php Pjax::begin(); ?>    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'fk_umid',
            'mem_type',
            'mem_status',
            'customer_id',
            // 'date_entry',
            // 'status',
            // 'branch_code',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
<?php Pjax::end(); ?></div>
