<?php $this->extend('../Layout/Extend/master') ?>
<section class="content-header">
  <h1>
    物流センタマスタ
    <small><?= __('新規登録') ?></small>
  </h1>
  <ol class="breadcrumb">
    <li>
    <?= $this->Html->link('<i class="fa fa-dashboard"></i> '.__('一覧に戻る'), ['action' => 'index'], ['escape' => false]) ?>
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
          <h3 class="box-title"><?= __('入力フォーム') ?></h3>
        </div>
        <!-- /.box-header -->
        <!-- form start -->
        <?= $this->Form->create($center, array('role' => 'form')) ?>
          <div class="box-body">
          <?php
            echo $this->Form->input('name',['label' => 'センタ名']);
            echo $this->Form->input('zip',['label' => '郵便番号']);
            echo $this->Form->input('address1',['label' => '住所1']);
            echo $this->Form->input('address2',['label' => '住所2']);
            echo $this->Form->input('tel',['label' => '電話番号']);
            echo $this->Form->input('fax',['label' => 'FAX番号']);
            echo $this->Form->input('order_no',['label' => '表示順','default' => $max_no]);
            echo $this->Form->input('disable_flg',['label' => '非表示']);
/*            echo $this->Form->input('deleted'); */
          ?>
          </div>
          <!-- /.box-body -->
          <div class="box-footer">
            <?= $this->Form->button(__('新規登録')) ?>
          </div>
        <?= $this->Form->end() ?>
      </div>
    </div>
  </div>
</section>
