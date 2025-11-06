<?php 

use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="box box-solid">
            <div class="box-header with-border">
              <i class="fa fa-text-width"></i>

              <h3 class="box-title">Change Password UI</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
            
             	<div class="umidheader-form">
             		<?php $form = ActiveForm::begin(); ?>

						    
						
						    <?= $form->field($model, 'full_name')->textInput(['disabled' => true]) ?>
						    
						    <?= $form->field($model, 'branch_code')->textInput(['disabled' => true]) ?>
						    
							<?= $form->field($model, 'role')->textInput(['disabled' => true]) ?>
							
							<?= $form->field($model, 'username')->textInput(['disabled' => true]) ?>
							
							<?= $form->field($model, 'prevPassword')->passwordInput(['disabled'=>true])->hiddenInput()->label(false) ?>
							
							<?= $form->field($model, 'formerPassword')->passwordInput() ?>
							
							<?= $form->field($model, 'newPassword')->passwordInput() ?>
							
							<?= $form->field($model, 'retypeNewPassword')->passwordInput() ?>
							
						    <div class="form-group">
						        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
						    </div>

    					<?php ActiveForm::end(); ?>
             	</div>
            </div>
            <!-- /.box-body -->
 </div>