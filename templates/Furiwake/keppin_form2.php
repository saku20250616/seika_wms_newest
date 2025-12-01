<?php
$this->extend('../layout/Extend/public');

$this->assign('title', '買付指示商品出荷処理');

$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
//    'vendor.bundle',
//    'KeppinFuriwake/app.bundle',
    '/dist/static/js/chunk-vendors',
    '/dist/static/js/chunk-common',
    '/dist/static/js/kaitsuke-shizi'
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
//    'Furiwake/style'
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
    '/dist/static/css/kaitsuke-shizi'
], ['block' => 'css']);

$this->start('append-bottom');
echo '<v-dialog></v-dialog>';
//echo $this->element('ajax-loading');
$this->end();
?>
<!--<furiwake-form :fixed-col-width="600"></furiwake-form>-->
<kaitsuke-shizi-form
        :centers='<?php echo json_encode($centers, JSON_HEX_APOS) ?>'
        :locations='<?php echo json_encode($locations, JSON_HEX_APOS) ?>'
        :vendors='<?php echo json_encode($vendors, JSON_HEX_APOS) ?>'
        :deliveries='<?php echo json_encode($deliveries, JSON_HEX_APOS) ?>'
        :origins='<?php echo json_encode($origins, JSON_HEX_APOS) ?>'
        :login_user='<?php echo json_encode($login_user, JSON_HEX_APOS); ?>'
        :default-center-id='<?php echo $this->getRequest()->getSession()->read('center_id') ?>'
        :fixed-col-width="600"></kaitsuke-shizi-form>
