<?php

namespace App\Libs\Pdf;
use TCPDF;

class MochiageShiziPDF extends TCPDF
{
    protected array $arrWidth = [22, 47, 22, 16, 15, 15, 0];

    const height = 6.9;
    private string $vendorName;

    public function Header(): void
    {
        $this->outputVendorName($this->vendorName);
        $this->outputTableHeader();
    }

    public function outputVendorName(string $vendorName): void
    {
        $this->setFontSize(15);
        $this->Cell(0, 12, $vendorName, 0, 1);
    }

    public function outputTableHeader(): void
    {
        $this->setFontSize(9.5);
        $this->setTextColor(0, 0, 0);
        $this->SetFillColor(255, 255, 0);
//        $this->setLineWidth(0.3);

        $this->Cell($this->arrWidth[0], self::height, '商品コード', 1, 0, 'C', true);
        $this->Cell($this->arrWidth[1], self::height, '商品名', 1, 0, 'C', true);
        $this->Cell($this->arrWidth[2], self::height, '産地名', 1, 0, 'C', true);
        $this->Cell($this->arrWidth[3], self::height, '入数', 1, 0, 'C', true);
        $this->Cell($this->arrWidth[4], self::height, '便', 1, 0, 'C', true);
        $this->Cell($this->arrWidth[5], self::height, '合計', 1, 0, 'C', true);
        $this->Cell($this->arrWidth[6], self::height, 'メモ', 1, 1, 'C', true);

//        $this->setDrawColor(255, 255, 255);
    }

    public function outputMochiagePDF(array $data): void
    {
        foreach ($data as $vendorName => $rowData) {
            $this->vendorName = $vendorName;
            $this->AddPage();
            $this->SetFontSize(9.5);
            foreach ($rowData as $row) {
                $this->Cell($this->arrWidth[0], self::height, $row->product_cd, 1, 0, 'C', 0);
                $this->Cell($this->arrWidth[1], self::height, $row->product->name, 1, 0, 'C', 0);
                $this->Cell($this->arrWidth[2], self::height, $row->origin->name, 1, 0, 'C', 0);
                $this->Cell($this->arrWidth[3], self::height, $row->irisuu, 1, 0, 'C', 0);
                $this->Cell($this->arrWidth[4], self::height, $row->delivery->name, 1, 0, 'C', 0);
                $this->Cell($this->arrWidth[5], self::height, $row->total, 1, 0, 'C', 0);
                $this->Cell($this->arrWidth[6], self::height, $row->note, 1, 1, 'C', 0);
            }
        }
    }
}