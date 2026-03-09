<!-- in /templates/app/web/cart_confirm.php -->

<?php
    $this->layout = 'app/customer/web';
    $this->assign('csrfToken', $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')));
?>

<?php $this->start('script') ?>
    <?= $this->Html->script('../external/azzara/js/plugin/datatables/datatables.min.js') ?>
    <?= $this->Html->script("pageinfo.js") ?>
    <?= $this->Html->script("web.js") ?>
<?php $this->end('script') ?>

<?php $this->assign('headerBackgroundColor', '#111111')  ?>

<section class="cart-section cart-page spad">
    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-12 mb-4">
                <h6 class="text-black-50"><?= __('Client Services') ?></h6>
                <h2 class="text-dark" style="font-weight: 600"><?= __('Services') ?></h2>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-3 py-4">
                <h6 class="text-dark mb-3"><?= __('Your Profile') ?></h6>
                <ul class="list-group-flush">
                    <li class="list-group-item border-0 px-0 py-2 fs-9">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:profile',
                                '?' => ['lang'=> $lang],
                            ]) ?>"
                            class="text-black-50"
                        >
                            <i class="fa fa-user" aria-hidden="true" style="width: 18px"></i>
                            <?= __('Your Profile') ?>
                        </a>
                    </li>
                    <li class="list-group-item border-0 px-0 py-2 fs-9">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:profile-services',
                                '?' => ['lang'=> $lang],
                            ]) ?>"
                            class="txt-secondary"
                        >
                            <i class="fa fa-th-large" aria-hidden="true" style="width: 18px"></i>
                            <?= __('Services') ?>
                        </a>
                    </li>
                    <li class="list-group-item border-0 px-0 py-2 fs-9">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:profile-invoices',
                                '?' => ['lang'=> $lang],
                            ]) ?>"
                            class="text-black-50"
                        >
                            <i class="fa fa-th-large" aria-hidden="true" style="width: 18px"></i>
                            <?= __('Invoices') ?>
                        </a>
                    </li>
                    <li class="list-group-item border-0 px-0 py-2 fs-9">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:profile-password',
                                '?' => ['lang'=> $lang],
                            ]) ?>"
                            class="text-black-50"
                        >
                            <i class="fa fa-key" aria-hidden="true" style="width: 18px"></i>
                            <?= __('Change Password') ?>
                        </a>
                    </li>
                    <li class="list-group-item border-0 px-0 py-2 fs-9">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:logout',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                            class="text-black-50"
                        >
                            <i class="fa fa-sign-out" aria-hidden="true" style="width: 18px"></i>
                            <?= __('Logout') ?>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-lg-9 py-4">
                <div class="row mb-4">
                    <div class="col-lg-6">
                        <div
                            class="shadow-sm h-100"
                            style="background: rgb(246,120,49);
background: linear-gradient(180deg, rgba(246,120,49,1) 60%, rgba(251,175,133,1) 100%);"
                        >
                            <div class="product-icon p-4 h-100 d-flex flex-column justify-content-center">
                                <div class="text-center mb-4">
                                    <i class="fa fa-cube text-white" style="font-size: 5rem !important;"></i>
                                </div>
                                <div class="text-white font-weight-bold fs-11 text-center">
                                    <?= __('Class') ?> -
                                    <?= $client->inscription->course->name ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="shadow-sm">
                            <div class="product-info p-4">
                                <?php
                                    $status = [
                                        'Pending' => 'text-danger',
                                        'Active' => 'text-success',
                                        'Terminated' => 'text-secondary',
                                    ];
                                ?>
                                <ul>
                                    <li class="d-flex flex-column mb-2">
                                        <span><?= __('Status') ?></span>
                                        <span class="<?= $status[$client->inscription->status] ?>">
                                            <i class="fa fa-circle fs-6"></i>
                                            <?= $client->inscription->status ?>
                                        </span>
                                    </li>
                                    <li class="d-flex flex-column mb-2">
                                        <span><?= __('Register Date') ?></span>
                                        <span class="text-black-50">
                                            <?= $client->inscription->registerdate ?? '-' ?>
                                        </span>
                                    </li>
                                    <li class="d-flex flex-column mb-2">
                                        <span><?= __('Price') ?></span>
                                        <span class="text-black-50">
                                            <?= sprintf(
                                                '%s %.2f %s',
                                                $client->inscription->order->currency->symbol,
                                                $client->inscription->course->total * $client->inscription->order->currency->exchange_rate,
                                                $client->inscription->order->currency->code,
                                            ) ?>
                                        </span>
                                    </li>
                                    <li class="d-flex flex-column mb-2">
                                        <span><?= __('Next Due Date') ?></span>
                                        <span class="text-black-50">
                                            <?= $client->inscription->course->end_date ?>
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-lg-12">
                        <h4 class="text-dark mb-4">Class Description</h4>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ad autem blanditiis corporis culpa cum dolorum eum fugit, hic incidunt ipsa ipsum minima molestiae molestias nesciunt nisi nostrum tempore tenetur ut.</p>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ad autem blanditiis corporis culpa cum dolorum eum fugit, hic incidunt ipsa ipsum minima molestiae molestias nesciunt nisi nostrum tempore tenetur ut.</p>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ad autem blanditiis corporis culpa cum dolorum eum fugit, hic incidunt ipsa ipsum minima molestiae molestias nesciunt nisi nostrum tempore tenetur ut.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
