<?php
/** @var array $checklistGroups */
/** @var array $locations */
/** @var string $date */
/** @var string $locationCd */

/** @var \App\Model\Entity\Center $center */

use Cake\I18n\FrozenDate;

$this->extend('../layout/Extend/public');

$this->assign('title', 'チェックリスト');

$this->Html->script([
        'bootstrap/datepicker/bootstrap-datepicker.min',
        'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
        'common',
], ['block' => 'script']);

$this->Html->css([
        'bootstrap/datepicker/bootstrap-datepicker3.standalone'
], ['block' => 'css'])
?>
    <section class="content-header row">
        <div class="col col-sm-10">
            <h2 class="h3" style="margin-top:0">職場長チェックリスト</h2>

<!--            <div class="row">-->
<!--                <div class="col-md-10 form-group">-->
<!--                </div>-->
<!--            </div>-->
        </div>
    </section>
    <section class="content body">
        <div class="box box-info">
            <div class="box-header with-border">
            <?php
            echo $this->Form->create(null, ['url' => ['action' => 'index'], 'method' => 'get', 'class' => 'form form-inline']);
            echo $this->Form->control('date', ['type' => 'date', 'class' => 'form-control date', 'label' => false, 'default' => FrozenDate::parse($date)->i18nFormat('yyyy/MM/dd')]);;
            echo $this->Form->control('location_cd', ['options' => $locations, 'class' => 'form-control', 'label' => false, 'default' => $locationCd]);;
            echo $this->Form->end();
            ?>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-md-10">

                        <table class="table table-bordered">
                            <thead>
                            </thead>
                            <tbody>
                            <?php foreach ($checklistGroups as $key1 => $groups1): ?>
                                <?php $i = 0; ?>
                                <?php $rowspan1 = array_reduce($groups1, function ($carry, $groups2) {
                                    return $carry + count($groups2);
                                }, 0); ?>
                                <?php foreach ($groups1 as $key2 => $groups2): ?>
                                    <?php $j = 0; ?>
                                    <?php $rowspan2 = +count($groups2) ?>
                                    <?php foreach ($groups2 as $checklist): ?>
                                        <tr>
                                            <?php if ($i === 0 && $j === 0): ?>
                                                <td rowspan="<?= $rowspan1 ?>"><?php echo h($key1) ?></td>
                                            <?php endif ?>
                                            <?php if ($j === 0): ?>
                                                <td rowspan="<?= $rowspan2 ?>"><?php echo h($key2) ?></td>
                                            <?php endif ?>
                                            <td><?php echo $checklist->title ?></td>
                                            <td class="text-center text-bold">
                                                <?php if ($checklist->checklist_results[0]->check_flag ?? false): ?>
                                                    <span class="text-danger">
                                                        <?= $checklist->checklist_results[0]->check_datetime->i18nFormat('HH:mm') ?>
                                                        確認
                                                    </span>
                                                <?php endif ?>
                                            </td>
                                        </tr>
                                        <?php $j++; ?>
                                    <?php endforeach ?>
                                    <?php $i++; ?>
                                <?php endforeach ?>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="box-footer"></div>
        </div>
    </section>


<?php
$js = <<<JS
    document.addEventListener('DOMContentLoaded', function () {
      const dateElement = document.getElementById('date')
      dateElement.addEventListener('change', function () {
        document.forms[0].submit()
      })
      const locationElement = document.getElementById('location-cd')
      locationElement.addEventListener('change', function () {
        document.forms[0].submit()
      })
      // $('input.date').datepicker({
      //   language: 'ja',
      //   autoclose: true,
      //   format: 'yyyy/MM/dd'
      // }).on('changeDate', function (e) {
      //   document.forms[0].submit()
      // })
    })
JS;
$this->Html->scriptBlock($js, ['block' => 'scriptBottom']);
