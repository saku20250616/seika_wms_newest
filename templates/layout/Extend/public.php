<!-- サイドメニュー部分 -->
<?php $this->start('sidebar-menu') ?>
<?php /*
<ul class="sidebar-menu">
    <li class="header">MAIN NAVIGATION</li>
    <li class="treeview">
        <a href="#">
            <i class="fa fa-folder"></i> <span>発注処理</span> <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul class="treeview-menu">
            <li><a href="<?= $this->Url->build('/yosoku-tanaoroshi/') ?>"><i class="fa fa-circle-o"></i> 予測棚卸・店舗発注照会</a></li>
            <li><a href="<?= $this->Url->build('/hacchu/input') ?>"><i class="fa fa-circle-o"></i> 発注入力</a></li>
<!--
            <li><a href="<?= $this->Url->build('/hacchu/rows') ?>"><i class="fa fa-circle-o"></i> 発注明細表示</a></li>
-->
        </ul>
    </li>
    <li class="treeview">
        <a href="#">
            <i class="fa fa-folder"></i> <span>入荷処理</span> <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul class="treeview-menu">
            <li><a href="<?= $this->Url->build('/nyuka-yotei/input') ?>"><i class="fa fa-circle-o"></i> 入荷予定出力</a></li>
            <li><a href="<?= $this->Url->build('/nyuka/kenpin2') ?>"><i class="fa fa-circle-o"></i> HHT入荷検品処理</a></li>
<!--
            <li><a href="<?= $this->Url->build('/nyuka-yotei/rows') ?>"><i class="fa fa-circle-o"></i> 未入荷一覧表出力</a></li>
-->
        </ul>
    </li>
    <li class="treeview">
        <a href="#">
            <i class="fa fa-folder"></i> <span>出荷処理</span> <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul class="treeview-menu">
            <li><a href="<?= $this->Url->build('/syukka/form1'); ?>">出荷指示（市場指示分）</a></li>
            <li><a href="<?= $this->Url->build('/syukka/form2'); ?>">出荷指示（物流センター分）</a></li>
            <li><a href="<?= $this->Url->build('/shukka-jisseki-edit/') ?>">出荷実績訂正</a></li>
            <li><a href="<?= $this->Url->build('/syukka/collect') ?>">リフト出荷検品</a></li>
            <!--
            <li><a href="<?=  $this->Url->build('/syukka/input') ?>"><i class="fa fa-circle-o"></i> 出荷調整入力</a></li>
            <li><a href="<?=  $this->Url->build('/syukka/list') ?>"><i class="fa fa-circle-o"></i> 出荷一覧</a></li>
            -->
        </ul>
    </li>
<!--
    <li class="treeview">
        <a href="#">
            <i class="fa fa-folder"></i> <span>締め処理</span> <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul class="treeview-menu">
            <li><a href="#"><i class="fa fa-circle-o"></i> 実績送信処理</a></li>
            <li><a href="#"><i class="fa fa-circle-o"></i> 日次確定処理</a></li>
        </ul>
    </li>
-->
    <li class="treeview">
        <a href="#">
            <i class="fa fa-folder"></i> <span>棚卸処理</span> <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul class="treeview-menu">
            <li><a href="<?= $this->Url->build('/tanas/input') ?>"><i class="fa fa-circle-o"></i> 棚卸実績入力</a></li>
            <li><a href="<?= $this->Url->build('/stocks/adjust') ?>"><i class="fa fa-circle-o"></i> 在庫調整入力</a></li>

          <!--
					  <li><a href="<?= $this->Url->build('/tanaoroshi/list') ?>"><i class="fa fa-circle-o"></i> 棚卸一覧</a></li>
					  <li><a href="#"><i class="fa fa-circle-o"></i> 棚卸確定・送信</a></li>
					  <li><a href="<?= $this->Url->build('/zaiko/input') ?>"><i class="fa fa-circle-o"></i> 在庫調整入力</a></li>
					  <li><a href="<?= $this->Url->build('/zaiko/list') ?>"><i class="fa fa-circle-o"></i> 在庫照会</a></li>
		  -->
        </ul>
    </li>
    <li class="treeview">
        <a href="#">
            <i class="fa fa-folder"></i> <span>移動処理</span> <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul class="treeview-menu">
          <li><a href="<?= $this->Url->build('/idou/input') ?>"><i class="fa fa-circle-o"></i> センター間移動入力</a></li>
          <li><a href="<?= $this->Url->build('/idou/accept') ?>"><i class="fa fa-circle-o"></i> センター間移動検収</a></li>
        </ul>
    </li>
    <li class="treeview">
        <a href="#">
            <i class="fa fa-folder"></i> <span>経費管理</span> <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul class="treeview-menu">
            <li><a href="<?= $this->Url->build('/nouhin/form') ?>"><i class="fa fa-circle-o"></i> 納品書入力</a></li>
<!--
            <li><a href="#"><i class="fa fa-circle-o"></i> 納品書一覧</a></li>
            <li><a href="#"><i class="fa fa-circle-o"></i> 納品書照会</a></li>
-->
        </ul>
    </li>
    <li class="header">システム</li>
    <li><a href="<?= $this->Url->build('/centers') ?>"><i class="fa fa-briefcase text-light-blue"></i>マスタ管理</a></li>
</ul>
*/ ?>
<?php $this->end() ?>

<?= $this->fetch('content') ?>