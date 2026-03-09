<!-- in /templates/app/backoffice/Orders/add.php -->

<?php
    $this->layout = 'app/admin/backoffice';
    $this->assign('csrfToken', $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')));
?>

<?php $this->start('css') ?>
    <?= $this->Html->css('sweetalert2/wordpress-admin-theme.css') ?>
    <?= $this->Html->css('select2/custom.css') ?>
    <?= $this->Html->css('azzara-custom.css') ?>
<?php $this->end('css') ?>

<?php $this->start('script') ?>
    <?= $this->Html->script('plugins/axios/axios.min.js') ?>
    <?= $this->Html->script('plugins/sweetalert2/sweetalert2.min.js') ?>
    <?= $this->Html->script('plugins/select2/select2.min.js') ?>
    <?= $this->Html->script('modals.js') ?>
    <?= $this->Html->script('pageinfo.js') ?>
    <?= $this->Html->script('admin-orders.js') ?>
    <?= $this->Html->script('../external/azzara/js/show-password.js') ?>
<?php $this->end('script') ?>


<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">
                <?= __(
                    'Create {0}',
                    __('Order')
                ) ?>
            </h4>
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
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="javascript:void(0);">
                        <?= __(
                            'Create {0}',
                            __('Order')
                        ) ?>
                    </a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?= $this->Form->create($order, ['class' => 'card', 'id' => 'order-form']) ?>
                    <div class="card-header">
                        <div class="card-title">
                            <?= __(
                                'Create {0} Form',
                                __('Order')
                            ) ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <?= $this->Flash->render() ?>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for=""><?= __('Client') ?></label>
                                    <?= $this->Form->control('client_id', [
                                        'templates' => ['inputContainer' => '{{content}}'],
                                        'required' => true,
                                        'class' => 'form-control',
                                        'label' => false,
                                        'type' => 'select',
                                        'id' => 'input-search-client',
                                        'data-no-result-message' => __('No results found.'),
                                        'data-input-to-short-message' => __('Please enter {0} or more characters.'),
                                    ]) ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group position-relative">
                                    <label for=""><?= __('Currency') ?></label>
                                    <?= $this->Form->control('currency_id', [
                                        'templates' => ['inputContainer' => '{{content}}'],
                                        'required' => true,
                                        'class' => 'form-control position-relative h-unset',
                                        'label' => false,
                                        'options' => $currencies->map(function ($currency) {
                                            return [
                                                'value' => $currency->id,
                                                'text' => sprintf('%s - (%s)', $currency->name, $currency->code),
                                                'data-symbol' => $currency->symbol,
                                                'data-code' => $currency->code,
                                                'data-exchange-rate' => $currency->exchangeRate,
                                            ];
                                        }),
                                    ]) ?>
                                    <div class="currency-spinner position-absolute">
                                        <i class="fas fa-spinner"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for=""><?= __('Payment Method') ?></label>
                                    <?= $this->Form->control('payment_method_id', [
                                        'templates' => ['inputContainer' => '{{content}}'],
                                        'required' => true,
                                        'class' => 'form-control',
                                        'label' => false,
                                        'empty' => 'Choose one',
                                        'options' => $payment_methods->map(function ($payment_method) {
                                            return [
                                                'value' => $payment_method->id,
                                                'text' => sprintf('%s', $payment_method->name)
                                            ];
                                        })
                                    ]) ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for=""><?= __('Status') ?></label>
                                    <?= $this->Form->control('status', [
                                        'templates' => ['inputContainer' => '{{content}}'],
                                        'required' => true,
                                        'class' => 'form-control h-unset',
                                        'label' => false,
                                        'options' => [
                                            'Pending'=> __('Pending'),
                                            'Active' => __('Active')
                                        ],
                                    ]) ?>
                                </div>
                            </div>
                            <div class="col-md-12">

                            </div>
                        </div>

                        <div class="my-4 px-2">
                            <div class="btn btn-info" id="add-order-item">
                                Add Item
                            </div>
                        </div>

                        <div class="table-responsive px-10 mb-5">
                            <table
                                class="table table-bordered"
                                id="order-items-table"
                                data-categories="<?= h($categories) ?>"
                            >
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th><?= __('Type') ?></th>
                                    <th><?= __('Item') ?></th>
                                    <th><?= __('Qty') ?></th>
                                    <th><?= __('Total') ?></th>
                                    <th>action</th>
                                </tr>
                                </thead>
                                <tbody>
<!--                                <tr>-->
<!--                                    <td>1</td>-->
<!--                                    <td>-->
<!--                                        <div class="">-->
<!--                                            <select name="" id="" class="form-control">-->
<!--                                                <option value="3">Producto</option>-->
<!--                                                <option value="1">Curso</option>-->
<!--                                                <option value="2">Plan</option>-->
<!--                                            </select>-->
<!--                                        </div>-->
<!--                                    </td>-->
<!--                                    <td>-->
<!--                                        <div class="">-->
<!--                                            <select name="" id="" class="form-control">-->
<!--                                                <option value="1">Pesas MX 5kg.</option>-->
<!--                                                <option value="2">Guantes de cuero</option>-->
<!--                                                <option value="3"></option>-->
<!--                                            </select>-->
<!--                                        </div>-->
<!--                                    </td>-->
<!--                                    <td class="text-center">-->
<!--                                        <div class="d-flex justify-content-center align-items-center">-->
<!--                                            <div class="product-increase-button">-->
<!--                                                <i class="fa fa-minus-circle"></i>-->
<!--                                            </div>-->
<!--                                            <div class="product-qty mx-4">-->
<!--                                                <span class="">1</span>-->
<!--                                            </div>-->
<!--                                            <div class="product-decrease-button">-->
<!--                                                <i class="fa fa-plus-circle"></i>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </td>-->
<!--                                    <td>-->
<!--                                        <div class="">-->
<!--                                            S/ 150.00 PEN-->
<!--                                        </div>-->
<!--                                    </td>-->
<!--                                    <td>-->
<!--                                        <div class="text-center">-->
<!--                                            <button type="button" class="btn btn-link btn-danger btn-lg px-3" id="delete-item">-->
<!--                                                <i class="fa fa-trash-alt"></i>-->
<!--                                            </button>-->
<!--                                        </div>-->
<!--                                    </td>-->
<!--                                </tr>-->
                                </tbody>
                            </table>
                        </div>

                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-8">
                                    <h3><?= __('Promotional Code') ?></h3>
                                </div>
                                <div class="col-md-4">
                                    <div class="card">
                                        <h4 class="mt-3 text-center"><?= __('Order Summary') ?></h4>
                                        <div class="card-body text-center px-4">
                                            <div id="order-summary-items"></div>
                                            <div>
                                                <div class="my-3">
                                                    <div class="d-flex justify-content-between">
                                                        <div>Subtotal</div>
                                                        <div>
                                                            <span class="currency-symbol"><?= h($currencies->first()->symbol) ?></span>
                                                            <span id="subtotal-price">0.00</span>
                                                            <span class="currency-code"><?= h($currencies->first()->code) ?>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-between">
                                                        <div><?= __('Taxes') ?> <i class="fas fa-question-circle"></i></div>
                                                        <div>
                                                            <span class="currency-symbol"><?= h($currencies->first()->symbol) ?></span>
                                                            <span id="taxes-price">0.00</span>
                                                            <span class="currency-code"><?= h($currencies->first()->code) ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <h3 class="mt-4 mb-2"><?= __('Total') ?></h3>
                                            <h3 class="mb-4 number-font">
                                                <span class="currency-symbol"><?= h($currencies->first()->symbol) ?></span>
                                                <span id="total-price">0.00</span>
                                                <span class="currency-code"><?= h($currencies->first()->code) ?></span>
                                            </h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-action w-100 text-right" style="border: none !important;">
                        <button class="btn btn-success" id="order-create"
                                data-pre-title="<?= __(
                                    'Are you sure to create a {0}?',
                                    __('order')
                                ) ?>"
                                data-pre-html="<?= __(
                                    'This action will create a new {0}.',
                                    __('order')
                                ) ?>"
                                data-pre-confirm-button-text="<?= __('Yes, create!') ?>"
                                data-pre-cancel-button-text="<?= __('Cancel') ?>"
                                data-confirm-title="<?= __(
                                    'Creating {0}',
                                    __('order')
                                ) ?>"
                                data-confirm-html="<?= __(
                                    'Creating {0}, waiting please.',
                                    __('order')
                                ) ?>"
                        >
                            <?= __('Crear') ?>
                        </button>
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'admin:orders',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                            class="btn btn-danger"
                        >
                            <?= __('Cancel') ?>
                        </a>
                    </div>
                <?= $this->Form->end(); ?>
            </div>
        </div>
    </div>
</div>
