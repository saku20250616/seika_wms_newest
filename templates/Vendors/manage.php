<?php
$this->extend('../layout/Extend/public');

$this->assign('title', 'ベンダー市場経由フラグ設定');

echo $this->Html->css('masta.css');

$this->Html->script(
    [
//      'vendor.bundle',
//      'Vendors/manage.bundle.js?date=' . date("YmdHis"),
        '/dist/static/js/chunk-vendors.js',
        '/dist/static/js/chunk-common.js',
        '/dist/static/js/vendors.js',
    ],
    ['block' => 'script']
);
?>
    <!-- Content Header (Page header) -->
    <section class="content-header content-header-fixed">
        <h1>
            ベンダー市場経由フラグ設定
        </h1>

        <div class="my-box" style="margin-top:10px">
            <table class="table table-hover" style="margin:0">
                <colgroup>
                    <col style="width:100px">
                    <col style="width:auto">
                    <col style="width:120px">
                    <col style="width:180px">
                    <col style="width:180px">
                    <col style="width:100px">
                    <col style="width:100px">
                    <col style="width:180px">
                </colgroup>
                <thead>
                <tr>
                    <th class="text-center">コード</th>
                    <th>ベンダー名</th>
                    <th>略称</th>
                    <th>FAX</th>
                    <th>支払先コード</th>
                    <th class="text-center">持上</th>
                    <th class="text-center">市場経由</th>
                    <th class="text-right">
                        <button class="btn btn-info" @click="createNew">新規作成</button>
                    </th>
                </tr>
                </thead>
            </table>
        </div>

    </section>

    <div class="content body">

        <div class="my-box">

            <form id="myForm" @submit.prevent>
                <table class="table table-hover">
                    <colgroup>
                        <col style="width:100px">
                        <col style="width:auto">
                        <col style="width:120px">
                        <col style="width:180px">
                        <col style="width:180px">
                        <col style="width:100px">
                        <col style="width:100px">
                        <col style="width:180px">
                    </colgroup>
                    <tbody>
                    <tr v-for="vendor in vendors" class="my-row"
                        :class="{ info: vendor.general_flg1, active: isEdit(vendor) }">
                        <template v-if="isEdit(vendor)">
                            <td class="text-center">
                                <div class="form-group" :class="{'has-error':errors.has('vendor_cd')}">
                                    <input ref="vendor_cd" name="vendor_cd"
                                           v-validate="'required'" type="text"
                                           class="form-control border text-center"
                                           v-model="vendor.cd">
                                </div>
                            </td>
                            <td>
                                <div class="form-group" :class="{'has-error': errors.has('name')}">
                                    <input type="text" name="name"
                                           class="form-control border"
                                           v-model="vendor.name"
                                           v-validate="'required'">
                                </div>
                            </td>
                            <td>
                                <input type="text" class="form-control border" v-model="vendor.short_name">
                            </td>
                            <td>
                                <input type="text" class="form-control border" v-model="vendor.fax">
                            </td>
                            <td>
                                <input type="text" class="form-control border" v-model="vendor.shiharaisaki_cd"
                                       maxlength="6">
                            </td>
                            <td class="text-center">
                                <div class="form-group">
                                    <input type="checkbox" class="large" v-model="vendor.general_flg2">
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="form-group">
                                    <input type="checkbox" class="large" v-model="vendor.general_flg1">
                                </div>
                            </td>
                            <td>
                                <a href='javascript:void(0)' class="btn btn-default" @click.prevent="cancel(vendor)">キャンセル</a>
                                <a href='javascript:void(0)' class="btn btn-danger" @click.prevent="ok(vendor)">保 存</a>
                            </td>
                        </template>
                        <template v-else>
                            <td class="text-center" v-text="vendor.cd"></td>
                            <td v-text="vendor.name"></td>
                            <td v-text="vendor.short_name"></td>
                            <td v-text="vendor.fax"></td>
                            <td v-text="vendor.shiharaisaki_cd"></td>
                            <td class="text-center">
                                <input type="checkbox" class="large" v-model="vendor.general_flg2"
                                       @change="checked(vendor)">
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="large" v-model="vendor.general_flg1"
                                       @change="checked(vendor)">
                            </td>
                            <td class="text-right">
                                <button class="btn btn-success" @click="edit(vendor)"><i class="fa fa-edit"></i> 編集
                                </button>
                                <button class="btn btn-danger" @click="deleteRow(vendor)"><i class="fa fa-trash"></i>
                                    削除</i></button>
                            </td>
                        </template>
                    </tr>
                    </tbody>
                </table>
            </form>

        </div>

    </div>

    <v-dialog></v-dialog>

<?php
//$this->start('append-bottom');
//echo $this->element('ajax-loading');
//$this->end();
?>

<?php
$script = <<<END_OF_SCRIPT
    \$(function() {
        var \$fixed = \$(".content-header-fixed");
        \$(window).resize(function() {
            \$("div.content.body").css('margin-top', \$fixed.height() + 'px');
        }).trigger('resize');
    });
END_OF_SCRIPT;

$this->Html->scriptBlock($script, ['block' => 'scriptBottom']);
