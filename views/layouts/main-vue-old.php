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
         </head>

        <body class="hold-transition skin-blue fixed  sidebar-collapse">

            <?php $this->beginBody() ?>

            <div class="wrapper"  id = 'vue-app'>
                <div id="main_preloader" class="main-preloader"></div>

                <?= $this->render(
                    'header.php',
                    [
                        'directoryAsset'    => $directoryAsset
                    ]
                ) ?>

                <?= $this->render(
                    'left.php',
                    [
                        'directoryAsset'    => $directoryAsset
                    ]
                )
                ?>

                <?= $this->render(
                    'content.php',
                    [
                        'content'           => $content, 
                        'directoryAsset'    => $directoryAsset
                    ]
                ) ?>

            </div>

            <?php $this->endBody() ?>
            <script> 
            window.Yii = {
            'csrfToken': "<?php echo Yii::$app->request->csrfToken; ?>",
            'baseUrl': "<?php echo Yii::$app->request->baseUrl; ?>",
            'activeBranch': "<?php echo isset(\Yii::$app->user->identity->role) ? \Yii::$app->user->identity->branch_code : ""?>"
            }; </script>
            <script src = '<?php echo Yii::$app->request->baseUrl; ?>/js/main-v2-2.js ?>'> </script>
		
        </body>

    </html>
    
    <!-- <style>
		.box {
		background-color:black;
		}
		
		.box-footer {
		background-color:black;
		}
		
		.el-picker-panel {
		background: lightgrey;
		}
		
		.el-input__inner {
			background: lightgrey;
		}
		
		p, b {
			color:white !important;
		}
		
		.box-title {
			color:white !important;
		}
		
		.el-tabs__item {
			color:white;
		}
		.el-form-item__label {
			color: white !important;
		}
		
		.el-card {
			background-color:black;
		}
		
		.el-table__header-wrapper table {
			background-color:black;
		}
		
		.el-table th, .el-table tr {
		    background-color: black;
		}
		
		.el-carousel__mask, .el-cascader-menu, .el-cascader-menu__item.is-disabled:hover, .el-collapse-item__header, .el-collapse-item__wrap {
		   background-color: inherit !important;
		}
		
		.el-collapse-item__header {
			color: white;
		}
		
		table {
			background-color:black !important;
		}
	</style> -->

<?php $this->endPage() ?>
