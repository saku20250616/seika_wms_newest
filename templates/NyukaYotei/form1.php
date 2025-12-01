<?php
/** @var array $centers */
/** @var array $vendors */
/** @var array $origins */
/** @var array $staffs */
/** @var array $locations */
/** @var object $login_user */

$this->extend('../layout/Extend/public');
$title = '入荷予定（ReFAX）入力';

$this->assign('title', $title);


$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
//    'vendor.bundle',
//    'NyukaYotei/app1.bundle',
    '/dist/static/js/chunk-vendors',
    '/dist/static/js/chunk-common',
    '/dist/static/js/refax-nyuryoku1',
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    '/dist/static/css/chunk-common',
    '/dist/static/css/chunk-vendors',
//    '/dist/static/css/refax-nyuryoku1'
], ['block' => 'css']);

//$this->start('append-bottom');
//echo $this->element('ajax-loading');
//$this->end();
?>
<refax-nyuryoku
    :centers='<?= json_encode($centers, JSON_HEX_APOS) ?>'
    :vendors='<?= json_encode($vendors, JSON_HEX_APOS) ?>'
    :origins='<?= json_encode($origins, JSON_HEX_APOS) ?>'
    :staffs='<?= json_encode($staffs, JSON_HEX_APOS) ?>'
    :locations='<?= json_encode($locations, JSON_HEX_APOS) ?>'
    :login_user='<?php echo json_encode($login_user, JSON_HEX_APOS) ?>'
    :default-center-id='<?php echo $this->getRequest()->getSession()->read('center_id') ?>'
></refax-nyuryoku>