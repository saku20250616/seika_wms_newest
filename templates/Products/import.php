<?php
//$this->Html->script([
//    'vendor.bundle',
//    'Menu/menu.bundle',
//], ['block' => 'script']);
?>
<?php $this->extend('../layout/Extend/master') ?>
<?= $this->Html->css('masta.css') ?>
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        商品マスタ

        <span class="pull-right">
            <?= $this->Html->link(__('一覧へ戻る'), ['action' => 'index'], ['class' => 'btn btn-default']) ?>
        </span>
    </h1>
</section>

<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-xs-12">
            <?= $this->Form->create(null, ['type' => 'file']) ?>
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">インポート</h3>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div class="form-horizontal">
                        <p>商品マスタのCSVを選択してください</p>
                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                CSVファイル：
                            </label>
                            <div class="col-sm-10">
                                <?php echo $this->Form->file('csvfile') ?>
                            </div>
                        </div>
                    </div>

                    <div class="loading-message text-center" style="display:none">
                        <p class="text-red">商品マスタをインポート中です。そのままお待ちください。<i class="fa fa-spinner fa-spin fa-2x fa-fw"></i></p>
                    </div>
                </div>
                <div class="box-footer">
                    <div class="text-right">
                        <?= $this->Form->submit('アップロード') ?>
                    </div>
                </div>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</section>

<v-dialog></v-dialog>

<?php $this->Html->scriptStart(['block' => true]) ?>
    $(function() {
        $('form').submit(function() {
            if (confirm('インポートの際、現在の商品データは一旦削除されます。本当によろしいですか？')) {
                $('.loading-message').show();
                return true;
            }
            return false;
        })
    });
<?php $this->Html->scriptEnd() ?>