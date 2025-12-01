<?php
/** @var array $loginUser */
?>
<nav class="navbar navbar-static-top" role="navigation">
    <div class="container-fluid">
        <div class="collapse navbar-collapse">
            <ul class="nav navbar-nav">

                <li class="dropdown">
                    <a href="<?= $this->Url->build('/nyuka-yotei/form') ?>">出荷予定</a>
                </li>
<?php /*
                <li class="dropdown">
                    <a href="<?= $this->Url->build('/nouhin/form') ?>">納品単価</a>
                </li>
*/ ?>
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
