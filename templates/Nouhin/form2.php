<?php
/** @var array $loginUser */

$this->extend('../layout/Extend/public');
$title = '納品書（支払伝票）入力';

$this->assign('title', $title);


$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
//    'vendor.bundle',
//    'Nouhin/app2.bundle',
    '/dist/static/js/chunk-vendors.js',
    '/dist/static/js/chunk-common.js',
    '/dist/static/js/nouhinsho2.js',
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
    '/dist/static/css/nouhinsho2',
], ['block' => 'css']);

//$this->start('append-bottom');
//echo $this->element('modal');
//echo $this->element('ajax-loading');
//echo $this->element('jump-button');
//$this->end();
?>

<nouhin-form center_id="<?= $loginUser['profile']['center_id'] ?>" vendor_cd="<?= $loginUser['profile']['vendor_cd'] ?>"></nouhin-form>
<v-dialog></v-dialog>
