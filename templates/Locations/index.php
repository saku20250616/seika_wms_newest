<?php
$this->Html->script('Locations/index', ['block' => true]);
?>
<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>
    倉庫マスタ
    <div class="pull-right"><?= $this->Html->link('新規追加', ['action' => 'add'], ['class'=>'btn btn-success btn-xs']) ?></div>
  </h1>
</section>

<!-- Main content -->
<section class="content">
  <div class="row">
    <div class="col-xs-12">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title">倉庫一覧</h3>
          <div class="box-tools">
            <form id="searchForm" action="<?php echo $this->Url->build(); ?>" method="POST">
<?php /*
              <div class="input-group input-group-sm"  style="width: 180px;">
                <input type="text" name="search" class="form-control" placeholder="<?= __('Fill in to start search') ?>">
                <span class="input-group-btn">
                <button class="btn btn-info btn-flat" type="submit"><?= __('Filter') ?></button>
                </span>
              </div>
*/ ?>
                <?php echo $this->Form->input('center_id', ['options' => $centers, 'label' => false]); ?>
            </form>
          </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
          <table class="table table-hover">
            <thead>
              <tr>
                <th><?= $this->Paginator->sort('no', '店番') ?></th>
                <th><?= $this->Paginator->sort('name', '店舗名') ?></th>
                <th><?= __('Actions') ?></th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($locations as $location): ?>
              <tr>
                <td><?= $this->Number->format($location->no) ?></td>
                <td><?= h($location->name) ?></td>
                <td class="actions" style="white-space:nowrap">
                  <?= $this->Html->link('編集', ['action' => 'edit', $location->id], ['class'=>'btn btn-warning btn-xs']) ?>
                  <?= $this->Form->postLink('削除', ['action' => 'delete', $location->id], ['confirm' => __('Confirm to delete this entry?'), 'class'=>'btn btn-danger btn-xs']) ?>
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
