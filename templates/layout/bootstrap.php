<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" href="/img/favicon-32x32.png">

    <title>青果システム</title>

    <!-- Bootstrap core CSS -->
    <?= $this->Html->css('/bootstrap-4.0.0-beta.2/dist/css/bootstrap') ?>
    <?= $this->Html->css('font-awesome/css/font-awesome.min') ?>
    <!--
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/css/bootstrap.min.css" integrity="sha384-PsH8R72JQ3SOdhVi3uxftmaW6Vc51MKb0q5P2rRUpPvrszuE4W1povHYgTpBfshb" crossorigin="anonymous">
    -->
    <!-- Custom styles for this template -->
<!--    <link href="starter-template.css" rel="stylesheet">-->
    <style>
        body { padding-top: 70px; }
    </style>
    <?php echo $this->fetch('css'); ?>
    <?php echo $this->Html->css('bs4-seika'); ?>
    <script>
        var BASE_URL = "<?= $this->Url->build('/', ['fullBase' => true]) ?>"
    </script>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
    <a class="navbar-brand" href="#"><?= $this->Html->image("logo.png", ['width' => 36]) ?>青果システム</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarsExampleDefault">
        <ul class="navbar-nav ml-auto">
<!--
            <li class="nav-item active"><a class="nav-link" href="<?= $this->url->build('/ichiba/index') ?>">メニュー</a></li>
-->

            <li class="nav-item active"><a class="nav-link" href="#/">メニュー</a></li>
<!--
            <li class="nav-item"><a class="nav-link" href="<?= $this->url->build('/staffs/logout') ?>">ログアウト</a></li>
            <li class="nav-item active">
                <a class="nav-link" href="#">Home <span class="sr-only">(current)</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">Link</a>
            </li>
            <li class="nav-item">
                <a class="nav-link disabled" href="#">Disabled</a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="http://example.com" id="dropdown01" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Dropdown</a>
                <div class="dropdown-menu" aria-labelledby="dropdown01">
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <a class="dropdown-item" href="#">Something else here</a>
                </div>
            </li>
            -->
        </ul>
        <!--
        <form class="form-inline my-2 my-lg-0">
            <input class="form-control mr-sm-2" type="text" placeholder="Search" aria-label="Search">
            <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
        </form>
        -->
    </div>
</nav>

<main role="main" class="container-fluid">

    <?php echo $this->Flash->render(); ?>
    <?php echo $this->Flash->render('auth'); ?>
    <?php echo $this->fetch('content'); ?>

</main><!-- /.container -->

<!-- Bootstrap core JavaScript
================================================== -->
<!-- Placed at the end of the document so the pages load faster -->
<!--
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script>window.jQuery || document.write('<script src="../../../../assets/js/vendor/jquery.min.js"><\/script>')</script>
<script src="../../../../assets/js/vendor/popper.min.js"></script>
<script src="../../../../dist/js/bootstrap.min.js"></script>
-->

<?= $this->Html->script('jquery/jquery.slim.min') ?>
<?= $this->Html->script('/popper.js/dist/umd/popper.min') ?>
<?= $this->Html->script('/bootstrap-4.0.0-beta.2/dist/js/bootstrap.min') ?>
<?php echo $this->fetch('script'); ?>
<?php echo $this->fetch('scriptBottom'); ?>
</body>
</html>
