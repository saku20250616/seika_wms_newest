<?php
/** @var array $origins */
$this->assign('title', '産地マスタ');
?>
<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>
    産地マスタ
    <span class="pull-right"><?= $this->Html->link('新規登録', ['action' => 'add'], ['class'=>'btn btn-info']) ?></span>
  </h1>
</section>

<!-- Main content -->
<section class="content">
  <div class="row">
    <div class="col-xs-12">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title">産地</h3>
          <div class="box-tools">
<!--
            <form action="<?php echo $this->Url->build(); ?>" method="POST">
              <div class="input-group input-group-sm"  style="width: 180px;">
                <input type="text" name="search" class="form-control" placeholder="<?= __('Fill in to start search') ?>">
                <span class="input-group-btn">
                <button class="btn btn-info btn-flat" type="submit"><?= __('Filter') ?></button>
                </span>
              </div>
            </form>
-->
          </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
          <table class="table table-hover">
            <thead>
              <tr>
                <th><?= $this->Paginator->sort('id', 'ID') ?></th>
                <th><?= $this->Paginator->sort('name', '産地名') ?></th>
                <th><?= $this->Paginator->sort('origin_area_id', 'エリア') ?></th>
                <th><?= $this->Paginator->sort('order_no', '表示順') ?></th>
                <th> </th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($origins as $origin): ?>
              <tr>
                <td><?= $this->Number->format($origin->id) ?></td>
                <td><?= h($origin->name) ?></td>
                <td><?= $origin->has('origin_area') ? $origin->origin_area->name : '' ?></td>
                <td><?= $this->Number->format($origin->order_no) ?></td>
                <td class="actions" style="white-space:nowrap">
                  <?= $this->Html->link('編集', ['action' => 'edit', $origin->id], ['class'=>'btn btn-success']) ?>
                  <?= $this->Form->postLink('削除', ['action' => 'delete', $origin->id], ['confirm' => '削除しますか？', 'class'=>'btn btn-danger']) ?>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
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
