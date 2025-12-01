<section class="content-header">
  <h1>
    <?php echo __('Vendor'); ?>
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
                                            <?= h($vendor->name) ?>
                                        </dd>
                                                                                                                                                            <dt><?= __('Zip') ?></dt>
                                        <dd>
                                            <?= h($vendor->zip) ?>
                                        </dd>
                                                                                                                                                            <dt><?= __('Address1') ?></dt>
                                        <dd>
                                            <?= h($vendor->address1) ?>
                                        </dd>
                                                                                                                                                            <dt><?= __('Address2') ?></dt>
                                        <dd>
                                            <?= h($vendor->address2) ?>
                                        </dd>
                                                                                                                                                            <dt><?= __('Tel') ?></dt>
                                        <dd>
                                            <?= h($vendor->tel) ?>
                                        </dd>
                                                                                                                                                            <dt><?= __('Fax') ?></dt>
                                        <dd>
                                            <?= h($vendor->fax) ?>
                                        </dd>
                                                                                                                                                            <dt><?= __('Email') ?></dt>
                                        <dd>
                                            <?= h($vendor->email) ?>
                                        </dd>
                                                                                                                                    
                                            
                                                                                                                                            
                                                                                                                                                                                                                <dt><?= __('Deleted') ?></dt>
                                <dd>
                                    <?= h($vendor->deleted) ?>
                                </dd>
                                                                                                    
                                                                        <dt><?= __('Disable Flg') ?></dt>
                            <dd>
                            <?= $vendor->disable_flg ? __('Yes') : __('No'); ?>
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
