<?php
/** @var array $centers */
/** @var array $vendors */
/** @var array $locations */
/** @var array $origins */
/** @var array $staffs */
/** @var array $loginUser */

$this->extend('../layout/Extend/public');
$title = '棚卸入力';

$this->assign('title', $title);

$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    '/dist/static/js/chunk-vendors',
    '/dist/static/js/chunk-common',
    '/dist/static/js/tana-jisseki-nyuryoku',
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    '/dist/static/css/chunk-vendors',
    '/dist/static/css/chunk-common',
//    '/dist/static/css/tana-jisseki-nyuryoku',
], ['block' => 'css'])
?>
<tana-nyuryoku
    :login_user='<?php echo json_encode($loginUser, JSON_HEX_APOS) ?>'
    :centers='<?php echo json_encode($centers, JSON_HEX_APOS) ?>'
    :locations='<?php echo json_encode($locations, JSON_HEX_APOS) ?>'
    :origins='<?php echo json_encode($origins, JSON_HEX_APOS) ?>'
    :vendors='<?php echo json_encode($vendors, JSON_HEX_APOS) ?>'
    :default-center-id='<?php echo $this->getRequest()->getSession()->read('center_id') ?>'
>
</tana-nyuryoku>

<?php
$this->start('append-bottom');
echo '<v-dialog :click-to-close="false"></v-dialog>';
$this->end();
?>

<?php
$script = <<<END_OF_SCRIPT
    \$(function() {
        var \$fixed = \$(".content-header-fixed");
        \$(window).resize(function() {
            \$("div.content.body").css('margin-top', \$fixed.height()  + 'px');
        }).trigger('resize');
    });
END_OF_SCRIPT;
$this->Html->scriptBlock($script, ['block' => 'scriptBottom']);