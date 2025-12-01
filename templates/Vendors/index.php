<?php
/** @var array $vendors */
?>
<?php $this->extend('../Layout/Extend/master') ?>
<?= $this->Html->css('masta.css') ?>
<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>
    ベンダーマスタ
    <span class="pull-right"><?= $this->Html->link(__('新規登録'), ['action' => 'add'], ['class'=>'btn btn-success btn-xs']) ?></span>
  </h1>
</section>

<!-- Main content -->
<section class="content">
  <div class="row">
    <div class="col-xs-12">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title"><!--<?= __('List of') ?>--> ベンダー一覧</h3>
          <div class="box-tools">
            <form action="<?php echo $this->Url->build(); ?>" method="POST">
              <div class="input-group input-group-sm"  style="width: 180px;">
                <input type="text" name="search" class="form-control" placeholder="<?= __('検索条件を入力してください') ?>">
                <span class="input-group-btn">
                <button class="btn btn-info btn-flat" type="submit"><?= __('検索') ?></button>
                </span>
              </div>
            </form>
          </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
          <table class="table table-hover">
            <tr>
              <th><?= $this->Paginator->sort('id',['label' => 'ID']) ?></th>
              <th><?= $this->Paginator->sort('name',['label' => 'ベンダー名']) ?></th>
              <th><?= $this->Paginator->sort('zip', '郵便番号') ?></th>
              <th><?= $this->Paginator->sort('住所1') ?></th>
              <th><?= $this->Paginator->sort('住所2') ?></th>
              <th><?= $this->Paginator->sort('電話番号') ?></th>
              <th><?= $this->Paginator->sort('FAX番号') ?></th>
              <th><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($vendors as $vendor): ?>
            <?php if(isset($vendor->disable_flg) && $vendor->disable_flg != "" && $vendor->disable_flg != "0"){ ?>
              <tr class="disable_true">
            <?php }else{ ?>
              <tr>
            <?php } ?>
                <td><?= $this->Number->format($vendor->id) ?></td>
                <td><?= h($vendor->name) ?></td>
                <td><?= h($vendor->zip) ?></td>
                <td><?= h($vendor->address1) ?></td>
                <td><?= h($vendor->address2) ?></td>
                <td><?= h($vendor->tel) ?></td>
                <td><?= h($vendor->fax) ?></td>
                <td><?= h($vendor->email) ?></td>
                <td class="actions" style="white-space:nowrap">
                  <?php /* $this->Html->link(__('View'), ['action' => 'view', $vendor->id], ['class'=>'btn btn-info btn-xs']) */ ?>
                  <?= $this->Html->link(__('編集'), ['action' => 'edit', $vendor->id], ['class'=>'btn btn-warning btn-xs']) ?>
                  <?= $this->Form->postLink(__('削除'), ['action' => 'delete', $vendor->id], ['confirm' => __('Confirm to delete this entry?'), 'class'=>'btn btn-danger btn-xs']) ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </table>
        </div>
        <!-- /.box-body -->
        <div class="box-footer clearfix">
          <ul class="pagination pagination-sm no-margin pull-right">
            <?php echo $this->Paginator->numbers(); ?>
          </ul>
        </div>
      </div>
      <!-- /.box -->
    </div>
  </div>
</section>
<!-- /.content -->
