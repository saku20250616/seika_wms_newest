<?php
/** @var object $login_user */
$this->extend('../layout/Extend/public');

$this->assign('title', '入荷検品');

$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    '/dist/static/js/chunk-vendors',
    '/dist/static/js/chunk-common',
    '/dist/static/js/nyuka-kenpin',
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
//    '/dist/static/css/nyuka-kenpin',
], ['block' => 'css']);

$this->start('append-bottom');
echo $this->element('modal');
//echo $this->element('ajax-loading');
$this->end();
?>

<nyuka-kenpin
        :login_user='<?php echo json_encode($login_user, JSON_HEX_APOS); ?>'
        :default-center-id='<?php echo $this->getRequest()->getSession()->read('center_id') ?>'
></nyuka-kenpin>

<v-dialog></v-dialog>
