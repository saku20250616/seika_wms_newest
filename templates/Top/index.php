<?php
$this->extend('../Layout/Extend/public');

$this->assign('title', 'ポータル画面');

$this->Html->script([
	'bootstrap/datepicker/bootstrap-datepicker.min',
	'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
	'common',
], ['block' => 'script']);

$this->Html->css([
	'bootstrap/datepicker/bootstrap-datepicker3.standalone'
], ['block' => 'css'])
?>

<section class="content-header row">
    <div class="col col-sm-10">
        <h2 style="margin-top:0"><?= $this->Time->format($date, 'yyyy/MM/dd') ?> 出荷情報</h2>
    </div>
    <div class="col col-sm-2">
        <?= $this->Form->create(null, ['class' => 'form form-inline']) ?>
        <div class="form-group">
        <?= $this->Form->select('center_id', $centers, ['default' => $center->id, 'class' => 'form-control']) ?>
        </div>
        <?= $this->Form->end() ?>
    </div>
</section>
<section class="content body" style="padding-top:20px">
    <div class="row">
        <div class="col-sm-4">
            <div class="box box-success">
                <div class="box-header with-border text-center">
                    <h3 class="box-title text-bold" style="font-size:150%">市場持帰り</h3>
                </div>
                <div class="box-body">
                    <table class="table table-bordered" style="table-layout:fixed">
						<?php foreach ($ichibaResults as $data): ?>
                            <tr>
                                <th rowspan="2" class="text-center"
                                    style="vertical-align:middle"><?= $data['product_type'] ?></th>
                                <td class="text-center"><strong><?= $data['count'] ?></strong</td>
                                <td class="text-center" style="width:60px">件</td>
                            </tr>
                            <tr>
                                <td class="text-center"><strong><?= $data['total'] ?></strong</td>
                                <td class="text-center" style="width:60px">ｹｰｽ</td>
                            </tr>
						<?php endforeach ?>
                    </table>
                </div>
                <div class="box-footer"></div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="box box-info">
                <div class="box-header with-border text-center">
                    <h3 class="box-title text-bold" style="font-size:150%">産地直送</h3>
                </div>
                <div class="box-body">
                    <table class="table table-bordered" style="table-layout:fixed">
						<?php foreach ($santyokuResults as $data): ?>
                            <tr>
                                <th rowspan="2" class="text-center"
                                    style="vertical-align:middle"><?= $data['product_type'] ?></th>
                                <td class="text-center"><strong><?= $data['count'] ?></strong</td>
                                <td class="text-center" style="width:60px">件</td>
                            </tr>
                            <tr>
                                <td class="text-center"><strong><?= $data['total'] ?></strong</td>
                                <td class="text-center" style="width:60px">ｹｰｽ</td>
                            </tr>
						<?php endforeach ?>
                    </table>
                </div>
                <div class="box-footer"></div>
            </div>
        </div>

        <div class="col-sm-4">
            <div class="box box-danger">
                <div class="box-header with-border text-center">
                    <h3 class="box-title text-bold" style="font-size:150%">合　計</h3>
                </div>
                <div class="box-body">
                    <table class="table table-bordered" style="table-layout:fixed">
						<?php foreach ($productTypes as $i => $entity): ?>
                            <tr>
                                <th rowspan="2" class="text-center"
                                    style="vertical-align:middle"><?= $entity->name ?></th>
                                <td class="text-center"><strong><?= $ichibaResults[$i]['count'] + $santyokuResults[$i]['count'] ?></strong</td>
                                <td class="text-center" style="width:60px">件</td>
                            </tr>
                            <tr>
                                <td class="text-center"><strong><?= $ichibaResults[$i]['total'] + $santyokuResults[$i]['total'] ?></strong</td>
                                <td class="text-center" style="width:60px">ｹｰｽ</td>
                            </tr>
						<?php endforeach ?>
                    </table>
                </div>
                <div class="box-footer"></div>
            </div>

        </div>
    </div>
    <div class="row">
        <div class="col-sm-4">
            <div class="box">
                <div class="box-header with-border text-center">
                    <h3 class="box-title text-bold" style="font-size:150%">移　動</h3>
                </div>
                <div class="box-body">
                    <table class="table table-bordered" style="table-layout:fixed">
						<?php foreach ($productTypes as $entity): ?>
                            <tr>
                                <th rowspan="2" class="text-center"
                                    style="vertical-align:middle"><?= $entity->name ?></th>
                                <td class="text-center"><strong></strong</td>
                                <td class="text-center" style="width:60px">件</td>
                            </tr>
                            <tr>
                                <td class="text-center"><strong></strong</td>
                                <td class="text-center" style="width:60px">ｹｰｽ</td>
                            </tr>
						<?php endforeach ?>
                    </table>
                </div>
                <div class="box-footer"></div>
            </div>
        </div>
    </div>
</section>

<style>
    .table.table-spacing {
        border-collapse: separate;
        border-spacing: 5px
    }

    .table.table-spacing > tbody > tr > td,
    .table.table-spacing > tbody > tr > th {
        border: none;
        font-size: 120%;
    }

    .title {
        font-size: 200%;
        margin-bottom: 15px;
        border-bottom: 2px solid darkblue;
        padding-bottom: 8px;
    }

    .box-body .table {
        font-size: 170%;
    }
</style>
