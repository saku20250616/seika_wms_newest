<?php
$this->extend('../Layout/Extend/public');
$title = '棚卸入力';

$this->assign('title', $title);

$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    'common',
    'vendor.bundle',
    'Tanas/app.bundle',
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone'
], ['block' => 'css']);

//$this->start('append-bottom');
//echo $this->element('ajax-loading');
//$this->end();
?>
<tana-form></tana-form>

<v-dialog></v-dialog>
