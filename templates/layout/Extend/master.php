<!-- サイドメニュー部分 -->
<?php $this->start('sidebar-menu') ?>
<ul class="sidebar-menu">
    <li class="header">マスタ管理</li>
<!--    <li class="treeview">
        <a href="#">
            <i class="fa fa-folder"></i> <span>商品</span> <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul class="treeview-menu">
            <li><a href="<?php echo $this->Url->build('/products'); ?>"><i class="fa fa-circle-o"></i> 一覧</a></li>
            <li><a href="<?php echo $this->Url->build('/products/add'); ?>"><i class="fa fa-circle-o"></i> 新規追加</a></li>
        </ul>
    </li>
    <li class="treeview">
        <a href="#">
            <i class="fa fa-folder"></i> <span>グループ</span> <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul class="treeview-menu">
            <li><a href="<?php echo $this->Url->build('/groups'); ?>"><i class="fa fa-circle-o"></i> 一覧</a></li>
            <li><a href="<?php echo $this->Url->build('/groups/add'); ?>"><i class="fa fa-circle-o"></i> 新規追加</a></li>
        </ul>
    </li>-->
    <li class="treeview">
        <a href="#">
            <i class="fa fa-folder"></i> <span>物流センタ</span> <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul class="treeview-menu">
            <li><a href="<?php echo $this->Url->build('/centers'); ?>"><i class="fa fa-circle-o"></i> 一覧</a></li>
            <li><a href="<?php echo $this->Url->build('/centers/add'); ?>"><i class="fa fa-circle-o"></i> 新規追加</a></li>
        </ul>
    </li>
    <li class="treeview">
        <a href="#">
            <i class="fa fa-folder"></i> <span>倉庫</span> <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul class="treeview-menu">
            <li><a href="<?php echo $this->Url->build('/warehouses'); ?>"><i class="fa fa-circle-o"></i> 一覧</a></li>
            <li><a href="<?php echo $this->Url->build('/warehouses/add'); ?>"><i class="fa fa-circle-o"></i> 新規追加</a></li>
        </ul>
    </li>
    <li class="treeview">
        <a href="#">
            <i class="fa fa-folder"></i> <span>ベンダー</span> <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul class="treeview-menu">
            <li><a href="<?php echo $this->Url->build('/vendors'); ?>"><i class="fa fa-circle-o"></i> 一覧</a></li>
            <li><a href="<?php echo $this->Url->build('/vendors/add'); ?>"><i class="fa fa-circle-o"></i> 新規追加</a></li>
        </ul>
    </li>
    <li class="treeview">
        <a href="#">
            <i class="fa fa-folder"></i> <span>担当者</span> <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul class="treeview-menu">
            <li><a href="<?php echo $this->Url->build('/staffs'); ?>"><i class="fa fa-circle-o"></i> 一覧</a></li>
            <li><a href="<?php echo $this->Url->build('/staffs/add'); ?>"><i class="fa fa-circle-o"></i> 新規追加</a></li>
        </ul>
    </li>
    <li class="treeview">
        <a href="#">
            <i class="fa fa-folder"></i> <span>商品</span> <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul class="treeview-menu">
            <li><a href="<?php echo $this->Url->build('/products'); ?>"><i class="fa fa-circle-o"></i> 一覧</a></li>
            <li><a href="<?php echo $this->Url->build('/products/add'); ?>"><i class="fa fa-circle-o"></i> 新規追加</a></li>
        </ul>
    </li>
    <li class="header"></li>
    <li><a href="<?= $this->Url->build('/hacchu/input') ?>"><i class="fa fa-reply text-light-blue"></i>戻る</a></li>
</ul>
<?php $this->end() ?>

<?= $this->fetch('content') ?>