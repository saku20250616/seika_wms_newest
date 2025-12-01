<?php
$this->extend('../Layout/Extend/public');
$title = '在庫調整照会';

$this->assign('title', $title);
?>
<section class="content-header">
    <h1><?= $title ?></h1>
</section>

<div class="content body">

    <form class="well well-sm">
        <div class="row">
            <div class="col-md-2">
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
            </div>
            <div class="col-md-4">
                <div class="form-group form-inline">
                    <label>入荷日</label>
                    <div class="input-group">
                        <input type="text" class="form-control w100">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                    </div>
                    <label>-</label>
                    <div class="input-group">
                        <input type="text" class="form-control w100">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                    </div>
                </div>
                <div class="form-group form-inline">
                    <label>出荷日</label>
                    <div class="input-group">
                        <input type="text" class="form-control w100">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                    </div>
                    <label>-</label>
                    <div class="input-group">
                        <input type="text" class="form-control w100">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-inline">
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
            </div>
        </div>
    </form>

    <div class="box">
        <div class="box-header"></div>
        <div class="box-body">
            <table class="table table-bordered dataTable" role="grid">
                <thead>
                <tr role="row" class="info">
                    <th>倉庫</th>
                    <th>日付</th>
                    <th>商品コード</th>
                    <th>商品名</th>
                    <th>入数</th>
                    <th>産地</th>
                    <th>入荷日</th>
                    <th>変更前</th>
                    <th>変更後</th>
                    <th>調整数</th>
                    <th style="width:140px">調整理由</th>
                </tr>
                </thead>
                <tbody>
                <tr role="row">
                    <td></td>
                    <td></td>
                    <td>21211</td>
                    <td>大根</td>
                    <td class="text-center">8</td>
                    <td>熊本産</td>
                    <td>2017/02/01</td>
                    <td class="text-center">50</td>
                    <td>-5</td>
                    <td class="text-center">45</td>
                    <td>棚卸差異</td>
                </tr>
                <tr role="row">
                    <td></td>
                    <td></td>
                    <td>21211</td>
                    <td>大根</td>
                    <td class="text-center">8</td>
                    <td>熊本産</td>
                    <td>2017/02/01</td>
                    <td class="text-center">50</td>
                    <td>-5</td>
                    <td class="text-center">45</td>
                    <td>棚卸差異</td>
                </tr>
                <tr role="row">
                    <td></td>
                    <td></td>
                    <td>21211</td>
                    <td>大根</td>
                    <td class="text-center">8</td>
                    <td>熊本産</td>
                    <td>2017/02/01</td>
                    <td class="text-center">50</td>
                    <td>-5</td>
                    <td class="text-center">45</td>
                    <td>棚卸差異</td>
                </tr>
                </tbody>
            </table>
        </div>
        <div class="box-footer"></div>
    </div>

</div>
