<?php
$this->extend('../Layout/Extend/public');

$title = '持帰指示入力';
$this->assign('title', $title);
?>

    <section class="content-header content-header-fixed">
        <h1><?= $title ?></h1>

        <div class="my-box" style="margin-top:10px">

            <form @submit.prevent>
                <div class="form-inline" style="margin-bottom:0.7em">
                    <div class="form-group">
                        <div class="input-group" style="white-space:nowrap;">
                            <input type="date" class="form-control" v-model="max_date" value="" placeholder="">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                        </div>
                    </div>
                    <div class="form-group">出荷分</div>
                    <button class="btn btn-default" @click="setFilter">絞込</button>
                </div>
                
            </form>

            <table class="table table-bordered table-condensed" style="table-layout:fixed;margin:0;min-width:1220px">
                <colgroup>
                    <col style="width:110px">
                    <col style="width:110px">
                    <col style="width:110px">
                    <col style="width:auto">
                    <col style="width:auto">
                    <col style="width:110px">
                    <col style="width:55px">
                    <col style="width:70px">
                    <col style="width:110px">
                </colgroup>
                <thead>
                <tr class="info">
                    <th style="white-space:nowrap;">出荷元</th>
                    <th style="white-space:nowrap;">発注書No.</th>
                    <th style="white-space:nowrap;">商品コード</th>
                    <th style="white-space:nowrap;">商品名</th>
                    <th style="white-space:nowrap;">ベンダー名</th>
                    <th style="white-space:nowrap;">産地</th>
                    <th style="white-space:nowrap;">入数</th>
                    <th style="white-space:nowrap;">持帰数</th>
                    <th style="white-space:nowrap;">在庫区分</th>
                </tr>
                </thead>
            </table>
        </div>
    </section>

    <div class="content body">

        <div class="my-box">
            <form id="myForm" @submit.prevent>
                <table class="table table-bordered table-condensed" style="table-layout:fixed;min-width:1220px">
                    <colgroup>
	                    <col style="width:110px">
	                    <col style="width:110px">
	                    <col style="width:110px">
	                    <col style="width:auto">
	                    <col style="width:auto">
	                    <col style="width:110px">
	                    <col style="width:55px">
	                    <col style="width:70px">
	                    <col style="width:110px">
                    </colgroup>
                    <tbody>
                    <tr>
                        <td><select><option>広島県 市場</option><option>産地直送分</option></select></td>
                        <td>1234</td>
                        <td>212211</td>
                        <td>大根</td>
                        <td>ベンダーA</td>
                        <td>熊本産</td>
                        <td>2</td>
                        <td><input type="text" style="width: 100%;" value="20" /></td>
                        <td><select><option>1便</option><option>原料</option></select></td>
                    </tr>
                    <tr>
                        <td><select><option>広島県 市場</option><option>産地直送分</option></select></td>
                        <td>1234</td>
                        <td>212211</td>
                        <td>大根</td>
                        <td>ベンダーA</td>
                        <td>熊本産</td>
                        <td>2</td>
                        <td><input type="text" style="width: 100%;" value="20" /></td>
                        <td><select><option>1便</option><option>原料</option></select></td>
                    </tr>
                    <tr>
                        <td>　</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    </tbody>
                </table>
                <!--
                            </div>
                        </div>
                -->
                <div class="text-center" style="margin-bottom:300px">
                    <!--
                                <button class="btn btn-default">キャンセル</button>
                    -->
                    <a class="btn btn-lg btn-primary" @click="save" style="width:180px"><i class="fa fa-floppy-o"></i> 更新処理</a>
                </div>
            </form>

        </div>
    </div>

<?php
$this->start('append-bottom');
echo $this->element('modal');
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