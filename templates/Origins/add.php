<?php
/** @var $origin */
/** @var array $originAreas */
?>
<section class="content-header">
  <h1>
    産地
    <small>新規登録</small>
  </h1>
  <ol class="breadcrumb">
    <li>
    <?= $this->Html->link('<i class="fa fa-dashboard"></i> '.'一覧に戻る', ['action' => 'index'], ['escape' => false]) ?>
    </li>
  </ol>
</section>

<!-- Main content -->
<section class="content">
  <div class="row">
    <!-- left column -->
    <div class="col-md-12">
      <!-- general form elements -->
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">入力フォーム</h3>
        </div>
        <!-- /.box-header -->
        <!-- form start -->
        <?= $this->Form->create($origin, array('role' => 'form')) ?>
          <div class="box-body">
          <?php
            echo $this->Form->input('name', ['label' => '産地名']);
            echo $this->Form->input('origin_area_id', ['options' => $originAreas, 'label' => 'エリア']);
            echo $this->Form->input('order_no', ['label' => '順番']);
            echo $this->Form->input('disable_flg', ['type' => 'hidden', 'value' => 0]);
            //echo $this->Form->input('deleted');
          ?>
          </div>
          <!-- /.box-body -->
          <div class="box-footer">
            <?= $this->Form->button('登録') ?>
          </div>
        <?= $this->Form->end() ?>
      </div>
    </div>
  </div>
</section>

