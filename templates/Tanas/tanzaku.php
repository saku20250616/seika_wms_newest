<?php
//$generator = new Picqer\Barcode\BarcodeGeneratorHTML();
  $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
  $code = sprintf("%s-%s-%s-%s-%s",
      $tanaRow->product_cd,
      $tanaRow->irisuu,
      sprintf("%03d", $tanaRow->origin_id),
      $tanaRow->nyuka_date->format("Ymd"),
      $tanaRow->vendor_cd);
?>
<div id="tanzaku">
	<table>
		<tr>
			<td colspan="2" style="text-align:center"><?= $tanaRow->nyuka_date->format("m月d日") ?></td>
			<td style="text-align:center"><img src="data:image/png;base64,<?= base64_encode($generator->getBarcode($code, $generator::TYPE_CODE_128)); ?>"></td>
		</tr>
		<tr>
			<td colspan="3" class="vendor"><?= $tanaRow->vendor->name ?></td>
		</tr>
		<tr>
			<td class="td1">品名</td>
			<td colspan="2" class="strong"><?= $tanaRow->product->name ?></td>
		</tr>
		<tr>
			<td class="td1">産地</td>
			<td colspan="2" class="strong"><?= $tanaRow->origin->name ?></td>
		</tr>
		<tr>
			<td class="td1">入数</td>
			<td colspan="2" class="strong"><?= $tanaRow->irisuu ?></td>
		</tr>
		<tr>
			<td class="td1">数量</td>
			<td colspan="2" class="strong"><?= $tanaRow->quantity ?></td>
		</tr>
		<tr>
			<td class="td1">備考</td>
			<td colspan="2" class="strong">

			</td>
		</tr>
	</table>
</div>

<div style="text-align:center">
    <button id="closeBtn" onclick="window.close()" style="font-size:16pt;">閉じる</button>
</div>


<style>
	#tanzaku {
		width: 840px;
		margin: 20px auto;
	}
	#tanzaku table {
		font-size: 30pt;
		width:100%;
		border-collapse: collapse;
	}
	#tanzaku table tr td,
	#tanzaku table tr th {

		border:1px solid #000;
		padding: 0.4em 0.2em;
	}
	.td1 {
		width:25%;
	}
	.vendor { text-align:center; }
	#tanzaku table tr td.strong {
        font-size: 40pt; font-weight:bold
    }
    @media print {
        #closeBtn {
            display:none;
        }
    }
</style>

<script>
    window.onload = function() {
        window.print();
    }
</script>