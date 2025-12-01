<?php
$this->extend('../Layout/Extend/public');

$title = '納品書伝票入力';
$this->assign('title', $title);
$id_group = array();
?>

    <section class="content-header content-header-fixed">
        <h1><?= $title ?></h1>

        <div class="my-box" style="margin-top:10px">

            <form action="<?= $this->Url->build('/denpyo-input/') ?>" method="POST">
                <div class="form-inline" style="margin-bottom:0.7em">
                    <div class="form-group">
                        <select class="form-control" name="center_id">
	                        <option value="">エリア選択</option>
				            <?php
					            foreach ($centers as $center):
					            	if(!empty($center_id) && $center['id'] == $center_id) $selected = 'selected';
					            	else $selected = '';
	                            	echo '<option value="'.h($center['id']).'" '.$selected.'>'.h($center['name']).'</option>';
	                            endforeach;
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <div class="input-group" style="white-space:nowrap;">
                            <input type="date" class="form-control" name="min_date" value="<?= h($min_date) ?>" placeholder="入荷日">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span><span style="display:table-cell;vertical-align: middle;">～</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-group" style="white-space:nowrap;">
                            <input type="date" class="form-control" name="max_date" value="<?= h($max_date) ?>" placeholder="入荷日">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="label-control"></label>
                        <select class="form-control" name="vendor_cd">
	                        <option value="">ベンダー選択</option>
				            <?php
					            foreach ($vendors as $vendor):
					            	if(!empty($vendor_cd) && h($vendor['cd']) == $vendor_cd) $selected = 'selected';
					            	else $selected = '';
	                            	echo '<option value="'.h($vendor['cd']).'" '.$selected.'>'.h($vendor['name']).'</option>';
	                            endforeach;
                            ?>
                        </select>
                    </div>
                    <button class="btn btn-default" @click="setFilter">絞込</button>
                </div>
                
            </form>

            <table class="table table-bordered table-condensed" style="table-layout:fixed;margin:0;min-width:1220px">
                <colgroup>
                    <col style="width:auto">
                    <col style="width:110px">
                    <col style="width:55px">
                    <col style="width:55px">
                    <col style="width:110px">
                    <col style="width:auto">
                    <col style="width:110px">
                </colgroup>
                <thead>
                <tr class="info">
                    <th style="white-space:nowrap;">商品名</th>
                    <th style="white-space:nowrap;">産地</th>
                    <th style="white-space:nowrap;">入数</th>
                    <th style="white-space:nowrap;">入荷数</th>
                    <th style="white-space:nowrap;">単価</th>
                    <th style="white-space:nowrap;">備考</th>
                    <th style="white-space:nowrap;">発注書No.</th>
                </tr>
                </thead>
            </table>
        </div>
    </section>

    <div class="content body">

        <div class="my-box">
            <form id="myForm" action="<?= $this->Url->build('/denpyo-input/save') ?>" method="POST">
                <table class="table table-bordered table-condensed" style="table-layout:fixed;min-width:1220px">
                    <colgroup>
                        <col style="width:auto">
                        <col style="width:110px">
                        <col style="width:55px">
                        <col style="width:55px">
                        <col style="width:110px">
                        <col style="width:auto">
                        <col style="width:110px">
                    </colgroup>
                    <tbody>
			            <?php 
			            if(!empty($nouhinDenpyoRows)){
				            	foreach ($nouhinDenpyoRows as $ndr_data): ?>
					              <tr>
					                <td><?= h($ndr_data->c['name']) ?></td>
					                <td><?= h($ndr_data->origin_name) ?></td>
					                <td><?= h($ndr_data->irisuu) ?></td>
					                <td><input type="text" name="quantity<?= h($ndr_data->id) ?>" style="width: 100%;" value="<?= h($ndr_data->quantity) ?>" /></td>
			                        <td><input type="text" name="piece_cost<?= h($ndr_data->id) ?>" style="width: 100%;" value="<?= h($ndr_data->piece_cost) ?>" /></td>
			                        <td><input type="text" name="note<?= h($ndr_data->id) ?>" style="width: 100%;" value="<?= h($ndr_data->note) ?>" /></td>
					                <td><?= h($ndr_data->seq_no) ?></td>
					              </tr>
				            <?php 
				            	if(!empty($ndr_data->id)){
					            	array_push($id_group,$ndr_data->id);
					            }
				            endforeach; 
			            }
			            ?>
                    </tbody>
                </table>
                <div class="text-center" style="margin-bottom:300px">
			        <input type="hidden" name="id_group" style="width: 100%;" value="<?= h(implode(",", $id_group)) ?>" />
                    <button class="btn btn-primary" @click="save">更　新</button>
                </div>
            </form>

        </div>
    </div>

<?php
$this->end();
?>

<?php
$script=<<<END_OF_SCRIPT
    \$(function() {
        var \$fixed = \$(".content-header-fixed");
        \$(window).resize(function() {
            \$("div.content.body").css('margin-top', \$fixed.height() + 'px');
        }).trigger('resize');
    });
END_OF_SCRIPT;

$this->Html->scriptBlock($script, ['block' => 'scriptBottom']);