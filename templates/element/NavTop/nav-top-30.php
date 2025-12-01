<?php
/** @var array $loginUser */
?>
<nav class="navbar navbar-static-top" role="navigation">
    <div class="container-fluid">
        <div class="collapse navbar-collapse">
            <ul class="nav navbar-nav">
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button">発注 <span class="caret"></span></a>
                    <ul class="dropdown-menu" role="menu">
                        <?php /*
                    <li><a href="<?= $this->Url->build('/furiwake/buyer-form'); ?>">欠品商品発注及び出荷指示</a></li>
*/ ?>
                        <li><a href="<?= $this->Url->build('/hacchu/input') ?>">発注入力</a></li>
                        <li><a href="<?= $this->Url->build('/hacchu/data') ?>">発注一覧（履歴）</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button">入荷 <span class="caret"></span></a>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="<?= $this->Url->build('/nyuka-yotei/form') ?>">ReFAX入力（入荷予定）</a></li>
                        <li><a href="<?= $this->Url->build('/nyuka/kenpin2') ?>">HHT入荷検品処理</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button">市場 <span class="caret"></span></a>
                    <ul class="dropdown-menu" role="menu">
<!--                        <li><a href="--><?php //echo $this->Url->build('/furiwake/keppin-form') ?><!--">買付指示商品</a></li>-->
                        <li><a href="<?php echo $this->Url->build('/mochiage-shizi/form') ?>">持上指示商品</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button">出荷 <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li><a href="<?= $this->Url->build('/furiwake/form') ?>">振分データ取り込み</a></li>
                        <li><a href="<?= $this->Url->build('/syukka/form4'); ?>">旧バイヤー出荷指示</a></li>
                        <li><a href="<?= $this->Url->build('/buyer-syukka-shizi/form'); ?>">新バイヤー出荷指示</a></li>
                        <li><a href="<?= $this->Url->build('/syukka/form2'); ?>">センター集品表/〇表印刷</a></li>
                        <li><a href="<?= $this->Url->build('/syukka/collect') ?>">リフト出荷検品</a></li>
<?php /*
                        <li><a href="<?= $this->Url->build('/ichiba-kenpin/form') ?>">市場検品</a></li>
*/ ?>
                    </ul>
                </li>

                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button">在庫 <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li><a href="<?= $this->Url->build('/tanas/input') ?>">棚卸実績入力</a></li>
                        <li><a href="<?= $this->Url->build('/stocks/adjust') ?>">在庫調整入力</a></li>
                    </ul>
                </li>

                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button">ＤＣ <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li><a href="<?= $this->Url->build('/idou/input') ?>">センター間移動入力</a></li>
                        <li><a href="<?= $this->Url->build('/idou/accept') ?>">センター間移動検収</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button">店舗補充 <span class="caret"></span></a>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button">経理 <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li><a href="<?= $this->Url->build('/nouhin/form') ?>">納品書入力</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button">設定 <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li><a href="<?= $this->Url->build('/data/form') ?>">物流データCSV作成</a></li>
                        <li><a href="<?= $this->Url->build('/vendors/manage') ?>">ベンダー市場経由設定</a></li>
                        <li><a href="<?= $this->Url->build('/products/index') ?>">商品マスタ設定</a></li>
                        <li><a href="<?= $this->Url->build('/staffs/index') ?>">ユーザー設定</a></li>
                        <li><a href="<?= $this->Url->build('/origins/index') ?>">産地設定</a></li>
                        <li><a href="<?= $this->Url->build('/tenpo/index') ?>">店舗設定</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="<?php echo $this->Url->build('/data/send-form') ?>">データ送信</a>
                </li>
            </ul>

            <ul class="nav navbar-nav navbar-right">
            <?php /*
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" id="upload-csv" @click="$sendData">
                        データ送信
                    </a>
                </li>
 */ ?>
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
