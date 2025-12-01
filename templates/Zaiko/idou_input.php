<?php
$this->extend('../Layout/Extend/public');
$title = 'センター間移動入力';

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
                    <option>倉庫選択</option>
                </select>
            </div>
            <div class="form-group">
                <label>入荷日</label>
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
                    <th>入数</th>
                    <th>産地</th>
                    <th class="w80">入荷日</th>
                    <th>ベンダー</th>
                    <th>在庫</th>
                    <th class="w80">移動数量</th>
                    <th>移動先</th>
                    <th>処理</th>
                    <th>状況</th>
                    <th class="w60">取消</th>
                </tr>
                </thead>
                <tbody>
                <tr role="row">
                    <td>21211</td>
                    <td>大根</td>
                    <td class="text-center">8</td>
                    <td>熊本産</td>
                    <td>2017/02/01</td>
                    <td>ベンダーB</td>
                    <td class="text-center">50</td>
                    <td><input type="text" class="form-control input-num" value="30"></td>
                    <td><select class="form-control"><option>福岡センター</option></select></td>
                    <td>移動処理中</td>
                    <td>広島C出荷指示中</td>
                    <td class="text-center"><input type="checkbox"></td>
                </tr>
                <tr role="row">
                    <td>216761</td>
                    <td>小松菜</td>
                    <td class="text-center">10</td>
                    <td>佐賀産</td>
                    <td>2017/02/01</td>
                    <td>ベンダー</td>
                    <td class="text-center">30</td>
                    <td><input type="text" class="form-control input-num" value="20"></td>
                    <td><select class="form-control"><option>福岡センター</option></select></td>
                    <td>取消処理中</td>
                    <td></td>
                    <td class="text-center"><input type="checkbox" checked></td>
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
                    <td></td>
                </tr>
                </tbody>
            </table>
        </div>
        <div class="box-footer"></div>
    </div>

    <div class="text-center">
        <button class="btn btn-primary">更　新</button>
    </div>
</div>
