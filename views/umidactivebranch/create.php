<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\UMIDActiveBranch */

$this->title = 'Create Umidactive Branch';
$this->params['breadcrumbs'][] = ['label' => 'Umidactive Branches', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="umidactive-branch-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
