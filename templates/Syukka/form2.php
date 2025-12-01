<?php
/** @var object $login_user */
$this->extend('../layout/Extend/public');

$this->assign('title', 'センター集品表/○表印刷');

$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    '/dist/static/js/chunk-vendors',
    '/dist/static/js/chunk-common',
    '/dist/static/js/syuhinhyo-maruhyo'
], ['block' => 'script', 'defer' => true]);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    'vodal/common',
    'vodal/slide-up',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
    '/dist/static/css/syuhinhyo-maruhyo',
], ['block' => 'css']);

$this->start('append-bottom');
echo $this->element('modal');
//echo $this->element('ajax-loading');
$this->end();
?>
<!--
<router-view></router-view>
-->
<syuhinhyo-maruhyo
    :login_user='<?php echo json_encode($login_user, JSON_HEX_APOS) ?>'
    :default-center-id='<?php echo $this->getRequest()->getSession()->read('center_id') ?>'
></syuhinhyo-maruhyo>

<vodal :show="show" :width="80" :height="80" measure="%" animation="slideUp" @hide="show = false">
    <zaiko-search></zaiko-search>
</vodal>

<v-dialog/>