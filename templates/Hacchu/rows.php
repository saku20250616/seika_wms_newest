<?php
$this->extend('../Layout/Extend/public');

$this->assign('title', '発注明細一覧');
?>
<section class="content-header">
    <h1>発注明細一覧</h1>
</section>

<div class="content body" id="HacchuForm">
    <?= $this->Form->create(null, ['v-on:submit.prevent' => 'onSubmit', 'class' => 'form well well-sm']); ?>

        <div class="row">
            <div class="col-md-2">
                <div class="form-group">
                    <select class="form-control input-sm">
                        <option>センター選択</option>
                    </select>
                </div>
            </div>

            <div class="col-md-4">
                <table>
                    <tr>
                        <td>
                            <div class="form-group">
                                <input type="text" class="form-control input-sm date">
                            </div>
                        </td>
                        <td nowrap><small>発注分</small></td>
                        <td>
                            <div class="form-group">
                                <input type="text" class="form-control input-sm date">
                            </div>
                        </td>
                        <td nowrap><small>入荷分</small></td>
                    </tr>
                    <tr>
                        <td>
                            <div class="form-group">
                                <input type="text" class="form-control input-sm date">
                            </div>
                        </td>
                        <td></td>
                        <td>
                            <div class="form-group">
                                <input type="text" class="form-control input-sm date">
                            </div>
                        </td>
                        <td></td>
                    </tr>
                </table>
<!--
                <div class="form-group form-inline">
                    <input type="text" class="form-control input-sm date" placeholder="入荷日～"><small>入荷</small>
                </div>
                <div class="form-group form-inline">
                    <input type="text" class="form-control input-sm date" placeholder="～入荷日">
                </div>
-->
            </div>
<!--
            <div class="col-md-2">
                <div class="form-group form-inline">
                    <input type="text" class="form-control input-sm date"><small>出荷</small>
                </div>
                <div class="form-group form-inline">
                    <input type="text" class="form-control input-sm date">
                </div>
            </div>
-->
            <div class="col-md-6">
                <div class="form-group form-inline">
                    <select class="form-control input-sm">
                        <option value="">ベンダー選択</option>
                    </select>
                </div>
                <div class="form-group form-inline">
                        <select class="form-control input-sm">
                            <option value="">商品区分</option>
                        </select>

                        <input id="product-cd" type="text" placeholder="商品コード" class="form-control input-sm">

                        <select class="form-control input-sm">
                            <option value="">商品グループ</option>
                        </select>

                        <input id="keyword" type="text" placeholder="文字列検索" class="form-control input-sm">
                </div>
                <div class="form-group">
                    <button class="btn btn-sm btn-primary"><i class="glyphicon glyphicon-search"> </i>検索</button>
                </div>
            </div>
        </div>
    <?= $this->Form->end() ?>

    <div class="box">
        <div class="box-body">
        <table class="table table-bordered">
            <thead>
                <tr class="info">
                    <th>ベンダー名</th>
                    <th style="width:80px">発注日</th>
                    <th style="width:105px">入荷予定日</th>
                    <th style="width:80px">商品コード</th>
                    <th>商品名</th>
                    <th style="width:60px">入数</th>
                    <th class="w100">産地</th>
                    <th style="width:60px">発注数</th>
                    <th>1便分</th>
                    <th style="width:145px">発注書コメント</th>
                    <th style="width:145px">出荷/集品指示コメント</th>
                    <th style="width:40px"></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>ベンダーA</td>
                    <td>2017/01/10</td>
                    <td><input type="text" value="2017/01/11" class="form-control input-sm"></td>
                    <td>212211</td>
                    <td>大根</td>
                    <td><input type="text" value="8" class="form-control input-sm input-num"></td>
                    <td><select class="form-control input-sm"><option>佐賀産</option></select></td>
                    <td><input type="text" value="40" class="form-control input-sm input-num"></td>
                    <td class="text-center"><input type="checkbox" value="1"></td>
                    <td><input type="text" value="" class="form-control input-sm"></td>
                    <td><input type="text" value="" class="form-control input-sm"></td>
                    <td><button class="btn btn-xs btn-danger">削　除</button></td>
                </tr>
                <tr>
                    <td></td>
                    <td>2017/01/10</td>
                    <td><input type="text" value="2017/01/11" class="form-control input-sm"></td>
                    <td>216761</td>
                    <td>小松菜</td>
                    <td><input type="text" value="2" class="form-control input-sm input-num"></td>
                    <td><select class="form-control input-sm"><option>佐賀産</option></select></td>
                    <td><input type="text" value="40" class="form-control input-sm input-num"></td>
                    <td class="text-center"><input type="checkbox" value="1"></td>
                    <td><input type="text" value="" class="form-control input-sm"></td>
                    <td><input type="text" value="" class="form-control input-sm"></td>
                    <td><button class="btn btn-xs btn-danger">削　除</button></td>
                </tr>
                <tr>
                    <td></td>
                    <td>2017/01/10</td>
                    <td><input type="text" value="2017/01/11" class="form-control input-sm"></td>
                    <td>215465</td>
                    <td>レモン</td>
                    <td><input type="text" value="4" class="form-control input-sm input-num"></td>
                    <td><select class="form-control input-sm"><option>佐賀産</option></select></td>
                    <td><input type="text" value="40" class="form-control input-sm input-num"></td>
                    <td class="text-center"><input type="checkbox" value="1"></td>
                    <td><input type="text" value="" class="form-control input-sm"></td>
                    <td><input type="text" value="" class="form-control input-sm"></td>
                    <td><button class="btn btn-xs btn-default">行追加</button></td>
                </tr>
            </tbody>
        </table>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 col-md-offset-4 text-center">
            <button class="btn btn-default" style="width:100px;margin-right:0.5em">戻 る</button>
            <button class="btn btn-primary" style="width:100px;margin-left:0.5em">更 新</button>
        </div>
        <div class="col-md-4 text-right">
            <button class="btn btn-info">発注書発行</button>
            <button class="btn btn-info">入荷予定表印刷</button>
        </div>

    </div>
</div>
<style>
    .form-group { margin-bottom: 5px; }

    table th {
        font-size: small;
    }
    .table tbody tr td,.table thead tr th {
        border-color: #bbbbbb;
    }
    .table tbody tr td {
        vertical-align:middle;
    }

    @media (min-width: 768px) {
/*
        input.form-control.date {
            max-width:105px;
        }
*/
        #product-cd, #keyword {
            width: 110px;
        }
    }
</style>