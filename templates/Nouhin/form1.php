<?php
/** @var array $loginUser */

$this->extend('../layout/Extend/public');
$title = '納品書（支払伝票）入力';

$this->assign('title', $title);


$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    '/dist/static/js/chunk-vendors.js',
    '/dist/static/js/chunk-common.js',
    '/dist/static/js/nouhinsho1.js',
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
    '/dist/static/css/nouhinsho1',
], ['block' => 'css']);

//$this->start('append-bottom');
//echo $this->element('modal');
//echo $this->element('ajax-loading');
//echo $this->element('jump-button');
//$this->end();

$profile = isset($loginUser['profile']) ? $loginUser['profile'] : ['center_id' => ''];
?>
<nouhin-form
        :login_user='<?php echo json_encode($loginUser, JSON_HEX_APOS) ?>'
        :default-center-id="<?php echo $this->getRequest()->getSession()->read('center_id') ?>"
></nouhin-form>
<v-dialog></v-dialog>
