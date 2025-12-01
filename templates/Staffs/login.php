<?php
$this->assign('title', 'ログイン');
//$this->layout = 'AdminLTE.login';
$this->layout = 'Extend/login';
?>

<form action="<?php echo $this->Url->build(array('controller' => 'staffs', 'action' => 'login')); ?>" method="post">
    <div class="form-group has-feedback">
        <input type="text" class="form-control" placeholder="ユーザーID" name="username">
        <span class="glyphicon glyphicon-user form-control-feedback"></span>
    </div>
    <div class="form-group has-feedback">
        <input type="password" class="form-control" placeholder="パスワード" name="password">
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
    </div>
    <div class="row">
        <div class="col-xs-4 col-xs-offset-8">
            <button type="submit" class="btn btn-primary btn-block btn-flat">ログイン</button>
        </div>
        <!-- /.col -->
    </div>
</form>
