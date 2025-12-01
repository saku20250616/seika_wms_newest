<?php
/** @var array $centers */
/** @var array $vendors */
/** @var array $staffs */
/** @var array $locations */
/** @var object $login_user */

$this->extend('../layout/Extend/public');

$this->assign('title', '発注データ照会');

$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
//    'common',
//    'vendor.bundle',
//    'HacchuData/app.bundle',
    '/dist/static/js/chunk-vendors',
    '/dist/static/js/chunk-common',
    '/dist/static/js/hacchu-rireki'
], ['block' => 'script']);

$this->Html->css([
//    'Hacchu/style',
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
    '/dist/static/css/hacchu-rireki',
], ['block' => 'css']);

$this->start('append-bottom');
echo '<v-dialog :click-to-close="false"></v-dialog>';
//echo $this->element('ajax-loading');
$this->end();
?>

<hacchu-form
    :centers='<?= json_encode($centers, JSON_HEX_APOS) ?>'
    :vendors='<?= json_encode($vendors, JSON_HEX_APOS) ?>'
    :staffs='<?= json_encode($staffs, JSON_HEX_APOS) ?>'
    :locations='<?php echo json_encode($locations, JSON_HEX_APOS) ?>'
    :login_user='<?php echo json_encode($login_user, JSON_HEX_APOS) ?>'
    :default-center-id='<?php echo $this->getRequest()->getSession()->read('center_id') ?>'
>
</hacchu-form>