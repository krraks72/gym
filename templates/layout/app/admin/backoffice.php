<!-- in /templates/layout/app/backoffice.php -->

<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
    <?= $this->fetch('csrfToken') ?>
    <title>Gym Backoffice</title>
    <link rel="icon" href="<?= \Cake\Routing\Router::url('../external/azzara/img/icon.ico') ?>" type="image/x-icon"/>

    <!-- Fonts and icons -->
    <?= $this->Html->script('../external/azzara/js/plugin/webfont/webfont.min.js') ?>
    <script>
        WebFont.load({
            google: {"families":["Open+Sans:300,400,600,700"]},
            custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands"], urls: ['<?= \Cake\Routing\Router::url('../external/azzara/css/fonts.css') ?>']},
            active: function() {
                sessionStorage.fonts = true;
            }
        });
    </script>

    <!-- CSS Files -->
    <?= $this->Html->css('../external/azzara/css/bootstrap.min.css') ?>
    <?= $this->Html->css('../external/azzara/css/azzara.css') ?>
    <?= $this->fetch('css') ?>

</head>
<body data-background-color="bg3">
<div class="wrapper">
    <!--
        Tip 1: You can change the background color of the main header using: data-background-color="blue | purple | light-blue | green | orange | red"
    -->
    <div class="main-header" data-background-color="purple">

        <!-- Logo Header -->
        <div class="logo-header">
            <a
                href="<?= \Cake\Routing\Router::url([
                    '_name' => 'admin:dashboard',
                    '?' => ['lang' => $lang],
                ]) ?>"
                class="logo"
            >
                <?= $this->Html->image(
                    '../external/azzara/img/logoazzara.svg',
                    ['class' => 'navbar-brand']
                ) ?>
            </a>
            <button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon">
						<i class="fa fa-bars"></i>
					</span>
            </button>
            <button class="topbar-toggler more"><i class="fa fa-ellipsis-v"></i></button>
            <div class="navbar-minimize">
                <button class="btn btn-minimize btn-rounded">
                    <i class="fa fa-bars"></i>
                </button>
            </div>
        </div>
        <!-- End Logo Header -->

        <!-- Navbar Header -->
        <nav class="navbar navbar-header navbar-expand-lg">
            <div class="container-fluid">
                <ul class="navbar-nav topbar-nav ml-md-auto align-items-center">

                    <li class="nav-item dropdown hidden-caret">
                        <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fa fa-globe"></i>
                        </a>
                        <ul class="dropdown-menu notif-box animated fadeIn">
                            <li>
                                <div class="dropdown-title"><?= __('Choose Language') ?></div>
                            </li>
                            <li>
                                <div class="notif-scroll scrollbar-outer">
                                    <div class="notif-center">
                                        <a href="<?= \Cake\Routing\Router::url( ['?' => ['lang' => 'es']]) ?>" class="px-4 align-items-center">
                                            <?= $this->Html->image('../external/azzara/img/flags/es.png', ['style' => 'width:25px;height:17px;margin-right:10px;']) ?>
                                            <div class="notif-content">
                                                <span class="block">
                                                    <?= __('Spanish') ?>
                                                </span>
                                            </div>
                                        </a>
                                        <a href="<?= \Cake\Routing\Router::url( ['?' => ['lang' => 'en']]) ?>" class="px-4 align-items-center">
                                            <?= $this->Html->image('../external/azzara/img/flags/us.png', ['style' => 'width:25px;height:17px;margin-right:10px;']) ?>
                                            <div class="notif-content">
                                                <span class="block">
                                                    <?= __('English') ?>
                                                </span>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown hidden-caret">
                        <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fa fa-bell"></i>
                            <span class="notification">4</span>
                        </a>
                        <ul class="dropdown-menu notif-box animated fadeIn">
                            <li>
                                <div class="dropdown-title">You have 4 new notification</div>
                            </li>
                            <li>
                                <div class="notif-scroll scrollbar-outer">
                                    <div class="notif-center">
                                        <a href="#">
                                            <div class="notif-icon notif-primary"> <i class="fa fa-user-plus"></i> </div>
                                            <div class="notif-content">
													<span class="block">
														New user registered
													</span>
                                                <span class="time">5 minutes ago</span>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <a class="see-all" href="javascript:void(0);">See all notifications<i class="fa fa-angle-right"></i> </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown hidden-caret">
                        <a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#" aria-expanded="false">
                            <div class="avatar-sm">
                                <div class="avatar-img rounded-circle d-flex justify-content-center align-items-center" style="background-color: #fdf6ea">
                                    <div class="font-weight-bold" style="color: #716aca; font-size: 18px;">
                                        <?= strtoupper($admin->firstname[0]) ?>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-user animated fadeIn">
                            <li>
                                <div class="user-box">
                                    <div class="avatar-lg">
                                        <div class="avatar-img rounded d-flex justify-content-center align-items-center" style="background-color: #fdf6ea">
                                            <div class="font-weight-bold" style="color: #716aca; font-size: 24px;">
                                                <?= strtoupper($admin->firstname[0]) ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="u-text">
                                        <h4>
                                            <?= $admin->firstname . ' ' . $admin->lastname ?>
                                        </h4>
                                        <p class="text-muted">
                                            <?= $admin->email ?>
                                        </p>
<!--                                        <a href="#" class="btn btn-rounded btn-danger btn-sm">--><?php //= __('View Profile') ?><!--</a>-->
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="dropdown-divider"></div>
                                <a
                                    href="<?= \Cake\Routing\Router::url([
                                        '_name' => 'admin:users:profile',
                                        '?' => ['lang' => $lang]
                                    ]) ?>"
                                    class="dropdown-item"
                                >
                                    <?= __('My Profile') ?>
                                </a>
<!--                                <a class="dropdown-item" href="#">--><?php //= __('Setting Account') ?><!--</a>-->
                                <div class="dropdown-divider"></div>
                                <a
                                    href="<?= \Cake\Routing\Router::url([
                                        '_name' => 'admin:logout',
                                        '?' => ['lang' => $lang],
                                    ]) ?>"
                                    class="dropdown-item"
                                >
                                    <?= __('Logout') ?>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
        <!-- End Navbar -->
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-background"></div>
        <div class="sidebar-wrapper scrollbar-inner">
            <div class="sidebar-content">
                <ul class="nav">
                    <li class="nav-item active">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'admin:dashboard',
                                '?' => ['lang' => $lang],
                            ]) ?>"
                        >
                            <i class="fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <!--  Users -->
                    <li class="nav-section">
							<span class="sidebar-mini-icon">
								<i class="fa fa-ellipsis-h"></i>
							</span>
                        <h4 class="text-section"><?= __('Users') ?></h4>
                    </li>
                    <li class="nav-item">
                        <a data-toggle="collapse" href="#users">
                            <i class="fas fa-users"></i>
                            <p><?= __('Users') ?></p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="users">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="<?= \Cake\Routing\Router::url(['_name' => 'admin:users', '?' => ['lang' => $lang]]) ?>">
                                        <span class="sub-item"><?= __('Users') ?></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= \Cake\Routing\Router::url(['_name' => 'admin:users:add', '?' => ['lang' => $lang]]) ?>">
                                        <span class="sub-item"><?= __('Create user') ?></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= \Cake\Routing\Router::url(['_name' => 'admin:roles', '?' => ['lang' => $lang]]) ?>">
                                        <span class="sub-item"><?= __('Roles') ?></span>
                                    </a>
                                </li>
                                <li>
                                    <a
                                        href="<?= \Cake\Routing\Router::url([
                                            '_name' => 'admin:documentTypes',
                                            '?' => ['lang' => $lang]]
                                        ) ?>"
                                    >
                                        <span class="sub-item">
                                            <?= __('Document Types') ?>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a data-toggle="collapse" href="#trainers">
                            <i class="fas fa-walking"></i>
                            <p><?= __('Trainers') ?></p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="trainers">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="<?= \Cake\Routing\Router::url(['_name' => 'admin:trainers', '?' => ['lang' => $lang]]) ?>">
                                        <span class="sub-item"><?= __('Trainers') ?></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= \Cake\Routing\Router::url(['_name' => 'admin:trainers:add', '?' => ['lang' => $lang]]) ?>">
                                        <span class="sub-item"><?= __('Create Trainer') ?></span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a data-toggle="collapse" href="#clients">
                            <i class="fas fa-user-friends"></i>
                            <p><?= __('Clients') ?></p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="clients">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="<?= \Cake\Routing\Router::url(['_name' => 'admin:clients', '?' => ['lang' => $lang]]) ?>">
                                        <span class="sub-item"><?= __('Clients') ?></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= \Cake\Routing\Router::url(['_name' => 'admin:clients:add', '?' => ['lang' => $lang]]) ?>">
                                        <span class="sub-item"><?= __('Create client') ?></span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <!-- End Users -->

                    <!-- Products -->
                    <li class="nav-section">
							<span class="sidebar-mini-icon">
								<i class="fa fa-ellipsis-h"></i>
							</span>
                        <h4 class="text-section"><?= __('Products') ?></h4>
                    </li>
                    <!-- Cursos -->
                    <li class="nav-item">
                        <a data-toggle="collapse" href="#classes">
                            <i class="fas fa-shapes"></i>
                            <p><?= __('Classes') ?></p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="classes">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a
                                        href="<?= \Cake\Routing\Router::url([
                                                '_name' => 'admin:classes',
                                                '?' => ['lang' => $lang]]
                                        ) ?>"
                                    >
                                        <span class="sub-item"><?= __('Classes') ?></span>
                                    </a>
                                </li>
                                <li>
                                    <a
                                        href="<?= \Cake\Routing\Router::url([
                                            '_name' => 'admin:classes:add',
                                            '?' => ['lang' => $lang]
                                        ]) ?>"
                                    >
                                        <span class="sub-item"><?= __('Create class') ?></span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <!-- plans -->
                    <li class="nav-item">
                        <a data-toggle="collapse" href="#plans">
                            <i class="fas fa-clipboard-list"></i>
                            <p><?= __('Plans') ?></p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="plans">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a
                                        href="<?= \Cake\Routing\Router::url([
                                                '_name' => 'admin:plans',
                                                '?' => ['lang' => $lang]]
                                        ) ?>"
                                    >
                                        <span class="sub-item"><?= __('Plans') ?></span>
                                    </a>
                                </li>
                                <li>
                                    <a
                                        href="<?= \Cake\Routing\Router::url([
                                            '_name' => 'admin:plans:add',
                                            '?' => ['lang' => $lang]
                                        ]) ?>"
                                    >
                                        <span class="sub-item"><?= __('Create plan') ?></span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <!-- Management -->
                    <li class="nav-section">
							<span class="sidebar-mini-icon">
								<i class="fa fa-ellipsis-h"></i>
							</span>
                        <h4 class="text-section"><?= __('Management') ?></h4>
                    </li>
                    <!-- orders -->
                    <li class="nav-item">
                        <a data-toggle="collapse" href="#orders">
                            <i class="fas fa-shopping-cart"></i>
                            <p><?= __('Orders') ?></p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="orders">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a
                                        href="<?= \Cake\Routing\Router::url([
                                                '_name' => 'admin:orders',
                                                '?' => ['lang' => $lang]]
                                        ) ?>"
                                    >
                                        <span class="sub-item"><?= __('Orders') ?></span>
                                    </a>
                                </li>
                                <li>
                                    <a
                                        href="<?= \Cake\Routing\Router::url([
                                                '_name' => 'admin:orders:add',
                                                '?' => ['lang' => $lang]]
                                        ) ?>"
                                    >
                                        <span class="sub-item"><?= __('Create Order') ?></span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <!-- inscripcions -->
                    <li class="nav-item">
                        <a data-toggle="collapse" href="#inscriptions">
                            <i class="fas fa-list-alt"></i>
                            <p><?= __('Inscriptions') ?></p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="inscriptions">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="<?= \Cake\Routing\Router::url(['_name' => 'admin:inscriptions', '?' => ['lang' => $lang]]) ?>">
                                        <span class="sub-item"><?= __('Inscriptions') ?></span>
                                    </a>
                                </li>
                                <!--                                <li>-->
                                <!--                                    <a href="#">-->
                                <!--                                        <span class="sub-item">--><?php //= __('Crear nueva inscription') ?><!--</span>-->
                                <!--                                    </a>-->
                                <!--                                </li>-->
                            </ul>
                        </div>
                    </li>

                    <!-- subscriptions -->
                    <li class="nav-item">
                        <a data-toggle="collapse" href="#subscriptions">
                            <i class="fas fa-gem"></i>
                            <p><?= __('Subscriptions') ?></p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="subscriptions">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="<?= \Cake\Routing\Router::url(['_name' => 'admin:subscriptions', '?' => ['lang' => $lang]]) ?>">
                                        <span class="sub-item"><?= __('Subscriptions') ?></span>
                                    </a>
                                </li>
<!--                                <li>-->
<!--                                    <a href="#">-->
<!--                                        <span class="sub-item">--><?php //= __('Crear nueva suscripción') ?><!--</span>-->
<!--                                    </a>-->
<!--                                </li>-->
                            </ul>
                        </div>
                    </li>

                    <!-- Reports -->
                    <li class="nav-section">
							<span class="sidebar-mini-icon">
								<i class="fa fa-ellipsis-h"></i>
							</span>
                        <h4 class="text-section"><?= __('Billing') ?></h4>
                    </li>

                    <!-- invoices -->
                    <li class="nav-item">
                        <a data-toggle="collapse" href="#invoices">
                            <i class="fas fa-receipt"></i>
                            <p><?= __('Invoices') ?></p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="invoices">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a
                                        href="<?= \Cake\Routing\Router::url([
                                            '_name' => 'admin:invoices',
                                            '?' => [
                                                'lang' => $lang
                                            ]
                                        ]) ?>"
                                    >
                                        <span class="sub-item"><?= __('Invoices') ?></span>
                                    </a>
                                </li>
<!--                                <li>-->
<!--                                    <a href="#">-->
<!--                                        <span class="sub-item">--><?php //= __('Crear nueva factura') ?><!--</span>-->
<!--                                    </a>-->
<!--                                </li>-->
                            </ul>
                        </div>
                    </li>
                    <!-- End Management -->

                    <!-- Reports -->
<!--                    <li class="nav-section">-->
<!--							<span class="sidebar-mini-icon">-->
<!--								<i class="fa fa-ellipsis-h"></i>-->
<!--							</span>-->
<!--                        <h4 class="text-section">--><?php //= __('Reportes') ?><!--</h4>-->
<!--                    </li>-->

                    <!-- reports -->
<!--                    <li class="nav-item">-->
<!--                        <a data-toggle="collapse" href="#reports">-->
<!--                            <i class="far fa-chart-bar"></i>-->
<!--                            <p>--><?php //= __('Reportes') ?><!--</p>-->
<!--                            <span class="caret"></span>-->
<!--                        </a>-->
<!--                        <div class="collapse" id="reports">-->
<!--                            <ul class="nav nav-collapse">-->
<!--                                <li>-->
<!--                                    <a href="#">-->
<!--                                        <span class="sub-item">--><?php //= __('Usuarios') ?><!--</span>-->
<!--                                    </a>-->
<!--                                </li>-->
<!--                                <li>-->
<!--                                    <a href="#">-->
<!--                                        <span class="sub-item">--><?php //= __('Entrenadores') ?><!--</span>-->
<!--                                    </a>-->
<!--                                </li>-->
<!--                                <li>-->
<!--                                    <a href="#">-->
<!--                                        <span class="sub-item">--><?php //= __('Clientes') ?><!--</span>-->
<!--                                    </a>-->
<!--                                </li>-->
<!--                                <li>-->
<!--                                    <a href="#">-->
<!--                                        <span class="sub-item">--><?php //= __('Suscripciones') ?><!--</span>-->
<!--                                    </a>-->
<!--                                </li>-->
<!--                            </ul>-->
<!--                        </div>-->
<!--                    </li>-->
                    <!-- End Reports -->

                    <!-- System Settings -->
                    <li class="nav-section">
							<span class="sidebar-mini-icon">
								<i class="fa fa-ellipsis-h"></i>
							</span>
                        <h4 class="text-section"><?= __('Settings') ?></h4>
                    </li>
                    <!-- payment -->
                    <li class="nav-item">
                        <a data-toggle="collapse" href="#payment">
                            <i class="fas fa-dollar-sign"></i>
                            <p>
                                <?= __('Payments') ?>
                            </p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="payment">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a
                                        href="<?= \Cake\Routing\Router::url([
                                            '_name' => 'admin:taxes',
                                            '?' => ['lang' => $lang]
                                        ]) ?>"
                                    >
                                        <span class="sub-item">
                                            <?= __('Taxes') ?>
                                        </span>
                                    </a>
                                </li>
                                <li>
                                    <a
                                        href="<?= \Cake\Routing\Router::url([
                                            '_name' => 'admin:currencies',
                                            '?' => ['lang' => $lang]
                                        ]) ?>"
                                    >
                                        <span class="sub-item">
                                            <?= __('Currencies') ?>
                                        </span>
                                    </a>
                                </li>
<!--                                <li>-->
<!--                                    <a href="#">-->
<!--                                        <span class="sub-item">-->
<!--                                            --><?php //= __('Pasarela de pagos') ?>
<!--                                        </span>-->
<!--                                    </a>-->
<!--                                </li>-->
<!--                                <li>-->
<!--                                    <a href="#">-->
<!--                                        <span class="sub-item">-->
<!--                                            --><?php //= __('Promociones') ?>
<!--                                        </span>-->
<!--                                    </a>-->
<!--                                </li>-->
                            </ul>
                        </div>
                    </li>
                    <!-- End System Settings -->
                </ul>
            </div>
        </div>
    </div>
    <!-- End Sidebar -->

    <div class="main-panel">

        <!--app-content open-->
        <?= $this->fetch('content') ?>
        <!--app-content close-->

    </div>

</div>
<!-- </div> -->
<!--   Core JS Files   -->
<?= $this->Html->script('../external/azzara/js/core/jquery.3.2.1.min.js') ?>
<?= $this->Html->script('../external/azzara/js/core/popper.min.js') ?>
<?= $this->Html->script('../external/azzara/js/core/bootstrap.min.js') ?>

<!-- jQuery UI -->
<?= $this->Html->script('../external/azzara/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js') ?>
<?= $this->Html->script('../external/azzara/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js') ?>

<!-- jQuery Scrollbar -->
<?= $this->Html->script('../external/azzara/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') ?>

<!-- Azzara JS -->
<?= $this->Html->script('../external/azzara/js/ready.js') ?>

<!-- added -->
<?= $this->fetch('script') ?>

</body>
</html>
