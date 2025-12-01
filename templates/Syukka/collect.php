<?php
/** @var object $login_user */

$this->extend('../layout/Extend/public');

$this->assign('title', 'リフト出荷指示');

$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    '/dist/static/js/chunk-vendors',
    '/dist/static/js/chunk-common',
    '/dist/static/js/rift-syukka-shizi'
], ['block' => 'script', 'defer' => true]);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    //'Hacchu/style',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
    '/dist/static/css/rift-syukka-shizi',
], ['block' => 'css']);

$this->start('append-bottom');
echo $this->element('modal');
//echo $this->element('ajax-loading');
$this->end();
?>
<!--
<syukka-collect></syukka-collect>
-->
<rift-syukka-shizi
        :login_user='<?php echo json_encode($login_user, JSON_HEX_APOS) ?>'
        :default-center-id='<?php echo $this->getRequest()->getSession()->read('center_id') ?>'
></rift-syukka-shizi>
<v-dialog></v-dialog>
