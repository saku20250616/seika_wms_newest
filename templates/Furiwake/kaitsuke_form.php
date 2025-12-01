<?php
/** @var array $centers */
/** @var array $vendors */
/** @var array $locations */
/** @var array $origins */
/** @var array $deliveries */

$this->extend('../Layout/Extend/public');

$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    'vendor.bundle',
    'KaitsukeShizi/app.bundle',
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

<kaitsuke-shizi-form
        :fixed-col-width="600"
        :centers='<?= json_encode($centers,JSON_HEX_APOS) ?>'
        :locations='<?= json_encode($locations,JSON_HEX_APOS) ?>'
        :deliveries='<?= json_encode($deliveries,JSON_HEX_APOS) ?>'
        :vendors='<?= json_encode($vendors,JSON_HEX_APOS) ?>'
        :origins='<?= json_encode($origins,JSON_HEX_APOS) ?>'></kaitsuke-shizi-form>