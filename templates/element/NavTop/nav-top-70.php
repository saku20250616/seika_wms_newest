<?php
/** @var array $loginUser */
?>
<nav class="navbar navbar-static-top" role="navigation">
    <div class="container-fluid">
        <div class="collapse navbar-collapse">
            <ul class="nav navbar-nav">

                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button">出荷 <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li><a href="<?= $this->Url->build('/furiwake/form') ?>">振分データ取り込み</a></li>
                    </ul>
                </li>

                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button">設定 <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li><a href="<?= $this->Url->build('/vendors/manage') ?>">ベンダー市場経由設定</a></li>
                        <li><a href="<?= $this->Url->build('/products/index') ?>">商品マスタ設定</a></li>
                    </ul>
                </li>
            </ul>

            <ul class="nav navbar-nav navbar-right">
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <?php //echo $this->Html->image('user2-160x160.jpg', array('class' => 'user-image', 'alt' => 'User Image')); ?>
                        <i class="glyphicon glyphicon-user"></i>
                        <span class="hidden-xs"><?= h($loginUser['name']) ?></span>
                    </a>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="<?= $this->Url->build('/staffs/logout') ?>">ログアウト</a></li>
                    </ul>
                </li>
            </ul>
            <p class="navbar-text navbar-right" style="color:#ffffff"><?= $this->Time->format(new \Cake\Chronos\Date(), 'yy/MM/dd') ?></p>
            <p class="navbar-text navbar-right area-name"><?php echo $this->getRequest()->getSession()->read('center_name') ?></p>
        </div>
    </div>
</nav>
