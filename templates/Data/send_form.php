<?php
/** @var array $centers */
/** @var array $loginUser */

$this->extend('../layout/Extend/public');

$this->assign('title', 'データ送信');

$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    '/dist/static/js/chunk-vendors',
    '/dist/static/js/chunk-common',
    '/dist/static/js/data-soushin',
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
    '/dist/static/css/data-soushin',
], ['block' => 'css']);

$this->start('append-bottom');
//echo $this->element('ajax-loading');
$this->end();
?>
<send-form
    :centers='<?= json_encode($centers,JSON_HEX_APOS) ?>'
    :login_user='<?php echo json_encode($loginUser, JSON_HEX_APOS) ?>'
    :default-center-id="<?php echo $this->getRequest()->getSession()->read('center_id') ?>"
></send-form>

<v-dialog></v-dialog>