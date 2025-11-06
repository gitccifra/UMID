<?php
use yii\helpers\Html;

/* @var $this \yii\web\View */
/* @var $content string */

    if (class_exists('backend\assets\AppAsset')) 
    {
        backend\assets\AppAsset::register($this);
    }
    else 
    {
        app\assets\AppAsset::register($this);
    }

    dmstr\web\AdminLteAsset::register($this);

    $directoryAsset = Yii::$app->assetManager->getPublishedUrl('@vendor/almasaeed2010/adminlte/dist');
?>



<?php $this->beginPage() ?>

    <!DOCTYPE html>

    <html lang="<?= Yii::$app->language ?>">

        <head>
            <meta charset="<?= Yii::$app->charset ?>"/>
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <?= Html::csrfMetaTags() ?>
            
            <title><?= Html::encode($this->title) ?></title>
            <?php $this->head() ?>
            <link href="http://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.9/summernote.css" rel="stylesheet">
        </head>

        <body class="hold-transition skin-blue fixed sidebar-collapse">

            <?php $this->beginBody() ?>

            <div class="wrapper">

                <?= $this->render(
                    'header.php',
                    [
                        'directoryAsset'    => $directoryAsset
                    ]
                ) ?>

             

                <?= $this->render(
                    'content.php',
                    [
                        'content'           => $content, 
                        'directoryAsset'    => $directoryAsset
                    ]
                ) ?>

            </div>

            <?php $this->endBody() ?>
			<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.9/summernote.js"></script>
			<script>
        $(document).ready(function() {
            $('#summernote').summernote({
                height: '700px'
            })
        })
    </script>
        </body>

    </html>
    
	<style>
		/* table {
			background-color:black !important;
		}
		
		table thead tr th {
			color: white;
		}
		table tbody tr td {
			color: white;
		}
		
		.table-hover tbody tr:hover td, .table-hover tbody tr:hover th {
		  background-color: #2d4887;
		} */
	</style>



<?php $this->endPage() ?>
