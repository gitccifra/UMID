<aside class="main-sidebar">

    <section class="sidebar" style="height: auto;">

        <!-- Sidebar user panel -->
        <!--<div class="user-panel">
            <div class="pull-left image">
                <img src="<?= $directoryAsset ?>/img/user2-160x160.jpg" class="img-circle" alt="User Image"/>
            </div>
            <div class="pull-left info">
                <p>Alexander Pierce</p>

                <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
            </div>
        </div>

        <form action="#" method="get" class="sidebar-form">
            <div class="input-group">
                <input type="text" name="q" class="form-control" placeholder="Search..."/>
              <span class="input-group-btn">
                <button type='submit' name='search' id='search-btn' class="btn btn-flat"><i class="fa fa-search"></i>
                </button>
              </span>
            </div>
        </form>
        <!-- /.search form -->
        <?php
        if(!Yii::$app->user->isGuest){
            echo dmstr\widgets\Menu::widget(
                [
                    'options' => ['class' => 'sidebar-menu tree', 'data-widget' => 'tree'],
                    'items' => [
                        ['label' => 'QUICK MENU', 'options' => ['class' => 'header']],
                    	
                        [
                            'label'     => 'Home',
                            'icon'      => 'home', 
                            'url'       => Yii::$app->homeUrl
                        ],
                        [
                            'label'     => 'Members',
                            'icon'      => 'user-o', 
                            'items'      => [
                                [
                                    'label'     => 'List', 
                                    'url'       => ['member/user/list'], 
                                    'visible'   => true
                                ],
                                [
                                    'label'     => 'Create', 
                                    'url'       => ['member/user/create'], 
                                    'visible'   => true
                                ],

                            ],
                            'visible'   => true 
                        ],
                    		
                    	
                    		[
                    				'label'     => 'Membership Transaction',
                    				'icon'      => 'user-o',
                    				'items'      => [
                    						[
                    								'label'     => 'Application for Transfer',
                    								'url'       => ['member/user/list'],
                    								'visible'   => true
                    						],
                    						[
                    								'label'     => 'Withdrawal of Membership',
                    								'url'       => ['member/user/create'],
                    								'visible'   => true
                    						],
                    						
                    				],
                    				'visible'   => true
                    		],
                    		[
                    				'label'     => 'Requests for Approval',
                    				'icon'      => 'home',
                    				'url'       => Yii::$app->homeUrl
                    		],
                    		[
                    				'label'     => 'Reports',
                    				'icon'      => 'home',
                    				'url'       => Yii::$app->homeUrl
                    		],
                    ],
                ]
            ); 
        }
        else{
            echo dmstr\widgets\Menu::widget(
                [
                    'options' => ['class' => 'sidebar-menu'],
                    'items' => [
                        ['label' => 'QUICK MENU', 'options' => ['class' => 'header']],
                        ['label' => 'Login', 'url' => ['site/login'], 'visible' => Yii::$app->user->isGuest],
                    ],
                ]
            ); 
        }

        ?>



    </section>

</aside>
