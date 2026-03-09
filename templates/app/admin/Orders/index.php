<!-- in /templates/app/backoffice/Orders/index.php -->

<?php
    $this->layout = 'app/admin/backoffice';
    $this->assign('csrfToken', $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')));
?>

<?php $this->start('css') ?>
    <?= $this->Html->css('sweetalert2/wordpress-admin-theme.css') ?>
<?php $this->end('css') ?>

<?php $this->start('script') ?>
    <?= $this->Html->script('plugins/axios/axios.min.js') ?>
    <?= $this->Html->script('plugins/sweetalert2/sweetalert2.min.js') ?>
    <?= $this->Html->script('../external/azzara/js/plugin/datatables/datatables.min.js') ?>
    <?= $this->Html->script('modals.js') ?>
    <?= $this->Html->script('pageinfo.js') ?>
    <?= $this->Html->script('admin-orders.js') ?>
<?php $this->end('script') ?>

<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title"><?= __('Orders') ?></h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a
                        href="<?= \Cake\Routing\Router::url([
                            '_name' => 'admin:dashboard',
                            '?' => ['lang' => $lang]
                        ]) ?>"
                    >
                        <i class="flaticon-home"></i>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a
                        href="<?= \Cake\Routing\Router::url([
                            '_name' => 'admin:orders',
                            '?' => ['lang' => $lang]
                        ]) ?>"
                    >
                        <?= __('Orders') ?>
                    </a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title"><?= __('Orders Table') ?></h4>
                            <a
                                href="<?= \Cake\Routing\Router::url([
                                    '_name' => 'admin:orders:add',
                                    '?' => ['lang' => $lang]
                                ]) ?>"
                                class="btn btn-primary btn-round ml-auto"
                            >
                                <i class="fa fa-plus"></i>
                                <?= __('Add new Order') ?>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="col-md-12">
                            <?= $this->Flash->render() ?>
                        </div>
                        <div class="table-responsive">
                            <table
                                id="orders-table" class="display table table-striped table-hover"

                                data-delete-html="<?= __(
                                    'This action will permanently delete the {0} and all its associated items. Do you want to delete all the information?',
                                    __('order')
                                ) ?>"
                                data-delete-title="<?= __(
                                    'Are you sure to delete the {0}?',
                                    __('order')
                                ) ?>"
                                data-delete-confirm-button-text="<?= __('Yes, delete!') ?>"
                                data-delete-cancel-button-text="<?= __('Cancel') ?>"
                            >
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th><?= __('CREATION DATE') ?></th>
                                    <th><?= __('CLIENT') ?></th>
                                    <th><?= __('PAYMENT METHOD') ?></th>
                                    <th><?= __('TOTAL') ?></th>
                                    <th class="text-center"><?= __('PAYMENT STATUS') ?></th>
                                    <th class="text-center"><?= __('STATUS') ?></th>
                                    <th class="text-center" style="width: 10%"><?= __('ACTION') ?></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr data-id="<?= $order->id ?>" data-active="<?= ($order->active) ? 'true' : 'false' ?>">
                                        <td>
                                            <?= $order->id ?>
                                        </td>
                                        <td>
                                            <?= $order->created ?>
                                        </td>
                                        <td>
                                            <?= sprintf('%s %s', $order->client->firstname, $order->client->lastname) ?>
                                        </td>
                                        <td>
                                            <?= $order->payment_method->name ?>
                                        </td>
                                        <td>
                                            <?= $this->GymCurrency->symbolicFormat($order->amount, $order->currency_id) ?>
                                        </td>
                                        <td>
                                            <?php
                                            $status = [
                                                'Complete' => '<span class="badge bg-success badge-sm me-1 mb-1 mt-1 text-white">'. sprintf('%s', __($order->payment_status)) .'</span>',
                                                'Incomplete' => '<span class="badge bg-danger badge-sm me-1 mb-1 mt-1 text-white">'. sprintf('%s', __($order->payment_status)) .'</span>',
                                            ];
                                            ?>
                                            <?= $status[$order->payment_status] ?>
                                        </td>
                                        <td class="text-center align-middle">
                                            <?php
                                            $status = [
                                                'Active' => '<span class="badge bg-success badge-sm me-1 mb-1 mt-1 text-white">'. sprintf('%s', __($order->status)) .'</span>',
                                                'Cancelled' => '<span class="badge badge-sm me-1 mb-1 mt-1 text-white" style="background-color: #c7c7c7">' . sprintf('%s', __($order->status)) .'</span>',
                                                'Pending' => '<span class="badge bg-danger badge-sm me-1 mb-1 mt-1 text-white">'. sprintf('%s', __($order->status)) .'</span>',
                                            ];
                                            ?>
                                            <?= $status[$order->status] ?>
                                        </td>
                                        <td>
                                            <div class="form-button-action">
<!--                                                <a-->
<!--                                                    href="--><?php //= \Cake\Routing\Router::url([
//                                                        '_name' => 'admin:orders:edit',
//                                                        'id' => $order->id,
//                                                        '?' => ['lang' => $lang]
//                                                    ]) ?><!--"-->
<!--                                                    type="button" class="btn btn-link btn-primary btn-lg px-3">-->
<!--                                                    <i class="fa fa-edit"></i>-->
<!--                                                </a>-->
                                                <button type="button" class="btn btn-link btn-danger btn-lg px-3" id="delete-row">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
