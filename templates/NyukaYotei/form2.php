<?php
/** @var array $centers */
/** @var array $vendors */
/** @var array $origins */
/** @var array $staffs */
/** @var array $locations */
/** @var object $vendor */
/** @var object $center */
/** @var object $login_user */

$this->extend('../layout/Extend/public');
$title = '入荷予定（ReFAX）入力';

$this->assign('title', $title);


$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
//    'vendor.bundle',
//    'NyukaYotei/app2.bundle',
    '/dist/static/js/chunk-vendors.js',
    '/dist/static/js/chunk-common.js',
    '/dist/static/js/refax-nyuryoku2.js',
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
    '/dist/static/css/refax-nyuryoku2',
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
    :vendor='<?= json_encode($vendor, JSON_HEX_APOS) ?>'
    :center='<?= json_encode($center, JSON_HEX_APOS) ?>'
    :login_user='<?php echo json_encode($login_user, JSON_HEX_APOS) ?>'
    :default-center-id='<?php echo $this->getReqest()->getSession()->read('center_id') ?>'
></refax-nyuryoku>