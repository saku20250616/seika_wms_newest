<?php
/** @var array $products */
?>
<?php
$this->extend('../layout/Extend/master');
$this->assign('title', '商品マスタ');

echo $this->Html->css('masta.css');

?>
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        商品マスタ

        <span class="pull-right">
            <?= $this->Html->link(__('インポート'), ['action' => 'import'], ['class' => 'btn btn-info']) ?>
<?php /*
            <?= $this->Html->link(__('新規登録'), ['action' => 'add'], ['class' => 'btn btn-success']) ?>
*/ ?>
        </span>
    </h1>
</section>

<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-header">
                    <h3 class="box-title"><!--<?= __('List of') ?> -->商品一覧</h3>
                    <div class="box-tools">
                        <form action="<?php echo $this->Url->build(); ?>" method="GET">
                            <div class="input-group input-group-sm" style="width: 180px;">
                                <input type="text" name="search" class="form-control"
                                       placeholder="<?= __('検索条件を入力してください') ?>">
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
                            <th><?= $this->Paginator->sort('id', ['label' => 'ID']) ?></th>
                            <th><?= $this->Paginator->sort('cd', ['label' => '商品コード']) ?></th>
                            <th><?= $this->Paginator->sort('name', ['label' => '商品名']) ?></th>
                            <th><?= $this->Paginator->sort('kana', ['label' => '商品名(カナ)']) ?></th>
                            <th> </th>
                        </tr>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?= $this->Number->format($product->id) ?></td>
                                <td><?= h($product->cd) ?></td>
                                <td><?= h($product->name) ?></td>
                                <td><?= h($product->kana) ?></td>
                                <td class="actions text-right" style="white-space:nowrap">
                                    <?php /* $this->Html->link(__('View'), ['action' => 'view', $product->id], ['class'=>'btn btn-info btn-xs']) */ ?>
<?php /*
                                    <?= $this->Html->link(__('編集'), ['action' => 'edit', $product->id], ['class' => 'btn btn-warning']) ?>
                                    <?= $this->Form->postLink(__('削除'), ['action' => 'delete', $product->id], ['confirm' => __('削除しますか?'), 'class' => 'btn btn-danger']) ?>
*/ ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <!-- /.box-body -->
                <div class="box-footer clearfix">
                    <ul class="pagination pagination-sm no-margin pull-right">
                        <?php echo $this->Paginator->prev('<'); ?>
                        <?php echo $this->Paginator->numbers(); ?>
                        <?php echo $this->Paginator->next('>'); ?>
                    </ul>
                </div>
            </div>
            <!-- /.box -->
        </div>
    </div>
</section>
<!-- /.content -->

<v-dialog></v-dialog>
