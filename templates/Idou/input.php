<?php
$this->extend('../layout/Extend/public');

$this->assign('title', 'センター間移動入力');

$this->Html->script([
	'bootstrap/datepicker/bootstrap-datepicker.min',
	'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    '/dist/static/js/chunk-vendors.js',
    '/dist/static/js/chunk-common.js',
    '/dist/static/js/idou-nyuryoku.js',
], ['block' => 'script']);

$this->Html->css([
	'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
    '/dist/static/css/idou-nyuryoku',
	'vodal/common',
	'vodal/slide-up'
], ['block' => 'css']);

//$this->start('append-bottom');
//echo $this->element('modal');
//echo $this->element('ajax-loading');
//$this->end();
?>

<idou-nyuryoku></idou-nyuryoku>

<vodal :show="show" :width="80" :height="85" measure="%" animation="slideUp" @hide="show = false">
	<zaiko-search></zaiko-search>
</vodal>

<v-dialog></v-dialog>
