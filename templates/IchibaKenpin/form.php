<?php
$this->extend('../Layout/Extend/public');

$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    '/dist/static/js/chunk-vendors',
    '/dist/static/js/chunk-common',
    '/dist/static/js/ichiba-kenpin',
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    'vodal/common',
    'vodal/slide-up',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
    '/dist/static/css/ichiba-kenpin',
], ['block' => 'css']);

//$this->start('append-bottom');
//echo $this->element('modal');
//echo $this->element('ajax-loading');
//$this->end();
?>
<ichiba-kenpin></ichiba-kenpin>
<syuhin-list-print-dialog name="print-dialog"></syuhin-list-print-dialog>
<v-dialog></v-dialog>