<?php
//$this->Html->script([
//    'vendor.bundle',
//    'Menu/menu.bundle',
//], ['block' => 'script']);
/** @var array $staffs */
/** @var array $centers */
?>
<?php
$this->extend('../layout/Extend/master');
$this->assign('title', '担当者マスタ');
echo $this->Html->css('masta.css');
?>
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            担当者マスタ
            <span class="pull-right"><?= $this->Html->link(__('新規登録'), ['action' => 'add', '?' => ['center_id' => $this->request->getQuery('center_id')]], ['class' => 'btn btn-info btn-sm']) ?></span>
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title">担当者一覧</h3>
                        <div class="box-tools">
                            <?php
                            echo $this->Form->create($staffs, [
                                'type' => 'get',
                                'class' => 'form-inline',
                                'id' => 'form1'
                            ]);
                            echo $this->Form->input('center_id', [
                                'label' => 'センター',
                                'options' => $centers,
                                'empty' => '全センター',
                                'id' => 'SelectCenterId',
                                'default' => $this->request->getQuery('center_id')
                            ]);
                            echo $this->Form->end();
                            ?>
                        </div>

                    </div>
                    <!-- /.box-header -->
                    <div class="box-body table-responsive no-padding">
                        <table class="table table-hover">
                            <tr>
                                <th><?= $this->Paginator->sort('id', ['label' => 'ID']) ?></th>
                                <th><?= $this->Paginator->sort('name', ['label' => 'スタッフ名']) ?></th>
                                <th><?= $this->Paginator->sort('username', ['label' => 'ログインID']) ?></th>
                                <th>センター</th>
                                <th style="width:120px"></th>
                            </tr>
                            <?php /** @var array $staffs */
                            foreach ($staffs as $staff): ?>
                                <tr>
                                    <td><?= $this->Number->format($staff->id) ?></td>
                                    <td><?= h($staff->name) ?></td>
                                    <td><?= h($staff->username) ?></td>
                                    <td><?php echo h($staff->profile->center->name); ?></td>
                                    <td class="actions" style="white-space:nowrap;width:120px">
                                        <?php /* $this->Html->link(__('View'), ['action' => 'view', $staff->id], ['class'=>'btn btn-info btn-xs']) */ ?>
                                        <?= $this->Html->link(__('編集'), ['action' => 'edit', $staff->id], ['class' => 'btn btn-success btn-sm']) ?>
                                        <?= $this->Form->postLink(__('削除'), ['action' => 'delete', $staff->id], ['confirm' => __('削除してよろしいですか?'), 'class' => 'btn btn-danger btn-sm']) ?>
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

    <v-dialog></v-dialog>

<?php
$script = <<< END_OF_SCRIPT
$(function () {
  $('#SelectCenterId').on('change', function () {
    $('#form1').submit();
  });
});
END_OF_SCRIPT;

$this->Html->scriptBlock($script, ['block' => 'scriptBottom']);
