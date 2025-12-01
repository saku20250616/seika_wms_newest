<?php
/** @var string $center_id */
/** @var string $location_cd */
/** @var string $honbu_location_cd */
/** @var array $centers */
/** @var array $locations */
/** @var array $vendors */
/** @var array $origins */
/** @var array $deliveries */
/** @var array $user */

$this->extend('../layout/Extend/public');

$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    '/dist/static/js/chunk-vendors',
    '/dist/static/js/chunk-common',
    '/dist/static/js/honbu'
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    'mobile',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
    '/dist/static/css/honbu.css',
], ['block' => 'css']);
?>
<div id="app"
     data-center-id='<?= $center_id ?>'
     data-location-cd='<?= $location_cd ?>'
     data-centers='<?= json_encode($centers, JSON_HEX_APOS) ?>'
     data-locations='<?= json_encode($locations, JSON_HEX_APOS) ?>'
     data-vendors='<?= json_encode($vendors, JSON_HEX_APOS) ?>'
     data-origins='<?= json_encode($origins, JSON_HEX_APOS) ?>'
     data-deliveries='<?= json_encode($deliveries, JSON_HEX_APOS) ?>'>
    <router-view></router-view>
    <v-dialog></v-dialog>
    <loading-spinner></loading-spinner>
</div>
