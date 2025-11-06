<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\UMIDActiveBranch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="umidactive-branch-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'fk_umid')->textInput() ?>

    <?= $form->field($model, 'mem_type')->textInput() ?>

    <?= $form->field($model, 'mem_status')->textInput() ?>

    <?= $form->field($model, 'customer_id')->textInput() ?>

    <?= $form->field($model, 'date_entry')->textInput() ?>

    <?= $form->field($model, 'status')->textInput() ?>

    <?= $form->field($model, 'branch_code')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
