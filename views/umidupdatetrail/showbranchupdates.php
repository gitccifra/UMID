<?php
use yii\helpers\Html;




$forUpdates = yii\helpers\Html::encode(json_encode($forUpdates, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
?>

<div class="umidupdate-trail-create">	
	<show-branch-updates
		:for-approval='<?= $forUpdates?>'
	>
	
	</show-branch-updates>
	
</div>