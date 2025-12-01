<?php
/** @var object $login_user */
/** @var int $center_id */
/** @var int $delivery_id */
/** @var string $location_cd */
/** @var int $staff_id */
/** @var string $syukka_date */
/** @var string $type */

$this->layout = false;

$this->extend('../layout/print');

$this->assign('title', '荷出表');

$this->Html->script([
    '/dist/static/js/chunk-vendors',
    '/dist/static/js/chunk-common',
    '/dist/static/js/nidashihyo-print'
], ['block' => 'script', 'defer' => true]);

$this->Html->css([
//'bootstrap/datepicker/bootstrap-datepicker3.standalone',
//'vodal/common',
//'vodal/slide-up',
    'print',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
    '/dist/static/css/nidashihyo-print',
], ['block' => 'css']);
?>

<div id="app">
    <nidashihyo-page
            center_id='<?php echo $center_id ?>'
            delivery_id='<?php echo $delivery_id ?>'
            location_cd='<?php echo $location_cd ?>'
            staff_id='<?php echo $staff_id ?>'
            syukka_date='<?php echo $syukka_date ?>'
            type='<?php echo $type ?>'
    ></nidashihyo-page>
    <loading-spinner></loading-spinner>
</div>
