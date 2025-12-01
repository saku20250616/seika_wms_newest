<?php
/** @var array $centers */
/** @var array $locations */

$this->extend('../Layout/Extend/public');

$this->Html->script([
//    'jquery/jquery.mousewheel.min',
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    'vendor.bundle',
    'Tanas/import.bundle',
], ['block' => 'script']);

$this->Html->css([
    //'Hacchu/style',
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    'vodal/common',
    'vodal/slide-up'
], ['block' => 'css']);

$this->start('append-bottom');
//echo $this->element('modal');
echo '<v-dialog></v-dialog>';
//echo $this->element('ajax-loading');
$this->end();
?>

<section class="content-header">
    <h1>棚卸</h1>
</section>

<section class="content">
    <tana-import-form
            :centers='<?= json_encode($centers, JSON_HEX_APOS) ?>'
            :locations='<?= json_encode($locations, JSON_HEX_APOS) ?>'></tana-import-form>
</section>