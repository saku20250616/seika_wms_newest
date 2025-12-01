<?php
/** @var array $loginUser */

use Cake\Core\Configure;

?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo Configure::read('Theme.title'); ?> | <?php echo $this->fetch('title'); ?></title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.7 -->
    <?php echo $this->Html->css('AdminLTE./bower_components/bootstrap/dist/css/bootstrap.min'); ?>
    <!-- Font Awesome -->
    <?php echo $this->Html->css('AdminLTE./bower_components/font-awesome/css/font-awesome.min'); ?>
    <!-- Ionicons -->
    <?php echo $this->Html->css('AdminLTE./bower_components/Ionicons/css/ionicons.min'); ?>
    <!-- Theme style -->
    <?php echo $this->Html->css('AdminLTE.AdminLTE.min'); ?>
    <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
    <?php echo $this->Html->css('AdminLTE.skins/skin-' . Configure::read('Theme.skin') . '.min'); ?>

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- Google Font -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

    <?php echo $this->Html->css('adminlte-override'); ?>
    <?php echo $this->fetch('css'); ?>

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <script>
      var BASE_URL = "<?= $this->Url->build('/', ['fullBase' => true]) ?>"
    </script>
</head>
<body class="hold-transition skin-blue fixed sidebar-collapse print-page">
<!-- Site wrapper -->
<div id="main" class="wrapper">
    <header id="header" class="main-header">
        <!-- Logo -->
        <a href="<?php echo $this->Url->build('/top/index'); ?>" class="logo">
            <!-- mini logo for sidebar mini 50x50 pixels -->
            <span class="logo-mini"><?= $this->Html->image("logo.png", ['width' => 36]) ?><?php echo Configure::read('Theme.logo.mini'); ?></span>
            <!-- logo for regular state and mobile devices -->
            <span class="logo-lg"><?= $this->Html->image("logo.png", ['width' => 36]) ?><?php echo Configure::read('Theme.logo.large') ?></span>
        </a>
        <!-- Header Navbar: style can be found in header.less -->
        <?php
        //echo $this->element('nav-top')
        echo $this->element('NavTop/nav-top-' . $loginUser['staff_kbn']);
        ?>
    </header>

    <!-- Left side column. contains the sidebar -->
    <?php //echo $this->element('aside-main-sidebar'); ?>

    <!-- =============================================== -->

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">

        <?php echo $this->Flash->render(); ?>
        <?php //echo $this->Flash->render('auth'); ?>
        <?php echo $this->fetch('content'); ?>

    </div>
    <!-- /.content-wrapper -->

    <?php //echo $this->element('footer'); ?>

    <!-- Control Sidebar -->
    <?php //echo $this->element('aside-control-sidebar'); ?>

    <!-- /.control-sidebar -->
    <!-- Add the sidebar's background. This div must be placed
        immediately after the control sidebar -->
    <div class="control-sidebar-bg"></div>

    <?php
    // 画面全体に追加で表示するための領域
    echo $this->fetch('append-bottom'); ?>

    <loading-spinner></loading-spinner>
</div>
<!-- ./wrapper -->
<script type="text/javascript">
  var AdminLTEOptions = {
    sidebarExpandOnHover: true,
    enableBoxRefresh: true,
    enableBSToppltip: true,
    colors: {
      lightBlue: '#3c8dbc',
      blue: '#4169e1'
    },
    navbarMenuSlimscroll: true
  }
</script>
<!-- jQuery 3 -->
<?php echo $this->Html->script('AdminLTE./bower_components/jquery/dist/jquery.min'); ?>
<!-- Bootstrap 3.3.7 -->
<?php echo $this->Html->script('AdminLTE./bower_components/bootstrap/dist/js/bootstrap.min'); ?>
<!-- AdminLTE App -->
<?php echo $this->Html->script('AdminLTE.adminlte.min'); ?>
<!-- Slimscroll -->
<?php echo $this->Html->script('AdminLTE./bower_components/jquery-slimscroll/jquery.slimscroll.min'); ?>
<!-- FastClick -->
<?php echo $this->Html->script('AdminLTE./bower_components/fastclick/lib/fastclick'); ?>

<?php echo $this->fetch('script'); ?>

<?php echo $this->fetch('scriptBottom'); ?>

<script type="text/javascript">
  $(document).ready(function () {
    $('.navbar .menu').slimscroll({
      height: '200px',
      alwaysVisible: false,
      size: '3px'
    }).css('width', '100%')

    var a = $('a[href="<?php echo $this->Url->build() ?>"]')
    if (!a.parent().hasClass('treeview') && !a.parent().parent().hasClass('pagination')) {
      a.parent().addClass('active').parents('.treeview').addClass('active')
    }
  })
</script>
</body>
</html>
