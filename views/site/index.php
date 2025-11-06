<?php

use app\models\User;

/* @var $this yii\web\View */

$this->title = 'TC UMID FACILITY';
?>
<div class="site-index">
    <div class="box box-primary direct-chat direct-chat-primary">
        <div class="box-header with-border">
            <h3 class="box-title">TAGUM COOPERATIVE UNIFIED MEMBERSHIP IDENTIFICATION FACILITY (V.1.0)</h3>
        </div>
        <div class="box-body">
           
           <?php 
           if($message=='edited')
           {?>
           	
           	<div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-check"></i> Alert!</h4>
                You have successfully changed you password!
              </div>
           	<?php 
           }
           ?>
           
            <div  class="row">
                <div class="col-md-3">
                    <div class="box box-primary">
                        <div class="box-body box-profile">
                            <img class="profile-user-img img-responsive " style="width:200px;" src="<?php echo \Yii::$app->request->BaseUrl ?>/images/coop_logo.png" alt="User profile picture">
                            <br/>
                            <ul class="list-group list-group-unbordered">
                                <li class="list-group-item">
                                  <b>Total Profile Count (SCG)</b> <a class="pull-right"><?php echo number_format((integer)$countAll, 0, '.', ','); ?></a>
                                </li>
                                <li class="list-group-item">
                                  <b>Encoded for the Month</b> <a class="pull-right">-</a>
                                </li>
                                <li class="list-group-item">
                                  <b>Developer Contact</b> <a class="pull-right">+639956191102</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-9">
                    <div class="box box-success">
                        <div class="box-header with-border">
                            <h3 class="box-title text-green"> <i class="fa fa-fw fa-download"></i>Version 1.1 UPDATES</h3>

                           
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">
                            <blockquote class="blockquote">
							  <p class="mb-0">This Facility aims to provide a uniform ID System for Tagum Cooperative Members for solving issues regarding Members' identity tracking and to improve Tagum Cooperative's Member Profile updating and integrity.</p>
							  <footer class="blockquote-footer">UMID FACILITY <cite title="Source Title">Objective</cite></footer>
							</blockquote>
							
							<ul class="products-list product-list-in-box">
				                <li class="item">
				                  <div class="product-img">
				                   
				                  </div>
				                  <div class="product-info">
				                    <a href="javascript:void(0)" class="product-title">(Re)determine Validations
				                      <span class="label label-warning pull-right">feature fix</span></a>
				                    <span class="product-description">
				                          Disabled strict validation to employer and business fields to complement the Express Encoding in local ICAS.
				                        </span>
				                  </div>
				                </li>
				                <!-- /.item -->
				                <li class="item">
				                  <div class="product-img">
				                  
				                  </div>
				                  <div class="product-info">
				                    <a href="javascript:void(0)" class="product-title"> Enhanced User Experience
				                      <span class="label label-warning pull-right">feature fix</span></a>
				                    
				                          <ul class="product-description">
				                          	<li>Set the PROCEED as default selected button when prompted to continue transaction or not.</li>
				                          	<li>Provided a "waiting" or "loading" interfaces to let the users know if the transaction is already done.</li>
				                          	<li>Larger icon buttons for ease of clicking.</li>
				                          	<li>Faster loading in Browsing Locations.</li>
				                          </ul>
				                       
				                  </div>
				                </li>
				                <!-- /.item -->
				                
				              </ul>
              				
                        </div>
                        <div class="box-footer text-center">
                            <a href="javascript:void(0)" class="uppercase">TC UMID FACILITY V.1.0</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="box-footer">
        </div>
    </div>
</div>
 
