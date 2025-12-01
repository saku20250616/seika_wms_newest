<?php $this->extend('../Layout/Extend/master') ?>
<section class="content-header">
  <h1>
    <?php echo __('Group'); ?>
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
                                            <?= h($group->name) ?>
                                        </dd>
                                                                                                                                                    <dt><?= __('Category') ?></dt>
                                <dd>
                                    <?= $group->has('category') ? $group->category->name : '' ?>
                                </dd>
                                                                                                
                                            
                                                                                                                                                            <dt><?= __('Order No') ?></dt>
                                <dd>
                                    <?= $this->Number->format($group->order_no) ?>
                                </dd>
                                                                                                
                                                                                                                                                                                                                <dt><?= __('Deleted') ?></dt>
                                <dd>
                                    <?= h($group->deleted) ?>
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
