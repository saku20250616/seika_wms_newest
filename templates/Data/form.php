<?php
/** @var array $centers */
/** @var array $vendors */
/** @var array $staffs */
/** @var array $dataTypes */
/** @var object $loginUser */

$this->extend('../layout/Extend/public');

$this->assign('title', '物流データCSV作成');

$this->Html->script([
//    'jquery/jquery.mousewheel.min',
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
//    'vendor.bundle',
//    'Data/app.bundle',
    '/dist/static/js/chunk-vendors.js',
    '/dist/static/js/chunk-common.js',
    '/dist/static/js/csv-data.js',
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
    '/dist/static/css/csv-data.css',
], ['block' => 'css']);

$this->start('append-bottom');
//echo $this->element('modal');
//echo $this->element('ajax-loading');
$this->end();
?>

<section class="content-header">
    <h1>物流データCSV作成</h1>
</section>
<section class="content">
    <data-form
            :centers='<?= json_encode($centers, JSON_HEX_APOS) ?>'
            :vendors='<?= json_encode($vendors, JSON_HEX_APOS) ?>'
            :staffs='<?= json_encode($staffs, JSON_HEX_APOS) ?>'
            :data-types='<?= json_encode($dataTypes, JSON_HEX_APOS) ?>'
            :login_user='<?php echo json_encode($loginUser, JSON_HEX_APOS); ?>'
            :default-center-id='<?php echo $this->getRequest()->getSession()->read('center_id') ?>'>
    </data-form>
</section>

<v-dialog></v-dialog>