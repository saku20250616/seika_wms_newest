<section class="content-header">
  <h1>
    <?php echo __('Location'); ?>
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
                                                                                                                <dt><?= __('Cd') ?></dt>
                                        <dd>
                                            <?= h($location->cd) ?>
                                        </dd>
                                                                                                                                                    <dt><?= __('Center') ?></dt>
                                <dd>
                                    <?= $location->has('center') ? $location->center->name : '' ?>
                                </dd>
                                                                                                                        <dt><?= __('Name') ?></dt>
                                        <dd>
                                            <?= h($location->name) ?>
                                        </dd>
                                                                                                                                    
                                            
                                                                                                                                                            <dt><?= __('Type') ?></dt>
                                <dd>
                                    <?= $this->Number->format($location->type) ?>
                                </dd>
                                                                                                                <dt><?= __('No') ?></dt>
                                <dd>
                                    <?= $this->Number->format($location->no) ?>
                                </dd>
                                                                                                
                                                                                                                                                                                                                <dt><?= __('Deleted') ?></dt>
                                <dd>
                                    <?= h($location->deleted) ?>
                                </dd>
                                                                                                    
                                                                        <dt><?= __('Disable Flg') ?></dt>
                            <dd>
                            <?= $location->disable_flg ? __('Yes') : __('No'); ?>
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
