<?php
$this->extend('../Layout/Extend/public');

echo $this->Html->script('/admin_l_t_e/plugins/jQuery/jQuery-2.1.4.min.js?date=' . date("YmdHis"));
echo $this->Html->script('YosokuTanaoroshi/jquery.json.js?date=' . date("YmdHis"));


$title = '移動入力/移動検収入力画面';
$this->assign('title', $title);
?>

<section class="content-header">
    <h1><?= $title ?></h1>
</section>

<div class="content body">
    <div class="half_height_box" style="height:50%;border-bottom:1px solid #efefef;">
		<h4>センター間移動入力</h4>
	    <div class="box">
	        <div class="box-header">
	        </div>
	        <div class="box-body">
	        	<div class="scroll_div" style="width:100%;overflow: auto;">
		            <table class="table table-bordered">
		                <colgroup>
		                    <col style="width:110px">
		                    <col style="width:110px">
		                    <col style="width:55px">
		                    <col style="width:auto">
		                    <col style="width:55px">
		                    <col style="width:110px">
		                    <col style="width:110px">
		                    <col style="width:110px">
		                    <col style="width:55px">
		                    <col style="width:110px">
		                    <col style="width:110px">
		                    <col style="width:110px">
		                    <col style="width:55px">
		                    <col style="width:110px">
		                    <col style="width:55px">
		                </colgroup>
		                <thead>
		                <tr class="info">
		                    <th style="white-space:nowrap;">出庫元</th>
		                    <th style="white-space:nowrap;">倉庫</th>
		                    <th style="white-space:nowrap;">商品</th>
		                    <th style="white-space:nowrap;">商品名</th>
		                    <th style="white-space:nowrap;">入数</th>
		                    <th style="white-space:nowrap;">産地</th>
		                    <th style="white-space:nowrap;">入荷日</th>
		                    <th style="white-space:nowrap;">ベンダー</th>
		                    <th style="white-space:nowrap;">在庫</th>
		                    <th style="white-space:nowrap;">出荷先</th>
		                    <th style="white-space:nowrap;">倉庫</th>
		                    <th style="white-space:nowrap;">出荷日</th>
		                    <th style="white-space:nowrap;">出荷数</th>
		                    <th style="white-space:nowrap;">受入日</th>
		                    <th style="white-space:nowrap;">取消</th>
		                </tr>
		                </thead>
		                <tbody id="data_table1">
		                <tr>
		                    <td>福岡県</td>
		                    <td>センター</td>
		                    <td>212511</td>
		                    <td>大根</td>
		                    <td>8</td>
		                    <td>熊本産</td>
		                    <td>2017/5/8</td>
		                    <td>ベンダーA</td>
		                    <td>30</td>
		                    <td><select><option>広島県</option><option>広島県</option></select></td>
		                    <td><select><option>青果加工</option><option>センター</option></select></td>
		                    <td><input type="text" style="width:100%;" value="2017/5/8" /></td>
		                    <td><input type="text" style="width:100%;" value="10" /></td>
		                    <td><input type="text" style="width:100%;" value="2017/5/9" /></td>
		                    <td><input type="button" style="width:100%;" value="削" /></td>
		                </tr>
		                <tr>
		                    <td>福岡県</td>
		                    <td>市場</td>
		                    <td>216761</td>
		                    <td>小松菜</td>
		                    <td>10</td>
		                    <td>佐賀産</td>
		                    <td>2017/5/8</td>
		                    <td>ベンダーB</td>
		                    <td>50</td>
		                    <td><select><option>広島県</option><option>広島県</option></select></td>
		                    <td><select><option>青果加工</option><option>センター</option></select></td>
		                    <td><input type="text" style="width:100%;" value="2017/5/8" /></td>
		                    <td><input type="text" style="width:100%;" value="20" /></td>
		                    <td><input type="text" style="width:100%;" value="2017/5/9" /></td>
		                    <td><input type="button" style="width:100%;" value="削" /></td>
		                </tr>
		                </tbody>
		            </table>
		            
	                <div class="text-center">
	                    <a class="btn btn-lg btn-primary" @click="save" style="width:180px"><i class="fa fa-floppy-o"></i> 在庫商品検索</a>
	                    <a class="btn btn-lg btn-primary" @click="save" style="width:180px"><i class="fa fa-floppy-o"></i> 移動処理実行</a>
	                </div>
		        </div>
	        </div>
	    </div>
    </div>
    
    
    <div class="half_height_box" style="height:50%;border-bottom:1px solid #efefef;">
		<h4>センター間移動検収入力</h4>
	   
	    <div class="box">
	        <div class="box-header">
	        </div>
	        <div class="box-body">
	        	<div class="scroll_div" style="width:100%;overflow: auto;">
		            <table class="table table-bordered">
		                <colgroup>
		                    <col style="width:110px">
		                    <col style="width:110px">
		                    <col style="width:55px">
		                    <col style="width:auto">
		                    <col style="width:55px">
		                    <col style="width:110px">
		                    <col style="width:110px">
		                    <col style="width:110px">
		                    <col style="width:55px">
		                    <col style="width:110px">
		                    <col style="width:110px">
		                    <col style="width:110px">
		                    <col style="width:55px">
		                    <col style="width:110px">
		                    <col style="width:55px">
		                </colgroup>
		                <thead>
		                <tr class="info">
		                    <th style="white-space:nowrap;">入荷先</th>
		                    <th style="white-space:nowrap;">倉庫</th>
		                    <th style="white-space:nowrap;">商品</th>
		                    <th style="white-space:nowrap;">商品名</th>
		                    <th style="white-space:nowrap;">入数</th>
		                    <th style="white-space:nowrap;">産地</th>
		                    <th style="white-space:nowrap;">入荷日</th>
		                    <th style="white-space:nowrap;">ベンダー</th>
		                    <th style="white-space:nowrap;">在庫</th>
		                    <th style="white-space:nowrap;">出庫先</th>
		                    <th style="white-space:nowrap;">倉庫</th>
		                    <th style="white-space:nowrap;">出荷日</th>
		                    <th style="white-space:nowrap;">出荷数</th>
		                    <th style="white-space:nowrap;">受入日</th>
		                    <th style="white-space:nowrap;">検収</th>
		                </tr>
		                </thead>
		                <tbody id="data_table2">
		                <tr>
		                    <td>広島県</td>
		                    <td>青果加工</td>
		                    <td>212511</td>
		                    <td>大根</td>
		                    <td>8</td>
		                    <td>熊本産</td>
		                    <td>2017/5/8</td>
		                    <td>ベンダーA</td>
		                    <td>30</td>
		                    <td><select><option>福岡県</option></select></td>
		                    <td>センター</td>
		                    <td><input type="text" style="width:100%;" value="2017/5/8" /></td>
		                    <td><input type="text" style="width:100%;" value="10" /></td>
		                    <td><input type="text" style="width:100%;" value="2017/5/9" /></td>
		                    <td><input type="button" style="width:100%;" value="確認" /></td>
		                </tr>
		                <tr>
		                    <td>広島県</td>
		                    <td>センター</td>
		                    <td>216761</td>
		                    <td>小松菜</td>
		                    <td>10</td>
		                    <td>佐賀産</td>
		                    <td>2017/5/8</td>
		                    <td>ベンダーB</td>
		                    <td>50</td>
		                    <td><select><option>福岡県</option></select></td>
		                    <td>市場</td>
		                    <td><input type="text" style="width:100%;" value="2017/5/8" /></td>
		                    <td><input type="text" style="width:100%;" value="20" /></td>
		                    <td><input type="text" style="width:100%;" value="2017/5/9" /></td>
		                    <td><input type="button" style="width:100%;" value="確認" /></td>
		                </tr>
		            </table>
		            
	                <div class="text-center">
	                    <!--
	                                <button class="btn btn-default">キャンセル</button>
	                    -->
	                    <a class="btn btn-lg btn-primary" @click="save" style="width:180px"><i class="fa fa-floppy-o"></i> 移動検収更新</a>
	                </div>
		        </div>
	        </div>
	    </div>
    </div>
</div>
<style>
    @media (min-width: 768px) {
		.form-inline .form-group{
			margin-bottom:5px;
		}
	}
</style>
