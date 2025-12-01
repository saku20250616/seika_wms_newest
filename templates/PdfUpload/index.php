<?php
	// ファイルの書式設定
//	$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8');
//	$pdf->SetFont('kozminproregular');
//	$pdf->setPrintHeader(false);
//	$pdf->setPrintFooter(false);
//	$pdf->AddPage();
echo $this->Html->script('/admin_l_t_e/plugins/jQuery/jQuery-2.1.4.min.js?date=' . date("YmdHis"));

// 変数加工
list($year, $month, $day) = explode('-', $this->request->data['date']);
$irisuu = sprintf('%d', $results[0]['irisuu']);
$hacchu_kei = sprintf('%d', $results[0]['hacchu_kei']);
$zaiko_kei = sprintf('%d', $results[0]['zaiko_kei']);

$html = '
	<style>
		@page { size:landscape;margin: 0mm; }
		@media print{body{margin:10mm;}}
		#main, .content-wrapper{
		//	width:100%;
		}
		table{
			width:100%;
			table-layout:fixed;
		}
		.maruhyou_table{
		}
		.maruhyou_table th,
		.maruhyou_table td{
			border:1px solid #000;
			text-align:center;
		}
		.maruhyou_table th{
			font-size:20px;
			height:auto;
			width:10px;
		}
		.maruhyou_table td{
			font-size:50px;
			font-weight:bold;
			height:auto;
		}
		header, footer{ display:none; }
	</style>
	<script type="text/javascript">
	$(function(){
		window.print();
		window.close();
	});
	</script>
	<table style="font-size:10px;">
	<tr>
		<td style="width:90px;">出荷日</td>
		<td style="width:90px;">'.$month.'月'.$day.'日</td>
		<td style="width:90px;">'.$results[0]['bin_id'].'便集品伝票</td>
		<td></td>
		<td nowrap>集品後数字に○をしサインを記入してください</td>
	</tr>
	</table>
	<table>
	<tr>
		<td></td>
		<td align="right">備考　：</td>
		<td style="font-size:17px;border-bottom:1px solid #000;">入数確認</td>
		<td rowspan="2" style="width:50px;vertical-align:bottom;">入数</td>
		<td rowspan="2" style="vertical-align:bottom;font-size:30px;">'.$irisuu.'</td>
		<td rowspan="2"></td>
	</tr>
	<tr>
		<td></td>
		<td align="right">在庫先：</td>
		<td style="font-size:17px;border-bottom:1px solid #000;">本部在庫</td>
	</tr>
	</table>
	<table>
	<tr>
		<td colspan="3" style="font-size:30px;">'.$results[0]['productName'].'</td>
		<td style="width:50px;padding-top:8px;">合計</td>
		<td style="width:100px;vertical-align:bottom;font-size:30px;">'.$hacchu_kei.'</td>
		<td style="width:50px;padding-top:8px;">在庫</td>
		<td style="width:100px;vertical-align:bottom;font-size:30px;">'.$zaiko_kei.'</td>
	</tr>
	</table>
	
	
	<table class="maruhyou_table" style="width:100%;">
';

	// 店番号と、発注数の取得
	$store_array = explode(',', trim($results[0]['store_number']));
	$hacchu_number_array = explode(',', trim($results[0]['hacchu_number']));
	
	// 1行のHTML
	$store_number_html = '';
	$hacchu_number_html = '';
	for($i = 0;$i <= count($store_array);$i++){
		// 10セルたまったら改行
		if($i != 0 && $i % 10 == 0){
			$html .= '<tr>'.$store_number_html.'</tr><tr>'.$hacchu_number_html.'</tr>';
			
			if( isset($store_array[$i]) && isset($hacchu_number_array[$i]) ){
				$store_number_html = '<th style="height:29px;">'.$store_array[$i].'</th>';
				$hacchu_number_html = '<td style="height:72px;">'.$hacchu_number_array[$i].'</td>';
			}else{
				$store_number_html = '';
				$hacchu_number_html = '';
			}
		}else{
			$store_number_html .= '<th style="height:29px;">'.$store_array[$i].'</th>';
			$hacchu_number_html .= '<td style="height:72px;">'.$hacchu_number_array[$i].'</td>';
		}
	}
	if(!empty($store_number_html) && !empty($hacchu_number_html)){
		$html .= '<tr>'.$store_number_html.'</tr><tr>'.$hacchu_number_html.'</tr>';
	}

$html .= '
	</table>
';

echo $html;
//	$pdf->writeHTML($html, false, false, false, false, 'L'); 
//	ob_end_clean();
//	$pdf->Output('sample.pdf', 'I');
