<?php
/** @var array $centers */
/** @var array $locations */
/** @var array $deliveries */
/** @var object $login_user */

$this->extend('/layout/Extend/public');

$this->assign('title', '振分データ');

$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    '/dist/static/js/chunk-vendors',
    '/dist/static/js/chunk-common',
    '/dist/static/js/furiwake-data',
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
    '/dist/static/css/furiwake-data',
    'Furiwake/style'
], ['block' => 'css']);

$this->start('append-bottom');
echo '<v-dialog></v-dialog>';
$this->end();
?>

    <furiwake-data
            :fixed-col-width="600"
            :centers='<?= json_encode($centers, JSON_HEX_APOS) ?>'
            :locations='<?= json_encode($locations, JSON_HEX_APOS) ?>'
            :deliveries='<?= json_encode($deliveries, JSON_HEX_APOS) ?>'
            :login_user='<?php echo json_encode($login_user, JSON_HEX_APOS); ?>'
            :default-center-id='<?php echo $this->getRequest()->getSession()->read('center_id') ?>'
    ></furiwake-data>