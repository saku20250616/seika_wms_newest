<?php
/** @var array $centers */
/** @var array $vendors */
/** @var array $deliveries */

$this->extend('../Layout/Extend/public');

$this->Html->script([
//    'jquery/jquery.mousewheel.min',
	'bootstrap/datepicker/bootstrap-datepicker.min',
	'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
	'vendor.bundle',
	'Furiwake/buyer_form.bundle.js?'.time(),
], ['block' => 'script']);

$this->Html->css([
	'bootstrap/datepicker/bootstrap-datepicker3.standalone',
	'vodal/common',
	'vodal/slide-up',
], ['block' => 'css']);

$this->start('append-bottom');
//echo $this->element('modal');
//echo $this->element('ajax-loading');
echo "<v-dialog></v-dialog>";
$this->end();
?>

<my-app :centers='<?= json_encode($centers, JSON_HEX_APOS) ?>' :vendors='<?= json_encode($vendors, JSON_HEX_APOS)?>' :deliveries='<?= json_encode($deliveries, JSON_HEX_APOS) ?>'></my-app>