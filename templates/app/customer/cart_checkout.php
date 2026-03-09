<!-- in /templates/app/web/cart_confirm.php -->

<?php
    $this->layout = 'app/customer/web';
    $this->assign('csrfToken', $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')));
?>

<?php $this->start('script') ?>
    <?= $this->Html->script("pageinfo.js") ?>
    <?= $this->Html->script("web.js") ?>
<?php $this->end('script') ?>

<!-- Breadcrumb Section Begin -->
<section
    class="breadcrumb-section set-bg"
    data-setbg="<?= \Cake\Routing\Router::url(
        '../external/gutim/img/breadcrumb/classes-breadcrumb.jpg'
    ) ?>"
>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text">
                    <h2>Checkout Cart</h2>
                    <div class="breadcrumb-option">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:home',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                        >
                            <i class="fa fa-home"></i> <?= __('Home') ?>
                        </a>
                        <span><?= __('Cart Checkout') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<!-- Shopping Cart Section Begin -->
<section class="cart-section cart-page spad">
    <div class="container">
<!--        --><?php //= $this->Form->create(null, ['id' => 'pre-confirm-form', 'url' => \Cake\Routing\Router::url(['_name' => 'web:cartConfirm'])]) ?>
        <div class="row">
            <div class="col-md-12 px-0 mb-4">
                <h4 class="font-weight-bold text-dark"><?= __('Review and Confirm') ?></h4>
            </div>
            <div class="col-md-12 px-0">
                <?= $this->Flash->render() ?>
            </div>
            <div class="col-md-8 shadow py-3 px-4 d-flex flex-column justify-content-between">
                <?php if(!$cart || !$cart['products']): ?>
                    <div class="empty-products py-4 text-center m-auto">
                        <p class="px-4">
                            <?= __('Oops! It looks like your shopping cart is empty.') ?>
                            <br>
                            <?= __('Explore our store and find something you like.') ?>
                        </p>
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:home',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                            class="btn bgc-secondary text-white"
                        >
                            <?= __('Buy Now') ?>
                        </a>
                    </div>
                <?php else: ?>
                    <div class="product-details">
                        <div class="panel-header mb-3">
                            <div class="row">
                                <div class="col-md-7 fs-8 text-black-50">
                                    <?= __('Product/Service') ?>
                                </div>
                                <div class="col-md-4 fs-8 text-black-50">
                                    <?= __('Price/Billing Cycle') ?>
                                </div>
                                <div class="col-md-1 fs-8 text-black-50"></div>
                                <div class="dropdown-divider w-100"></div>
                            </div>
                        </div>
                        <div class="panel-content">
                            <?php foreach ($data->products as $product): ?>
                                <div class="product-info mb-2">
                                    <div class="row">
                                        <div class="col-md-7 fs-8 text-black">
                                            <i class="fa fa-diamond txt-secondary fs-11 mr-2"></i>
                                            <?= __($product['product']->name) ?>
                                        </div>
                                        <div class="col-md-4 fs-8 text-black">
                                            <span class="currency__symbol">
                                                <?= $currency->symbol ?>
                                            </span>
                                            <span>
                                                <?= __($product['product']->total) ?>
                                            </span>
                                            <span class="currency__code">
                                                <?= $currency->code ?>
                                            </span>
                                        </div>
                                        <div class="col-md-1 fs-8">
                                            <?= $this->Form->create(null, [
                                                'url' => [
                                                    'controller' => 'Pages',
                                                    'action' => 'deleteProductFromCartCheckout',
                                                ]
                                            ]) ?>
                                                <input type="hidden" name="type" value="<?= $product['type'] ?>">
                                                <input type="hidden" name="id" value="<?= $product['id'] ?>">
                                                <button class="btn btn-default text-black-50 shadow-none">
                                                    <i class="fa fa-trash-o fs-12 cursor-pointer"></i>
                                                </button>
                                            <?= $this->Form->end(); ?>
                                        </div>
                                        <div class="dropdown-divider w-100"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="panel-footer"></div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:home',
                                '?' => ['lang' => $lang],
                            ]) ?>"
                            class="btn btn-default fs-9 text-decoration-none"
                            style="border: 1px solid rgba(163,167,169,0.35)"
                        >
                            <i class="fa fa-reply" aria-hidden="true"></i>
                            <?= __('Continue shopping') ?>
                        </a>
                        <?= $this->Form->create(null, [
                            'url' => [
                                'controller' => 'Pages',
                                'action' => 'cleanCartCheckout',
                            ]
                        ]) ?>
                            <button class="btn btn-default fs-9" style="border: 1px solid rgba(163,167,169,0.35)" type="submit">
                                <i class="fa fa-trash-o" aria-hidden="true"></i>
                                <?= __('Clean Cart') ?>
                            </button>
                        <?= $this->Form->end(); ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Begin Order Summary section -->
            <div class="col-md-4 pr-0 pl-4">
                <div class="p-3 shadow">
                    <div class="summary-header font-weight-lighter fs-11 mb-3"><?= __('Order Summary') ?></div>
                    <div class="summary-content mb-4">
                        <ul class="summary-list">
                            <li class="d-flex justify-content-between fs-8">Subtotal</li>

                            <?php foreach ($data->products as $product): ?>
                                <li class="summary-item d-flex justify-content-between">
                                    <span class="item-name font-weight-lighter fs-8">
                                        <?= $product['product']->name ?>
                                        <span class="fs-6 text-black-50">
                                            (s<?= $product['product']->id ?>)
                                        </span>
                                    </span>
                                    <span class="item-value font-weight-lighter fs-8 pl-2">
                                        <span class="currency__symbol">
                                            <?= $currency->symbol ?>
                                        </span>
                                        <span class="service__total">
                                            <?= sprintf(
                                                '%.2f',
                                                $product['product']->subtotal,
                                            ) ?>
                                        </span>
                                        <span class="currency__code">
                                            <?= $currency->code ?>
                                        </span>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                            <li class="dropdown-divider mb-3"></li>
                        </ul>
                        <ul class="summary-list-tax">
                            <li class="d-flex justify-content-between fs-8">Tax</li>

                            <?php foreach ($data->products as $product): ?>
                                <li class="summary-item d-flex justify-content-between">
                                    <span class="item-name font-weight-lighter fs-8">
                                        <span><?= $product['product']->taxname ?></span>
                                        @
                                        <span>
                                            <?= sprintf(
                                                '%.2f',
                                                $product['product']->taxrate
                                            ) ?>
                                        </span>
                                        %
                                        <span class="fs-6 text-black-50">(s<?= $product['product']->id ?>)</span>
                                    </span>
                                    <span class="item-value font-weight-lighter fs-8">
                                        <span class="currency__symbol">
                                            <?= $currency->symbol ?>
                                        </span>
                                        <span class="service__tax">
                                            <?= sprintf(
                                                '%.2f',
                                                $product['product']->tax,
                                            ) ?>
                                        </span>
                                        <span class="currency__code">
                                            <?= $currency->code ?>
                                        </span>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                            <li class="dropdown-divider mb-3"></li>
                        </ul>
                        <ul class="summary-list-subtotal">
                            <li class="d-flex justify-content-between fs-8">Total Recurring</li>
                            <li class="summary-item d-flex justify-content-between">
                                <span class="item-name font-weight-lighter fs-8">Total</span>
                                <span class="item-value font-weight-lighter fs-8">
                                    <span class="currency__symbol">
                                        <?= $currency->symbol ?>
                                    </span>
                                    <span class="service__subtotal">
                                        <?= sprintf(
                                            '%.2f',
                                            $data->total,
                                        ) ?>
                                    </span>
                                    <span class="currency__code">
                                        <?= $currency->code ?>
                                    </span>
                                </span>
                            </li>
                            <li class="dropdown-divider mb-3"></li>
                        </ul>
                    </div>
                    <div class="summary-footer">
                        <div class="price price-left-h mb-3">
                            <div class="font-weight-lighter fs-8 mb-3">
                                <?= __('Amount as of the date') ?>
                            </div>
                            <div class="price-amount font-weight-bold text-center" style="font-size: 2rem;">
                                <span class="currency__symbol">
                                    <?= $currency->symbol ?>
                                </span>
                                <span class="service__total">
                                    <?= sprintf(
                                        '%.2f',
                                        $data->total,
                                    ) ?>
                                </span>
                                <span class="currency__code">
                                    <?= $currency->code ?>
                                </span>
                            </div>
                        </div>
                        <div class="summary-actions">
                            <?= $this->Form->create(null, ['url' => \Cake\Routing\Router::url()]) ?>
                                <button class="btn text-white bgc-secondary d-block w-100 py-2" type="submit" id="confirm-order-summary">
                                    <span><i class="ls ls-share"></i><?= __('Checkout') ?></span>
                                    <div class="loader loader-button hidden">
                                        <div class="spinner spinner-sm">
                                            <div class="rect1"></div>
                                            <div class="rect2"></div>
                                            <div class="rect3"></div>
                                            <div class="rect4"></div>
                                            <div class="rect5"></div>
                                        </div>
                                    </div>
                                </button>
                            <?= $this->Form->create(); ?>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Order Summary section -->

            <?php if($cart && $cart['products']): ?>
                <div class="col-md-8 px-0 my-4">
                    <h4 class="font-weight-bold text-dark mb-4">
                        <?= __('Payment Methods') ?>
                    </h4>
                    <?php foreach ($payment_methods as $payment_method): ?>
                        <div class="form-check-inline">
                            <label class="form-check-label d-flex justify-content-between p-3 cursor-pointer shadow"
                                   style="border-radius: 5px;"
                            >
                                <input
                                    type="radio"
                                    class="form-check-input pbc-radio"
                                    name="payment_method_id"
                                    value="<?= $payment_method->id ?>"
                                    <?= ($payment_methods->count() == 1) ? 'checked' : '' ?>
                                >
                                <div class="px-2">
                                    <div class="fs-8"><?= __($payment_method->name) ?></div>
                                    <div class="fs-9"></div>
                                </div>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
<!--        --><?php //= $this->Form->end(); ?>
    </div>
</section>
<!-- Shopping Cart Section End -->

