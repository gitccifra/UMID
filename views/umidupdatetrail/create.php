<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\UMIDUpdateTrail */

$this->title = 'Create Umidupdate Trail';
$this->params['breadcrumbs'][] = ['label' => 'Umidupdate Trails', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="umidupdate-trail-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
