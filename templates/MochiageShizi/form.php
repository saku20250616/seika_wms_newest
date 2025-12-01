<?php
/** @var array $centers */
/** @var array $vendors */
/** @var array $locations */
/** @var array $origins */
/** @var array $deliveries */
/** @var array $login_user */

$this->extend('/layout/Extend/public');

$this->assign('title', '持上指示商品');

$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    '/dist/static/js/chunk-vendors.js',
    '/dist/static/js/chunk-common.js',
    '/dist/static/js/mochiage-shizi.js',
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
    '/dist/static/css/mochiage-shizi.css',
], ['block' => 'css']);

$this->start('append-bottom');
echo '<v-dialog></v-dialog>';
$this->end();
?>
<mochiage-shizi-form
    :centers='<?php echo json_encode($centers, JSON_HEX_APOS) ?>'
    :locations='<?php echo json_encode($locations, JSON_HEX_APOS) ?>'
    :vendors='<?php echo json_encode($vendors, JSON_HEX_APOS) ?>'
    :deliveries='<?php echo json_encode($deliveries, JSON_HEX_APOS) ?>'
    :origins='<?php echo json_encode($origins, JSON_HEX_APOS) ?>'
    :default-center-id='<?php echo $this->getRequest()->getSession()->read('center_id') ?>'
    :fixed-col-width="600"></mochiage-shizi-form>
