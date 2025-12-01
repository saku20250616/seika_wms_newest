<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- Sidebar user panel -->
        <?php echo $this->element('aside/user-panel'); ?>

        <!-- search form -->
        <?php echo $this->element('aside/form'); ?>
        <!-- /.search form -->

        <!-- sidebar menu: : style can be found in sidebar.less -->
        <?php
            if ($this->fetch('sidebar-menu')):
                echo $this->fetch('sidebar-menu');
            else:
                echo $this->element('aside/sidebar-menu');
            endif;
        ?>
    </section>
    <!-- /.sidebar -->
</aside>

