<?php
$this->extend('../Layout/Extend/public');
$title = '納品書（支払伝票）入力';

$this->assign('title', $title);


$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    'vendor.bundle',
    'Nouhin/app.bundle.js?date=' . date("YmdHis"),
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone'
], ['block' => 'css']);
?>
<?php /*
    <section class="content-header content-header-fixed">
        <h1><?= $title ?></h1>

        <div class="my-box" style="margin-top:10px">

            <form class="form-inline" style="margin-bottom:5px" @submit.prevent>
                <div class="form-group">
                    <select v-model="center_id" class="form-control">
                        <option v-for="center in centers" :value="center.id" v-text="center.name"></option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="label-control">入荷日:</label>
                    <input-date v-model="date_from" :icon="true" :allow-empty="false"
                                my-style="width:165px"></input-date>
                    <span>～</span>
                    <input-date v-model="date_to" :icon="true" :allow-empty="false"
                                my-style="width:165px"></input-date>
                </div>

                <div class="form-group">
                    <select v-model="vendor_cd" class="form-control">
                        <option v-for="vendor in vendors" :value="vendor.cd" v-text="vendor.name"></option>
                    </select>
                </div>

                <button class="btn btn-default" @click="load">検索</button>
            </form>

            <div class="form-inline text-right" style="margin-bottom:15px">
                <span>単価で絞込み</span>
                <select class="form-control" v-model="filterType">
                    <option value="all">全て</option>
                    <option value="none">未入力</option>
                    <option value="inputed">入力済</option>
                </select>
            </div>

            <table class="table table-bordered" style="table-layout:fixed;margin-bottom:0;width:auto">
                <thead>
                <tr class="info">
                    <th class="text-center" style="width:110px">入荷予定日</th>
                    <th class="text-center" style="width:300px">商品名</th>
                    <th class="text-center" style="width:100px">産地</th>
                    <th class="text-center" style="width:60px">入数</th>
                    <th class="text-center" style="width:70px">入荷数</th>
                    <th class="text-center" style="width:90px">単価</th>
                    <th class="text-center" style="width:200px">備考コメント</th>
                    <th class="text-center" style="width:140px">発注書NO.</th>
                    <th class="text-center" style="width:60px"></th>
                </tr>
                </thead>
            </table>
        </div>
    </section>

    <div class="content body">
        <form id="myForm" @submit.prevent>
        <div class="my-box">
            <table class="table table-bordered" style="table-layout:fixed;width:auto">
                <colgroup>
                    <col style="width:110px">
                    <col style="width:300px">
                    <col style="width:100px">
                    <col style="width:60px">
                    <col style="width:70px">
                    <col style="width:90px">
                    <col style="width:200px">
                    <col style="width:140px">
                    <col style="width:60px">
                </colgroup>
                <tbody>
                <tr class="my-row" v-for="(row, index) in filteredRows">
<!--                    <td class="text-center" :class="{ inputable: !isKenpinRow(row) }">-->
                    <td class="text-center">
                        <span v-if="isKenpinRow(row)" v-text="row.nyuka_yotei_date"></span>
                        <div v-else class="form-group">
                            <input-date v-model="row.nyuka_yotei_date" my-class="text-center" :tabindex="tabIndex(index, 1)" @keydown.prevent="focusNext($event)"></input-date>
                        </div>
                    </td>
<!--                    <td :class="{ inputable: !isKenpinRow(row) }">-->
                    <td>
                        <span v-if="isKenpinRow(row)" v-text="row.product.name"></span>
                        <div v-else class="form-group">
                            <input-list v-model="row.product.name" @select="setProduct($event, row)" :callback="getSuggestsByName" :tabindex="tabIndex(index, 2)" @keydown.prevent="focusNext($event)"></input-list>
                        </div>
                    </td>
<!--                    <td :class="{ inputable: !isKenpinRow(row) }">-->
                    <td>
                        <span v-if="isKenpinRow(row)" v-text="row.origin ? row.origin.name : ''"></span>
                        <div v-else class="form-group">
                            <input-origin v-model="row.origin_id" :origin-areas="origins" :tabindex="tabIndex(index, 3)" @keydown.enter.prevent="focusNext($event)"></input-origin>
                        </div>
                    </td>
<!--                    <td class="text-center" :class="{ inputable: !isKenpinRow(row) }">-->
                    <td class="text-center">
                        <span v-if="isKenpinRow(row)" v-text="row.irisuu"></span>
                        <div v-else class="form-group">
                            <input type="number" v-model="row.irisuu" class="form-control text-center" :tabindex="tabIndex(index, 4)" @keydown.enter.prevent="focusNext($event)">
                        </div>
                    </td>
<!--                    <td class="text-center" :class="{ inputable: !isKenpinRow(row) }">-->
                    <td class="text-center">
                        <span v-if="isKenpinRow(row)" v-text="row.quantity" class="form-control"></span>
                        <div v-else class="form-group">
                            <input type="number" v-model="row.quantity" class="form-control text-center" :tabindex="tabIndex(index, 5)" @keydown.enter.prevent="focusNext($event)">
                        </div>
                    </td>
                    <td>
                        <div class="form-group">
                            <input type="number" step="0.01" class="text-center form-control" v-model="row.unit_cost" @keydown.enter.prevent="focusNext($event)" :tabindex="tabIndex(index, 6)">
                        </div>
                    </td>
                    <td>
                        <div class="form-group"><input type="text" class="form-control" v-model="row.note" @keydown.enter.prevent="focusNext($event)" :tabindex="tabIndex(index, 7)"></div>
                    </td>
                    <td class="text-center" v-text="hacchu_no(row)"></td>
                    <td class="text-center"><button @click.prevent="addNewRow(row, index)"><i class="fa fa-plus"></i></button></td>
                </tr>
                </tbody>
            </table>
        </div>
<!--
        <div class="bottom-buttons">
            <a class="btn btn-lg btn-primary" @click="save" style="width:180px"><i class="fa fa-floppy-o"></i> 保　存</a>
        </div>
        -->
    </div>

    <v-dialog></v-dialog>
*/ ?>
<nouhin-form></nouhin-form>
<?php
$this->start('append-bottom');
//echo $this->element('modal');
//echo $this->element('ajax-loading');
echo $this->element('jump-button');
$this->end();
?>

<?php
//$script = <<<END_OF_SCRIPT
//    \$(function() {
//        var \$fixed = \$(".content-header-fixed");
//        \$(window).resize(function() {
//            \$("div.content.body").css('margin-top', \$fixed.height() + 'px');
//        }).trigger('resize');
//    });
//END_OF_SCRIPT;
//
//$this->Html->scriptBlock($script, ['block' => 'scriptBottom']);