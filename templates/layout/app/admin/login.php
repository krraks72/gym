<!-- in /templates/layout/app/admin/login.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Sign In</title>
    <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
    <link rel="icon" href="<?= \Cake\Routing\Router::url('../external/azzara/img/icon.ico') ?>" type="image/x-icon"/>

    <!-- Fonts and icons -->
    <?= $this->Html->script('../external/azzara/js/plugin/webfont/webfont.min.js') ?>
    <script>
        WebFont.load({
            google: {"families":["Open+Sans:300,400,600,700"]},
            custom: {"families": ["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands"], urls: ['<?= \Cake\Routing\Router::url('../external/azzara/css/fonts.css') ?>']},
            active: function() {
                sessionStorage.fonts = true;
            }
        });
    </script>

    <!-- CSS Files -->
    <?= $this->Html->css("../external/azzara/css/bootstrap.min.css") ?>
    <?= $this->Html->css("../external/azzara/css/azzara.min.css") ?>
</head>
<body class="login">
<div class="wrapper wrapper-login">
    <div class="position-absolute" style="right: 2rem; top:2rem; font-size: 1rem">
        <a href="<?= \Cake\Routing\Router::url('?lang=en') ?>" class="text-secondary text-decoration-none">en</a> |
        <a href="<?= \Cake\Routing\Router::url('?lang=es') ?>" class="text-secondary text-decoration-none">es</a>
    </div>
    <div class="container container-login animated fadeIn">
        <h3 class="text-center"><?= __('Sign In') ?></h3>
        <?= $this->Flash->render() ?>
        <?= $this->Form->create(
            null,
            [
                'class' => 'login-form',
                'url' => \Cake\Routing\Router::url(['_name' => 'admin:login'])
            ]
        ) ?>
            <div class="form-group">
                <label for="username" class="placeholder"><b><?= __('Email') ?></b></label>
                <?= $this->Form->control('email', [
                    'templates' => ['inputContainer' => '{{content}}'],
                    'class' => 'form-control',
                    'required' => true,
                    'label' => false,
                    'type' => 'email',
                ]) ?>
            </div>
            <div class="form-group">
                <label for="password" class="placeholder"><b><?= __('Password') ?></b></label>
                <a href="#" class="link float-right text-secondary"><?= __('Forgot Password?') ?></a>
                <div class="position-relative">
                    <?= $this->Form->control('password', [
                        'templates' => ['inputContainer' => '{{content}}'],
                        'class' => 'form-control',
                        'required' => true,
                        'label' => false,
                        'type' => 'password',
                    ]) ?>
                    <div class="show-password">
                        <i class="flaticon-interface"></i>
                    </div>
                </div>
            </div>
            <div class="form-group form-action-d-flex mb-3">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="rememberme">
                    <label class="custom-control-label m-0" for="rememberme"><?= __('Remember me') ?></label>
                </div>
                <button type="submit" class="btn btn-secondary col-md-5 float-right mt-3 mt-sm-0 fw-bold"><?= __('Sign In') ?></button>
            </div>
        <?= $this->Form->end() ?>
    </div>
</div>
<?= $this->Html->script('../external/azzara/js/core/jquery.3.2.1.min.js') ?>
<?= $this->Html->script('../external/azzara/js/core/popper.min.js') ?>
<?= $this->Html->script('../external/azzara/js/core/bootstrap.min.js') ?>
<?= $this->Html->script('../external/azzara/js/show-password.js') ?>
</body>
</html>
