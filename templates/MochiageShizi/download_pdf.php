<?php
/** @var \Cake\ORM\Query $syukkaShiziRows */

use App\Libs\Pdf\MochiageShiziPDF;
use Cake\Core\Configure;


$syukkaShiziRowsArray = $syukkaShiziRows->all()->groupBy('vendor.name')->toArray();

//$pdf = new TCPDF();
$pdf = new MochiageShiziPDF();

$pdf->setCreator(PDF_CREATOR);
$pdf->setAuthor(Configure::read('app.name'));
$pdf->setTitle('持上指示商品一覧');

//$pdf->setMargins(10, 38, 10);
$pdf->setHeaderMargin(15);
$pdf->setMargins(10, 34, 10);
$pdf->setHeaderFont(['kozminproregular', '', '12']);
$pdf->setPrintHeader(true);
//$pdf->addPage();
$pdf->setFont('kozminproregular', '', 9.5);
$pdf->SetAutoPageBreak(true, PDF_MARGIN_BOTTOM);

$pdf->outputMochiagePDF($syukkaShiziRowsArray);

//$arrWidth = [ 22, 47, 22, 16, 15, 15, 0];
//$height = 6.9;
//
//$pdf->setTextColor(0);
//$pdf->setDrawColor(0, 0, 0);
//$pdf->setLineWidth(0.3);
//
//$pdf->setFillColor(255, 255, 0);
//$pdf->Cell($arrWidth[0], $height, '商品コード', 1, 0, 'C', true);
//$pdf->Cell($arrWidth[1], $height, '商品名', 1, 0, 'C', true);
//$pdf->Cell($arrWidth[2], $height, '産地名', 1, 0, 'C', true);
//$pdf->Cell($arrWidth[3], $height, '入数', 1, 0, 'C', true);
//$pdf->Cell($arrWidth[4], $height, '便', 1, 0, 'C', true);
//$pdf->Cell($arrWidth[5], $height, '合計', 1, 0, 'C', true);
//$pdf->Cell($arrWidth[6], $height, 'メモ', 1, 1, 'C', true);
//
//foreach ($syukkaShiziRows as $row) {
//    $pdf->Cell($arrWidth[0], $height, $row->product_cd, 1, 0, 'C', 0);
//    $pdf->Cell($arrWidth[1], $height, $row->product->name, 1, 0, 'C', 0);
//    $pdf->Cell($arrWidth[2], $height, $row->origin->name, 1, 0, 'C', 0);
//    $pdf->Cell($arrWidth[3], $height, $row->irisuu, 1, 0, 'C', 0);
//    $pdf->Cell($arrWidth[4], $height, $row->delivery->name, 1, 0, 'C', 0);
//    $pdf->Cell($arrWidth[5], $height, $row->total, 1, 0, 'C', 0);
//    $pdf->Cell($arrWidth[6], $height, $row->note, 1, 1, 'C', 0);
//}
$pdf->output('持上指示商品PDF.pdf', 'I');
exit;