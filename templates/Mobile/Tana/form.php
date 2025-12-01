<?php
/** @var array $centers */
/** @var string $centerId */
/** @var string $date */
?>
<div id="tana-form container">
    <div class="content-header mb-4">
        <h4>棚卸データ作成</h4>
    </div>
    <div class="content-body">
        <div class="row justify-content-sm-center">
            <div class="col-xs-8 col-sm-6">
                <?php
                    echo $this->Form->create(null,
                        [
                            'url' => [
                                'prefix' => 'Mobile',
                                'controller' => 'Tana',
                                'action' => 'generate'
                            ],
                            'class' => 'form'
                        ]);
                ?>
                <div class="form-group">
                    <?php echo $this->Form->input('date', ['class' => 'form-control input-date', 'label' => false, 'default' => $date, 'id' => 'date-input']); ?>
                </div>

                <div class="form-group">
                    <?php echo $this->Form->select('center_id', $centers, ['default' => $centerId, 'class' => 'form-control', 'id' => 'center-select']);?>
                </div>

                <?php echo $this->element('../Mobile/Tana/locations_select'); ?>

                <?php
                    echo $this->Form->submit('実行', ['class' => 'form-control btn btn-success']);
                ?>
            </div>
        </div>
    </div>
</div>

<?php
$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
], ['block' => 'css']);
$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    '2022/Mobile/tana_form'
], ['block' => 'script']);
//$script =<<<END_OF_SCRIPT
//$('.input-date').datepicker({
//    language: 'ja'
//}).on('change', function(e) {
//    $(this).datepicker('hide');
//});
//END_OF_SCRIPT;
//$this->Html->scriptBlock($script, ['block' => 'scriptBottom']);
