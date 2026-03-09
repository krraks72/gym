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
                <h6 class="text-black-50"><?= __('Client Invoices') ?></h6>
                <h2 class="text-dark" style="font-weight: 600"><?= __('Invoices') ?></h2>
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
                            class="text-black-50"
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
                            class="txt-secondary"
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
                <h4 class="mb-4">
                    <?= __('Invoices') ?>
                </h4>
                <div class="shadow-sm py-3">
                    <table class="display table table-hover" id="profile-invoices-table">
                        <thead>
                        <tr>
                            <th><?= __('Invoice Nº') ?></th>
                            <th><?= __('Doc. Date') ?></th>
                            <th><?= __('Total') ?></th>
                            <th><?= __('Status') ?></th>
                            <th><?= __('') ?></th>
                        </tr>
                        </thead>
                        <tbody>
                            <?php
                                $status = [
                                    'Cancelled' => 'badge-secondary',
                                    'Paid' => 'badge-success',
                                    'Unpaid' => 'badge-danger',
                                ];
                            ?>
                            <?php foreach($client->invoices as $invoice): ?>
                                <tr>
                                    <td><?= $invoice->invoicenum ?></td>
                                    <td><?= $invoice->date ?></td>
                                    <td>
                                        <?= sprintf(
                                            '%s %s %s',
                                            $invoice->currency->symbol,
                                            $invoice->total,
                                            $invoice->currency->code,
                                        ) ?>
                                    </td>
                                    <td>
                                        <span class="badge <?= $status[$invoice->status] ?>">
                                            <?= $invoice->status ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a
                                            href="<?= \Cake\Routing\Router::url([
                                                '_name' => 'page:view-invoice',
                                                '?' => ['lang'=> $lang],
                                                'id' => $invoice->id,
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
