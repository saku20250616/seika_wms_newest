<?php
$this->extend('../layout/Extend/public');

$this->assign('title', '店舗設定');

$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
//    'common',
//    'vendor.bundle',
    '/dist/static/js/chunk-vendors',
    '/dist/static/js/chunk-common',
    '/dist/static/js/tenpo',
    'Tenpo/app.bundle',
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
    '/dist/static/css/tenpo'
], ['block' => 'css']);

$this->start('append-bottom');
//echo $this->element('modal');
//echo $this->element('ajax-loading');
$this->end();
?>

<tenpo-index></tenpo-index>
<v-dialog></v-dialog>
