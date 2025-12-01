<?php
$this->extend('../Layout/Extend/public');
$title = '未入荷一覧表出力';

$this->assign('title', $title);
?>
<section class="content-header">
    <h1><?= $title ?></h1>
</section>

<div class="content body">
    <?= $this->Form->create(null, ['v-on:submit.prevent' => 'onSubmit', 'class' => 'form-inline well well-sm']); ?>
    <div class="form-group">
        <label class="sr-only">センター</label>
        <select class="form-control">
            <option>広島センター</option>
        </select>
    </div>

    <div class="form-group">
        <label class="sr-only">市場</label>
        <select class="form-control">
            <option>市場</option>
        </select>
    </div>

    <div class="form-group">
        <label class="control-label">入荷区分</label>
        <select class="form-control">
            <option>入荷区分</option>
            <option value="0">全て</option>
            <option value="1">入荷検収済</option>
            <option value="2">未入荷</option>
        </select>
    </div>

    <div class="form-group">
        <label class="control-label">発注日</label>
        <div class="input-group">
            <input type="text" class="form-control w100">
            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
        </div> ～
        <div class="input-group">
            <input type="text" class="form-control w100">
            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label">入荷日</label>
        <div class="input-group">
            <input type="text" class="form-control w100">
            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
        </div>
    </div>

    <p>
    <div class="form-group">
        <label class="sr-only">商品区分</label>
        <select class="form-control">
            <option>商品区分</option>
        </select>
    </div>

    <div class="form-group">
        <label class="sr-only">商品グループ</label>
        <select class="form-control">
            <option>商品グループ</option>
        </select>
    </div>

    <div class="form-group">
        <label class="sr-only">ベンダー</label>
        <select class="form-control">
            <option>ベンダー</option>
        </select>
    </div>

    <div class="form-group">
        <label class="sr-only">キーワード</label>
        <input type="text" class="form-control" placeholder="文字列検索">
    </div>
    <button class="btn btn-primary">検索</button>
    </p>


    <?= $this->Form->end() ?>

    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">入荷日:2017/01/21 福岡センター 発注No: xxxxxxx ベンダーA</h3>
        </div>
        <div class="box-body">
            <table class="table table-bordered" style="table-layout:fixed">
                <thead>
                <tr class="info">
                    <th class="w100">商品コード</th>
                    <th>商品名</th>
                    <th class="w70">入数</th>
                    <th class="w120">産地</th>
                    <th class="w70">入荷数</th>
                    <th class="w60">1便分</th>
                    <th>備考</th>
                    <th class="w60"></th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td><input type="text" class="form-control" maxlength="6" value="212211"></td>
                    <td>大根</td>
                    <td><input type="text" class="form-control input-num" maxlength="4"></td>
                    <td><select class="form-control">
                            <option>熊本産</option>
                        </select></td>
                    <td><input type="text" class="form-control input-num" maxlength="4"></td>
                    <td class="text-center"><input type="checkbox"></td>
                    <td><input type="text" class="form-control"></td>
                    <td>
                        <button class="btn btn-sm btn-danger">削除</button>
                    </td>
                </tr>
                <tr>
                    <td><input type="text" class="form-control" maxlength="6"></td>
                    <td>大根</td>
                    <td><input type="text" class="form-control input-num" maxlength="4"></td>
                    <td><select class="form-control">
                            <option>熊本産</option>
                        </select></td>
                    <td><input type="text" class="form-control input-num" maxlength="4"></td>
                    <td class="text-center"><input type="checkbox"></td>
                    <td><input type="text" class="form-control"></td>
                    <td>
                        <button class="btn btn-sm btn-danger">削除</button>
                    </td>
                </tr>
                <tr>
                    <td><input type="text" class="form-control" maxlength="6"></td>
                    <td>大根</td>
                    <td><input type="text" class="form-control input-num" maxlength="4"></td>
                    <td><select class="form-control">
                            <option>熊本産</option>
                        </select></td>
                    <td><input type="text" class="form-control input-num" maxlength="4"></td>
                    <td class="text-center"><input type="checkbox"></td>
                    <td><input type="text" class="form-control"></td>
                    <td>
                        <button class="btn btn-sm btn-danger">削除</button>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="text-center">
        <button class="btn btn-default">キャンセル</button>
        &nbsp;
        <button class="btn btn-primary">更　新</button>
    </div>
</div>

