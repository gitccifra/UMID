<?php
use yii\helpers\Html;

/* @var $this \yii\web\View */
/* @var $content string */
?>



<header class="main-header">

    <?= Html::a('<span class="logo-mini"><img src = "'. Yii::$app->request->baseUrl . '/images/coop_logo.png" /></span><span class="logo-lg"><img src = "'. Yii::$app->request->baseUrl . '/images/coop_logo.png" /> <b>UMID|</b>Facility</span>', Yii::$app->homeUrl, ['class' => 'logo']) ?>
    <?php
    if(!Yii::$app->user->isGuest){
        ?>
        
       

 <nav class="navbar navbar-default navbar-static-top">
      <div class="container">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
            <span class="sr-only">Toggle navigationxx</span>
            <span class="icon-bar" style="background-color: white;"></span>
            <span class="icon-bar" style="background-color: white;"></span>
            <span class="icon-bar" style="background-color: white;"></span>
          </button>
      
        </div>
        <div id="navbar" class="navbar-collapse collapse">
           <?php
          echo yii\bootstrap\Nav::widget(
            [
                'options' => ['class' => 'nav navbar-nav treeview'],
                'items' => [
                    [
                        'label'     => 'Home',
                        'url'       => Yii::$app->homeUrl
                    ],
                    [
                        'label'     => 'Profile',
                        'url'       => '#', 
                        'visible'   => false
                    ],
                    [
                        'label'     => 'Members',
                        'items'      => [
                            [
                                'label'     => 'List', 
                            		'url'       => ['umidheader/index'],
                            		'visible'   => true,
                            ],
                            [
                                'label'     => 'Create', 
                            	'url'       => ['umidheader/create'],
                                'visible'   => true
                            ],

                        ],
                        'visible'   => true
                    ],
                		[
                				'label'     => 'Membership Transaction',
                				'items'      => [
                						[
                								'label'     => 'Application for Transfer',
                								'url'       => ['member/user/create'],
                								'visible'   => true,
                						],
                						[
                								'label'     => 'Withdrawal of Membership',
                								'url'       => ['member/user/create'],
                								'visible'   => true
                						],
                						
                				],
                				'visible'   => false
                		],
                    [
                        'label'     => 'Requests for Approval',
                    	
                    	'items'      => [
                    				[
                    						'label'     => 'Profile Updates',
                    						'url'       => ['umidheader/view-header-update'],
                    						'visible'   => true,
                    				],
                    				[
                    						'label'     => 'Branch Transaction Updates',
                    						'url'       => ['umidheader/show-branch-updates'],
                    						'visible'   => true
                    				],
                    				
                    		],
                        'visible'   => true
                    ],
                    // [
                    //     'label'     => 'User Logs',
                    //     'url'       => ['umidheader/user-logs']
                    // ],
                  
                ],
            ]
        ); 
        ?>
        
        <div class="navbar-custom-menu" style="float:right; ">

            <ul class="nav navbar-nav">

                <!-- Tasks: style can be found in dropdown.less -->
              
                <!-- User Account: style can be found in dropdown.less -->

                <li class="dropdown user user-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                       
                           <?php echo '<img src = "'. Yii::$app->request->baseUrl . '/images/coop_logo.png" class="user-image" alt="user img" />' ?>
                      
                        <span class="hidden-xs"><?php echo  \Yii::$app->user->identity->username; ?></span>
                    </a>
                    <ul class="dropdown-menu">
                        <!-- User image -->
                        <li class="user-header">
                            
                               	<?php echo '<img src = "'. Yii::$app->request->baseUrl . '/images/coop_logo.png"  alt="user img" />' ?>
                            

                            <p>
                                 <?php echo  \Yii::$app->user->identity->full_name; ?>
                                <small>Member since <?php echo date("M d, Y", strtotime('9/10/2018')); ?></small>
                            </p>
                        </li>
                        <!-- Menu Footer-->
                        <li class="user-footer">
                            <!--<div class="pull-left">
                                <a href="#" class="btn btn-default btn-flat">Profile</a>
                            </div>-->
                            <div class="pull-left">
                            <?= Html::a(
                                    'Change Password',
                                    ['/site/change-password'],
                                    ['data-method' => 'post', 'class' => 'btn btn-default btn-flat']
                                ) ?>
                            </div>
                            <div class="pull-right">
                                <?= Html::a(
                                    'Sign out',
                                    ['/site/logout'],
                                    ['data-method' => 'post', 'class' => 'btn btn-default btn-flat']
                                ) ?>
                            </div>
                        </li>
                    </ul>
                </li>
                <li>
			            <a href="#" data-toggle="control-sidebar"><i class="fa fa-"></i></a>
			    </li>
            </ul>
        </div>
        
        

        </div><!--/.nav-collapse -->
      </div>
    </nav>
    
   <?php }
    
    else
    {
    ?>
     <nav class="navbar navbar-fixed-top" role="navigation">
     	 <?php
        echo yii\bootstrap\Nav::widget(
            [
                'options' => ['class' => 'nav navbar-nav treeview'],
                'items' => [
                    [
                        'label'     => 'Login',
                    	'url'       => ['site/login']
                    ],
                	]
            ]);
                		?>
     </nav>
    
    <?php 
    }
    ?>
</header>
