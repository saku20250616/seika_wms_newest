<?php
/** @var array $locations */
/** @var array $staffKbns */
/** @var array $vendors */
/** @var array $centers */
/** @var $staff */

$this->Html->script([
//    'vendor.bundle',
//    'Menu/menu.bundle',
    'Staffs/form'
], ['block' => 'script']);
?>
<?php $this->extend('../layout/Extend/master') ?>
<section class="content-header">
    <h1>
        担当者マスタ
        <small><?= __('新規登録') ?></small>
    </h1>
    <ol class="breadcrumb">
        <li>
            <?= $this->Html->link('<i class="fa fa-dashboard"></i> ' . __('一覧に戻る'), ['action' => 'index'], ['escape' => false]) ?>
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
                <?= $this->Form->create($staff, array('role' => 'form', 'novalidate' => true)) ?>
                <div class="box-body">
                    <?php
                    echo $this->Form->input('name', ['label' => '担当者名']);
                    echo $this->Form->input('profile.center_id', [
                        'label' => 'センター',
                        'default' => $this->request->getQuery('center_id'),
                        'options' => $centers
                    ]);
                    echo $this->Form->input('profile.location_cd', [
                        'type' => 'select',
                        'label' => '対象倉庫',
                        'options' => $locations,
                        'class' => 'form-control',
                        'empty' => true
                    ]);
                    echo $this->Form->input('staff_kbn', ['label' => '担当区分', 'options' => $staffKbns]);
                    echo $this->Form->input('profile.vendor_cd', ['type' => 'hidden', 'value' => '']);
                    echo '<div id="vendor-cd-div" class="form-group input select">';
                    echo '<label for="vendor-cd">ベンダー</label>';
                    echo $this->Form->control('profile.vendor_cd', ['type' => 'select', 'label' => 'ベンダー', 'options' => $vendors, 'class' => 'form-control']);
                    echo '</div>';

                    echo $this->Form->input('username', ['label' => 'ログインID']);
                    echo $this->Form->input('password', ['label' => 'パスワード']);
                    echo $this->Form->input('disable_flg', ['label' => '非表示']);
                    /*            echo $this->Form->input('deleted'); */
                    ?>
                </div>
                <input type="hidden" name="staff_class" value="123"/>
                <!-- /.box-body -->
                <div class="box-footer">
                    <?= $this->Form->button(__('新規登録')) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</section>


<v-dialog></v-dialog>
