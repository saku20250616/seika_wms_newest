<?php
/** @var object $origin */
?>
<section class="content-header">
  <h1>
    <?php echo __('Origin'); ?>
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
                                            <?= h($origin->name) ?>
                                        </dd>
                                                                                                                                                    <dt><?= __('Origin Area') ?></dt>
                                <dd>
                                    <?= $origin->has('origin_area') ? $origin->origin_area->name : '' ?>
                                </dd>
                                                                                                
                                            
                                                                                                                                                            <dt><?= __('Order No') ?></dt>
                                <dd>
                                    <?= $this->Number->format($origin->order_no) ?>
                                </dd>
                                                                                                
                                                                                                                                                                                                                <dt><?= __('Deleted') ?></dt>
                                <dd>
                                    <?= h($origin->deleted) ?>
                                </dd>
                                                                                                    
                                                                        <dt><?= __('Disable Flg') ?></dt>
                            <dd>
                            <?= $origin->disable_flg ? __('Yes') : __('No'); ?>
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
