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
                <h4 class="mb-4"><?= __('Classes and Subscriptions') ?></h4>
                <p class="fs-8 text-black-50">
                    The prices shown in the service table are the prices for each class and subscription plan.
                    These prices do not include any discounts that may exist at the time of order generation.
                </p>
                <div class="shadow-sm py-3 table-responsive">
                    <table class="display table table-hover" id="profile-services-table">
                        <thead>
                        <tr>
                            <th>Product/Service</th>
                            <th>Price</th>
                            <th>Next Due Date</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $status = [
                            'Terminated' => 'badge-secondary',
                            'Active' => 'badge-success',
                            'Pending' => 'badge-danger',
                        ];
                        ?>
                        <?php foreach($client->course_enrollments as $inscription): ?>
                            <tr>
                                <td>
                                    <?= sprintf(
                                        '%s - %s',
                                        __('Class'),
                                        $inscription->course->name,
                                    )?>
                                </td>
                                <td>
                                    <?= sprintf(
                                        '%s %.2f %s',
                                        $inscription->order->currency->symbol,
                                        $inscription->course->total * $inscription->order->currency->exchange_rate,
                                        $inscription->order->currency->code,
                                    ) ?>
                                </td>
                                <td><?= $inscription->course->end_date ?></td>
                                <td>
                                    <span class="badge <?= $status[$inscription->status] ?>">
                                        <?= $inscription->status ?>
                                    </span>
                                </td>
                                <td>
                                    <a
                                        href="<?= \Cake\Routing\Router::url([
                                            '_name' => 'page:profile-service-class',
                                            '?' => ['lang'=> $lang],
                                            'id' => $inscription->id,
                                        ]) ?>"
                                    >
                                        <i class="fa fa-eye txt-secondary"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php foreach($client->subscriptions as $subscription): ?>
                            <tr>
                                <td>
                                    <?= sprintf(
                                        '%s - %s',
                                        __('Plan'),
                                        $subscription->plan_billing_cycle->plan->name,
                                    )?>
                                </td>
                                <td>
                                    <?= sprintf(
                                        '%s %s %s',
                                        $subscription->order->currency->symbol,
                                        $subscription->plan_billing_cycle->price,
                                        $subscription->order->currency->code,
                                    ) ?>
                                </td>
                                <td><?= $subscription->next_due_date ?></td>
                                <td>
                                    <span class="badge <?= $status[$subscription->status] ?>">
                                        <?= $subscription->status ?>
                                    </span>
                                </td>
                                <td>
                                    <a
                                        href="<?= \Cake\Routing\Router::url([
                                            '_name' => 'page:profile-service-plan',
                                            '?' => ['lang'=> $lang],
                                            'id' => $subscription->id,
                                        ]) ?>"
                                    >
                                        <i class="fa fa-eye txt-secondary"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
