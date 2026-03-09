<!-- in /templates/app/customer/cart-pre-confirm.php -->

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
                    <h2>Confirm Cart</h2>
                    <div class="breadcrumb-option">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:home',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                        >
                            <i class="fa fa-home"></i> <?= __('Home') ?>
                        </a>
                        <span>Confirm Cart</span>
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
        <?= $this->Form->create(null, ['id' => 'pre-confirm-form', 'url' => \Cake\Routing\Router::url()]) ?>
        <div class="row">
            <div class="col-md-12 px-0">
                <?= $this->Flash->render() ?>
            </div>
            <div class="col-md-8 shadow py-3 mb-4 px-4">
                <div class="product-details">
                    <div class="panel-header mb-3">
                        <h4 class=""><?= strtoupper($product->name) ?></h4>
                    </div>
                    <div class="panel-content">
                        <div class="product-info">

                            <!-- begin product info depend on product type -->
                            <p>
                                <?= h($product->short_description) ?>
                            </p>

                            <?php if ($product->getSource() == 'Courses'): ?>
                                <?= $this->Text->insert(
                                    $product->description,
                                    [
                                        'start-date' => $product->start_date,
                                        'end-date' => $product->end_date,
                                        'trainer' => $product->trainer,
                                        'days' => $product->days,
                                        'start-time' => \Cake\I18n\FrozenTime::parse($product->start_time)
                                            ->i18nFormat('hh:mm a'),
                                        'end-time' => \Cake\I18n\FrozenTime::parse($product->start_time)
                                            ->addMinutes($product->duration_minutes)
                                            ->i18nFormat('hh:mm a'),
                                    ]
                                ) ?>
                            <?php endif; ?>

                            <?php if ($product->getSource() == 'PlanBillingCycles'): ?>
                                <?= $this->Text->insert(
                                    $product->description,
                                    [
                                        'billing-cycle' => $product->billing_cycle,
                                    ]
                                ) ?>
                            <?php endif; ?>
                            <!-- end product info depend on product type -->

                        </div>
                    </div>
                    <div class="panel-footer"></div>
                </div>
            </div>

            <div class="col-md-4 pr-0 pl-4">
                <div class="p-3 shadow">
                    <div class="summary-header font-weight-lighter fs-11 mb-3"><?= __('Order Summary') ?></div>
                    <div class="summary-content mb-4">
                        <ul class="summary-list">
                            <li class="d-flex justify-content-between fs-8">
                                <?= __('Total') ?>
                            </li>
                            <li class="summary-item d-flex justify-content-between">
                                <span class="item-name font-weight-lighter fs-8"><?= $product->name ?></span>
                                <span class="item-value font-weight-lighter fs-8">
                                    <span class="currency__symbol"><?= $currency->symbol ?></span>
                                    <span class="service__total"><?= $product->total ?></span>
                                    <span class="currency__code"><?= $currency->code ?></span>
                                </span>
                            </li>
                            <li class="dropdown-divider mb-3"></li>
                        </ul>
                        <ul class="summary-list-subtotal">
                            <li class="d-flex justify-content-between fs-8">
                                <?= __('Subtotal Recurring') ?>
                            </li>
                            <li class="summary-item d-flex justify-content-between">
                                <span class="item-name font-weight-lighter fs-8">
                                    <?= __('Subtotal') ?>
                                </span>
                                <span class="item-value font-weight-lighter fs-8">
                                    <span class="currency__symbol"><?= $currency->symbol ?></span>
                                    <span class="service__subtotal"><?= $product->subtotal ?></span>
                                    <span class="currency__code"><?= $currency->code ?></span>
                                </span>
                            </li>
                            <li class="dropdown-divider mb-3"></li>
                        </ul>
                        <ul class="summary-list-tax">
                            <li class="d-flex justify-content-between fs-8">Tax</li>
                            <li class="summary-item d-flex justify-content-between">
                                <span class="item-name font-weight-lighter fs-8">
                                    <?= sprintf(
                                        '%s - %.2f',
                                        $product->taxabbreviation,
                                        $product->taxrate,
                                    ) ?>
                                    %
                                </span>
                                <span class="item-value font-weight-lighter fs-8">
                                    <span class="currency__symbol"><?= $currency->symbol ?></span>
                                    <span class="service__tax"><?= $product->tax ?></span>
                                    <span class="currency__code"><?= $currency->code ?></span>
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
                                <span class="currency__symbol"><?= $currency->symbol ?></span>
                                <span class="service__total"><?= $product->total ?></span>
                                <span class="currency__code"><?= $currency->code ?></span>
                            </div>
                        </div>
                        <div class="summary-actions">
                            <input type="hidden" name="type" value="<?= $product->source ?>">
                            <input type="hidden" name="identifier" value="<?= $product->id ?>">
                            <input type="hidden" name="currency" value="<?= $currency->id ?>" id="hidden-currency-identifier">
                            <button class="btn text-white bgc-secondary d-block w-100 py-2" type="submit" id="pre-confirm-order-summary">
                                <span><i class="ls ls-share"></i><?= __('Continue') ?></span>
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
                        </div>
                    </div>
                </div>
            </div>

            <!-- render billing cycles if exists -->
            <?php if($product->getSource() == 'PlanBillingCycles'): ?>
            <div class="col-md-8 py-3" id="pbc-container">
                <div class="product-billing-cycles">
                    <h4 class="mb-4">
                        <?= __('Billing Cycles') ?>
                    </h4>

                    <?php foreach ($product->pbcs as $pbc): ?>
                        <div class="form-check-inline">
                            <label class="form-check-label d-flex justify-content-between p-3 cursor-pointer shadow"
                                   style="border-radius: 5px;"
                            >
                                <input
                                    type="radio" class="form-check-input pbc-radio" name="optradio" <?= ($pbc->id == $product->id) ? "checked" : ""?>
                                    data-uri="<?= \Cake\Routing\Router::url([
                                        '_name' => 'page:cart-pre-confirm',
                                        'type' => 1,
                                        'id' => $pbc->id,
                                        '?' => [
                                            'lang' => $lang,
                                        ]
                                    ]) ?>"
                                >
                                <div class="px-2">
                                    <div class="fs-8"><?= __($pbc->name) ?></div>
                                    <div class="fs-9">
                                        <span class="currency__symbol"><?= $currency->symbol ?></span>
                                        <span id="pbc_<?= $pbc->id ?>"><?= $pbc->total ?></span>
                                        <span class="currency__code"><?= $currency->code ?></span>
                                    </div>
                                    <div class="font-weight-lighter fs-8">-</div>
                                </div>
                            </label>
                        </div>
                    <?php endforeach; ?>

<!--                    <div class="form-check-inline">-->
<!--                        <label class="form-check-label d-flex justify-content-between p-3 cursor-pointer shadow"-->
<!--                               style="border-radius: 5px;"-->
<!--                        >-->
<!--                            <input type="radio" class="form-check-input" name="optradio">-->
<!--                            <div class="px-2">-->
<!--                                <div class="fs-8">Anual</div>-->
<!--                                <div class="fs-9">S/ 180.00 PEN</div>-->
<!--                                <div class="font-weight-lighter fs-8" style="opacity: 0.6">Save 15%</div>-->
<!--                            </div>-->
<!--                        </label>-->
<!--                    </div>-->
                </div>
            </div>
            <?php endif; ?>

        </div>
        <?= $this->Form->end(); ?>
    </div>
</section>
<!-- Shopping Cart Section End -->
