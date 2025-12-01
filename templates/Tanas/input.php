<?php
/** @var array $centers */
/** @var array $vendors */
/** @var array $locations */
/** @var array $origins */
/** @var array $staffs */
/** @var array $loginUser */

$this->extend('../layout/Extend/public');
$title = '棚卸入力';

$this->assign('title', $title);

$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
//	'common',
//	'vendor.bundle',
//	'Tanas/input.bundle.js?date=' . date("YmdHis"),
    '/dist/static/js/chunk-vendors',
    '/dist/static/js/chunk-common',
//    '/dist/static/js/tana-jisseki-nyuryoku',
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    '/dist/static/css/chunk-common',
    '/dist/static/css/tana-jisseki-nyuryoku',
], ['block' => 'css'])
?>
    <input id="tanaID" type="hidden"
           value="<?= isset($this->request->params['pass'][0]) ? $this->request->params['pass'][0] : '' ?>">

    <section class="content-header content-header-fixed">
        <h1><?= $title ?></h1>

        <div class="my-box" style="margin-top:10px">

            <form @submit.prevent class="form-inline">
                <div class="row">
                    <div class="col-xs-12 col-sm-6">
                        <div class="form-inline" style="margin-bottom:0.7em">
                            <div class="form-group date" style="margin-right:1em">
                                <!-- 棚卸日 -->
                                <input-date v-model="date" :icon="true" :allow-empty="false"></input-date>
                            </div>
                            <div class="form-group">
                                <!-- センター -->
                                <select v-model="center_id" class="form-control">
                                    <option v-for="center in centers" :value="center.id" v-text="center.name"></option>
                                </select>
                            </div>
                            <div class="form-group">
                                <select v-model="location_cd" class="form-control">
                                    <option v-for="location in filteredLocations" :value="location.cd"
                                            v-text="location.name"></option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-6 text-right">
                        <div class="form-group">
                            <a class="btn btn-default" @click="download"><i class="fa fa-download"></i>ダウンロード</a>
                            <a class="btn btn-default" data-toggle="collapse" href="#importForm" role="button"
                               aria-expanded="false" aria-controls="importForm"><i class="glyphicon glyphicon-plus"></i>インポート</a>
                            <a v-if="isLocationIchiba" class="btn btn-default" data-toggle="collapse"
                               href="#importIchibaForm" role="button" area-expanded="false"
                               ariea-controls="importIchibaForm"><i class="glyphicon glyphicon-plus">市場インポート</i></a>
                            <input placeholder="バーコード読み取り" type="text" class="form-control" v-model="barcode"
                                   @keydown.enter.prevent="scanBarcode" ref="barcode" style="width:180px">
                        </div>
                    </div>
                </div>
                <div id="importForm" class="form well well-sm collapse">
                    <label class="label-control">インポートファイル</label>
                    <div class="form-group">
                        <input v-if="view" type="file" @change="fileSelected">
                    </div>
                    <div class="form-group">
                        <input type="button" class="btn btn-primary" value="インポート実行" @click="importData">
                    </div>
                </div>
                <div v-if="isLocationIchiba" id="importIchibaForm" class="form well well-sm collapse">
                    <label class="label-control">市場インポートファイル</label>
                    <div class="form-group">
                        <input v-if="view" type="file" @change="selectedIchibaFile=event.target.files[0]">
                    </div>
                    <div class="form-group">
                        <input type="button" class="btn btn-primary" value="インポート実行" @click="importIchibaData">
                    </div>
                </div>
            </form>

            <table class="table table-bordered table-condensed" style="table-layout:fixed;margin:0;min-width:1160px">
                <thead>
                <tr class="info">
                    <th class="text-center">商品名</th>
                    <th class="text-center" style="width:110px">産地</th>
                    <th class="text-center" style="width:55px">入数</th>
                    <th class="text-center" style="width:90px">入荷日</th>
                    <th class="text-center" style="width:150px">ベンダー名</th>
                    <th class="text-center" style="width:90px">在庫数</th>
                    <th class="text-center" style="width:90px">棚卸数</th>
                    <th class="text-center" style="width:90px">差異数</th>
                    <th class="text-center" style="width:100px">備考</th>
                    <th class="text-center" style="width:46px">追加</th>
                    <th class="text-center" style="width:46px">削除</th>
                    <th class="text-center" style="width:60px">印刷</th>
                </tr>
                </thead>
            </table>
        </div>
    </section>

    <div class="content body">

        <div class="my-box">
            <form id="myForm" @submit.prevent>

                <table class="table table-bordered table-condensed"
                       style="table-layout:fixed;min-width:1160px;margin-bottom:0">
                    <colgroup>
                        <col style="width:auto">
                        <col style="width:110px">
                        <col style="width:55px">
                        <col style="width:90px">
                        <col style="width:150px">
                        <col style="width:90px">
                        <col style="width:90px">
                        <col style="width:90px">
                        <col style="width:100px">
                        <col style="width:46px">
                        <col style="width:46px">
                        <col style="width:60px">
                    </colgroup>
                    <tbody>
                    <tr is="table-row" v-for="(row, index) in rows" :row="row" ref="tableRow" :key="row.key"
                        :no="index+1"
                        :is-new="rows.length == index+1"
                        :vendors="vendors"
                        :origins="origins"
                        :center_id="center_id"
                        :location_cd="location_cd"
                        :date="date"
                        @add-row="addRow"
                        @remove-row="removeRow"
                        @focus-next="focusNext($event)"
                        @print="print($event)"
                        @set-stock="setStock($event)">
                    </tr>
                    </tbody>
                </table>
            </form>
        </div>

        <div class="text-center" style="margin-top:15px">
            <a class="btn btn-lg btn-primary" @click="save" style="width:180px"><i class="fa fa-floppy-o"></i> 保　存</a>
        </div>
    </div>

    <div ref="data"
         data-centers='<?= json_encode($centers, JSON_HEX_APOS) ?>'
         data-locations='<?= json_encode($locations, JSON_HEX_APOS) ?>'
         data-origins='<?= json_encode($origins, JSON_HEX_APOS) ?>'
         data-vendors='<?= json_encode($vendors, JSON_HEX_APOS) ?>'
         data-center-id="<?= $loginUser['profile']['center_id'] ?>"
         data-location-cd="<?= $loginUser['profile']['location_cd'] ?>"></div>

<?php
$this->start('append-bottom');
//echo $this->element('modal');
echo '<v-dialog :click-to-close="false"></v-dialog>';
//echo $this->element('ajax-loading');
$this->end();
?>

<?php
$script = <<<END_OF_SCRIPT
    \$(function() {
        var \$fixed = \$(".content-header-fixed");
        \$(window).resize(function() {
            \$("div.content.body").css('margin-top', \$fixed.height()  + 'px');
        }).trigger('resize');
    });
END_OF_SCRIPT;

$this->Html->scriptBlock($script, ['block' => 'scriptBottom']);
