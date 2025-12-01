<?php
/** @var object $staff */
?>
<section class="content-header">
  <h1>
    <?php echo __('Staff'); ?>
  </h1>
  <ol class="breadcrumb">
    <li>
    <?= $this->Html->link('<i class="fa fa-dashboard"></i> ' . __('Back'), ['action' => 'index'], ['escape' => false])?>
    </li>
  </ol>
</section>

<!-- Main content -->
<section class="content">
<div class="row">
    <div class="col-md-12">
        <div class="box box-solid">
            <div class="box-header with-border">
                <i class="fa fa-info"></i>
                <h3 class="box-title"><?php echo __('Information'); ?></h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <dl class="dl-horizontal">
                                                                                                                <dt><?= __('Name') ?></dt>
                                        <dd>
                                            <?= h($staff->name) ?>
                                        </dd>
                                                                                                                                                    <dt><?= __('Store') ?></dt>
                                <dd>
                                    <?= $staff->has('store') ? $staff->store->name : '' ?>
                                </dd>
                                                                                                                        <dt><?= __('Username') ?></dt>
                                        <dd>
                                            <?= h($staff->username) ?>
                                        </dd>
                                                                                                                                                                                                                    
                                            
                                                                                                                                                            <dt><?= __('Staff Kbn') ?></dt>
                                <dd>
                                    <?= $this->Number->format($staff->staff_kbn) ?>
                                </dd>
                                                                                                
                                                                                                                                                                                                                <dt><?= __('Deleted') ?></dt>
                                <dd>
                                    <?= h($staff->deleted) ?>
                                </dd>
                                                                                                    
                                                                        <dt><?= __('Disable Flg') ?></dt>
                            <dd>
                            <?= $staff->disable_flg ? __('Yes') : __('No'); ?>
                            </dd>
                                                                    
                                    </dl>
            </div>
            <!-- /.box-body -->
        </div>
        <!-- /.box -->
    </div>
    <!-- ./col -->
</div>
<!-- div -->

</section>
