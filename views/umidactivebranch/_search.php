<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\UMIDActiveBranchSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="umidactive-branch-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'fk_umid') ?>

    <?= $form->field($model, 'mem_type') ?>

    <?= $form->field($model, 'mem_status') ?>

    <?= $form->field($model, 'customer_id') ?>

    <?php // echo $form->field($model, 'date_entry') ?>

    <?php // echo $form->field($model, 'status') ?>

    <?php // echo $form->field($model, 'branch_code') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
