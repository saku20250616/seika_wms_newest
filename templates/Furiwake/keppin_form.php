<?php
/** @var array $centers */
/** @var array $vendors */
/** @var array $locations */
/** @var array $origins */
/** @var array $deliveries */

$this->extend('../layout/Extend/public');

$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    'vendor.bundle',
    'KeppinFuriwake/app.bundle',
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    'Furiwake/style'
], ['block' => 'css']);

$this->start('append-bottom');
echo '<v-dialog></v-dialog>';
//echo $this->element('ajax-loading');
$this->end();
?>

<section class="content-header">
    <h1>買付指示商品出荷処理</h1>
</section>

<section class="content">
    <furiwake-form
        :fixed-col-width="600"
        :centers='<?= json_encode($centers, JSON_HEX_APOS) ?>'
        :locations='<?= json_encode($locations, JSON_HEX_APOS) ?>'
        :deliveries='<?= json_encode($deliveries, JSON_HEX_APOS) ?>'
        :vendors='<?= json_encode($vendors, JSON_HEX_APOS) ?>'
        :origins='<?= json_encode($origins, JSON_HEX_APOS) ?>'></furiwake-form>
</section>