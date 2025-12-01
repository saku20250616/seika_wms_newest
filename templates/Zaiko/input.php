<?php
$this->extend('../Layout/Extend/public');
$title = '在庫調整入力';

$this->assign('title', $title);
?>
<section class="content-header">
    <h1><?= $title ?></h1>
</section>

<div class="content body">
    <form class="well well-sm">
        <div class="form-group form-inline">
            <div class="form-group">
                <select class="form-control">
                    <option>広島センター</option>
                </select>
            </div>
            <div class="form-group">
                <select class="form-control">
                    <option>センター</option>
                </select>
            </div>
        </div>

        <div class="form-gorup form-inline">
            <div class="form-group">
                <label>入荷日</label>
                <div class="input-group">
                    <input type="text" class="form-control w100">
                    <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                </div>
                ～
                <div class="input-group">
                    <input type="text" class="form-control w100">
                    <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                </div>
            </div>
            <div class="form-group">
                <select class="form-control">
                    <option>商品区分</option>
                </select>
            </div>
            <div class="form-group">
                <select class="form-control">
                    <option>商品グループ</option>
                </select>
            </div>
            <div class="form-group">
                <select class="form-control">
                    <option>ベンダー</option>
                </select>
            </div>
            <div class="form-group">
                <input type="text" class="form-control" placeholder="文字列検索">
            </div>
            <div class="form-group">
                <button class="btn btn-primary">検索</button>
            </div>
        </div>
    </form>

    <div class="box">
        <div class="box-header"></div>
        <div class="box-body">
            <table class="table table-bordered dataTable" role="grid">
                <thead>
                <tr role="row" class="info">
                    <th>商品コード</th>
                    <th>商品名</th>
                    <th>商品区分</th>
                    <th>入数</th>
                    <th>産地</th>
                    <th class="w80">入荷日</th>
                    <th>ベンダー</th>
                    <th>在庫</th>
                    <th class="w80">増減数</th>
                    <th>訂正後</th>
                    <th style="width:140px">訂正理由</th>
                </tr>
                </thead>
                <tbody>
                <tr role="row">
                    <td>21211</td>
                    <td>大根</td>
                    <td>加工</td>
                    <td class="text-center">8</td>
                    <td>熊本産</td>
                    <td>2017/02/01</td>
                    <td>ベンダーB</td>
                    <td class="text-center">50</td>
                    <td><input type="text" class="form-control input-num" value="-5"></td>
                    <td class="text-center">45</td>
                    <td>
                        <select class="form-control">
                            <option value="1">棚卸差異</option>
                            <option value="2">不良品処分</option>
                            <option value="3">返品</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td></td>
                    <td></td>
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
        </div>
        <div class="box-footer"></div>
    </div>

    <div class="text-center">
        <button class="btn btn-default">戻　る</button>
        <button class="btn btn-primary">更　新</button>
    </div>
</div>
