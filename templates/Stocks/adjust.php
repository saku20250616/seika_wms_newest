<?php
/** @var array $centers */
/** @var array $locations */
/** @var array $vendors */
/** @var array $origins */
/** @var array $reasons */
/** @var string $center_id */
/** @var object $login_user */

$this->extend('../layout/Extend/public');

$this->assign('title', '棚卸調整入力');

$this->Html->script([
//    'jquery/jquery.mousewheel.min',
	'bootstrap/datepicker/bootstrap-datepicker.min',
	'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    '/dist/static/js/chunk-vendors',
    '/dist/static/js/chunk-common',
    '/dist/static/js/zaiko-chousei-nyuryoku'
], ['block' => 'script']);

$this->Html->css([
	//'Hacchu/style',
	'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
], ['block' => 'css']);

//$this->start('append-bottom');
//echo $this->element('modal');
//echo $this->element('ajax-loading');
//$this->end();
?>

<stock-adjust
        :centers='<?= json_encode($centers, JSON_HEX_APOS) ?>'
        :locations='<?= json_encode($locations, JSON_HEX_APOS) ?>'
        :vendors='<?= json_encode($vendors, JSON_HEX_APOS) ?>'
        :origins='<?= json_encode($origins, JSON_HEX_APOS) ?>'
        :reasons='<?= json_encode($reasons, JSON_HEX_APOS) ?>'
        :login_user='<?php echo json_encode($login_user, JSON_HEX_APOS) ?>'
        :default-center-id='<?php echo $this->getRequest()->getSession()->read('center_id') ?>'
></stock-adjust>