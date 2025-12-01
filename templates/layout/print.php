<?php
/** @var array $loginUser */

use Cake\Core\Configure;

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo $this->fetch('title'); ?></title>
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
    <script>
      var BASE_URL = "<?php echo $this->Url->build('/', ['fullBase' => true]) ?>"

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

    <!-- Google Font -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

    <?php echo $this->Html->css('adminlte-override'); ?>
    <?php echo $this->fetch('css'); ?>
</head>
<body class="hold-transition skin-blue fixed sidebar-collapse print-page">

<?php echo $this->fetch('content'); ?>

<?php echo $this->fetch('scriptBottom'); ?>
</body>
</html>
