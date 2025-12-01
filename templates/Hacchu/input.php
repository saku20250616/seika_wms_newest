<?php
/** @var array $centers */
/** @var array $vendors */
/** @var array $locations */
/** @var array $origins */
/** @var array $staffs */
/** @var array $login_user */
/** @var \Cake\View\Helper\SessionHelper $session */

$this->extend('../layout/Extend/public');

$this->assign('title', '発注入力');

$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
//    'common',
//    'vendor.bundle',
//    'Hacchu/app.bundle',
    '/dist/static/js/chunk-vendors.js',
    '/dist/static/js/chunk-common.js',
    '/dist/static/js/hacchu-nyuryoku.js',
], ['block' => 'script']);

$this->Html->css([
//    'Hacchu/style',
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
    '/dist/static/css/hacchu-nyuryoku.css',
], ['block' => 'css']);

$this->start('append-bottom');
echo '<v-dialog :click-to-close="false"></v-dialog>';
//echo $this->element('ajax-loading');
$this->end();
?>
<!--<section class="content-header">-->
<!--    <h1>発注入力</h1>-->
<!--</section>-->

<!--<section class="content">-->
<hacchu-form
        :centers='<?= json_encode($centers, JSON_HEX_APOS) ?>'
        :vendors='<?= json_encode($vendors, JSON_HEX_APOS) ?>'
        :origins='<?= json_encode($origins, JSON_HEX_APOS) ?>'
        :staffs='<?= json_encode($staffs, JSON_HEX_APOS) ?>'
        :locations='<?= json_encode($locations, JSON_HEX_APOS) ?>'
        :is-admin="<?= $this->User->isAdmin() ? 'true' : 'false' ?>"
        :login_user='<?= json_encode($login_user, JSON_HEX_APOS) ?>'
        :default-center-id='<?php echo $this->getRequest()->getSession()->read('center_id') ?>'
></hacchu-form>
<!--</section>-->