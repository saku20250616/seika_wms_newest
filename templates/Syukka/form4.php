<?php
/** @var array $staffs */
/** @var object $login_user */

$this->extend('../layout/Extend/public');

$this->assign('title', '旧バイヤー出荷指示');

$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    '/dist/static/js/chunk-vendors',
    '/dist/static/js/chunk-common',
    '/dist/static/js/buyer-syukka-shizi'
], ['block' => 'script', 'defer' => true]);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    'vodal/common',
    'vodal/slide-up',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
    '/dist/static/css/buyer-syukka-shizi'
], ['block' => 'css']);

$this->start('append-bottom');
echo $this->element('modal');
//echo $this->element('ajax-loading');
$this->end();
?>
<buyer-syukka-shizi
    :staffs='<?= json_encode($staffs, JSON_HEX_APOS) ?>'
    :login_user='<?php echo json_encode($login_user, JSON_HEX_APOS); ?>'
    :default-center-id='<?php echo $this->getRequest()->getSession()->read('center_id') ?>'
></buyer-syukka-shizi>

<v-dialog></v-dialog>
