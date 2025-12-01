<?php
/** @var string $center_id */
/** @var string $location_cd */
/** @var string $honbu_location_cd */
/** @var array $centers */
/** @var array $locations */
/** @var array $vendors */
/** @var array $origins */

$this->extend('../layout/Extend/public');

$this->Html->script([
	'bootstrap/datepicker/bootstrap-datepicker.min',
	'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
//	'common',
//	'vendor.bundle',
//	'Mobile/ichiba.bundle',
    '/dist/static/js/chunk-vendors',
    '/dist/static/js/chunk-common',
    '/dist/static/js/ichiba'
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
    '/dist/static/css/ichiba',
], ['block' => 'css']);
?>
<div id="app"
     data-center-id='<?= $center_id ?>'
     data-location-cd='<?= $location_cd ?>'
     data-honbu-location-cd='<?= $honbu_location_cd ?>'
     data-centers='<?= json_encode($centers, JSON_HEX_APOS) ?>'
     data-locations='<?= json_encode($locations, JSON_HEX_APOS) ?>'
     data-vendors='<?= json_encode($vendors, JSON_HEX_APOS) ?>'
     data-origins='<?= json_encode($origins, JSON_HEX_APOS) ?>'>
    <router-view></router-view>
    <loading-spinner></loading-spinner>
</div>
