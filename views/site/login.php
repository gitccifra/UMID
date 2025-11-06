<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model app\models\LoginForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use app\models\User;

$this->title = 'Login';
?>

<div class="login-box">
	
		<div class="login-logo">        
            <img src = "<?php echo \Yii::$app->request->BaseUrl ?>/images/coop_logo.png" />
       
           
        </div>
        
    <div class="login-box-body" style="margin-top: -70px;">
        <div class="login-logo" style="margin-top: 23px;">        
            <b>UMID </b> FACILITY
           
        </div>
		 <p class="login-box-msg">Sign in to start your session</p>
        <?php 
                $form = ActiveForm::begin(
                [
                    'id' => 'login-form',
                ]); 
            ?>
                <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>

                <?= $form->field($model, 'password')->passwordInput() ?>
				<div class="row">
			        <div class="col-xs-8">
			       		   <div class="checkbox icheck">
						     <?php //$form->field($model, 'rememberMe')->checkbox(); ?>
						    </div>
			        </div>
			        <!-- /.col -->
			        <div class="col-xs-4">
			          <?= Html::submitButton('Login', ['class' => 'btn btn-primary', 'name' => 'login-button']) ?>
			        </div>
			        <!-- /.col -->
			    </div>
                <div class="row">
                 
                </div>

        <?php ActiveForm::end(); ?>
        
        

      </div>
      <!-- /.login-box-body -->
</div>
<?php
$this->registerJs("
	$(function () {
    
    // Remember Me checkbox style
    $('input').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%' // optional
    });
    // Auto-focus
    $('input[type=text]').first().focus();
  });
", $this::POS_END );
?>
