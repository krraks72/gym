<!-- in /templates/app/backoffice/Subscriptions/view.php -->

<?php
$this->layout = 'app/admin/backoffice';
$this->assign('csrfToken', $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')));
?>

<?php $this->start('css') ?>
    <?= $this->Html->css('sweetalert2/wordpress-admin-theme.css') ?>
    <?= $this->Html->css('azzara-custom.css') ?>
<?php $this->end('css') ?>

<?php $this->start('script') ?>
<?= $this->Html->script('plugins/sweetalert2/sweetalert2.min.js') ?>
<?= $this->Html->script('../zamara/assets/js/plugin/moment/moment.min.js') ?>
<?= $this->Html->script('../zamara/assets/js/plugin/datepicker/bootstrap-datetimepicker.min.js') ?>
<?= $this->Html->script('pageinfo.js') ?>
<?php //= $this->Html->script('admin-courses.js') ?>
<?php $this->end('script') ?>


<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title"><?= __('View Inscription') ?></h4>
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
                            '_name' => 'admin:subscriptions',
                            '?' => ['lang' => $lang]
                        ])
                        ?>"
                    >
                        <?= __('Subscriptions') ?>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="javascript:void(0);">
                        <?= __('View Subscription') ?>
                    </a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?= $this->Form->create($subscription, ['class' => 'card', 'id' => 'course-form']) ?>
                <div class="card-header">
                    <div class="card-title">
                        <?= __('Subscription') ?>
                        <?php
                            $status = [
                                'Active' => '<span class="font-weight-bold text-success me-1 mb-1 mt-1">'. __($subscription->status) .'</span>',
                                'Cancelled' => '<span class="font-weight-bold me-1 mb-1 mt-1" style="color: #949494">' . sprintf('%s', __($subscription->status)) .'</span>',
                                'Pending' => '<span class="font-weight-bold text-danger me-1 mb-1 mt-1">'. sprintf('%s', __($subscription->status)) .'</span>',
                                'Terminated' => '<span class="badge-danger font-weight-bold text-white me-1 mb-1 mt-1 px-2">'. sprintf('%s', __($subscription->status)) .'</span>',
                                'Suspended' => '<span class="font-weight-bold text-warning me-1 mb-1 mt-1">'. sprintf('%s', __($subscription->status)) .'</span>',
                            ];
                        ?>
                        -
                        <?= $status[$subscription->status] ?>
                    </div>
                </div>
                <div class="card-body row">
                    <div class="col-md-12">
                        <?= $this->Flash->render() ?>
                    </div>
                    <div class="form-group col-md-6">
                        <label for=""><?= __('Client') ?></label>
                        <?= $this->Form->control('name', [
                            'templates' => ['inputContainer' => '{{content}}'],
                            'required' => true,
                            'class' => 'form-control',
                            'label' => false,
                            'type' => 'text',
                            'disabled' => true,
                            'value' => $subscription->client->fullname,
                        ]) ?>
                        <span class="character-length-message">
                            <?= __(
                                CHARACTER_LENGTH_BETWEEN_MESSAGE,
                                3, 100
                            ) ?>
                        </span>
                    </div>
                    <div class="form-group col-md-6">
                        <label for=""><?= __('Subscription') ?></label>
                        <?= $this->Form->control('name', [
                            'templates' => ['inputContainer' => '{{content}}'],
                            'required' => true,
                            'class' => 'form-control',
                            'label' => false,
                            'type' => 'text',
                            'disabled' => true,
                            'value' => sprintf(
                                '%s',
                                $subscription->plan_billing_cycle->plan->name,
                            ),
                        ]) ?>
                        <span class="character-length-message">
                            <?= __(
                                CHARACTER_LENGTH_BETWEEN_MESSAGE,
                                3, 100
                            ) ?>
                        </span>
                    </div>
                    <div class="form-group col-md-6">
                        <label for=""><?= __('Billing Cycle') ?></label>
                        <?= $this->Form->control('period', [
                            'templates' => ['inputContainer' => '{{content}}'],
                            'required' => true,
                            'class' => 'form-control',
                            'label' => false,
                            'type' => 'text',
                            'value' => strtoupper($subscription->plan_billing_cycle->billing_cycle->name ?? '-'),
                            'disabled' => true,
                        ]) ?>
                    </div>
                    <div class="form-group col-md-6">
                        <label for=""><?= __('Price') ?></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                    <span class="input-group-text font-weight-bold">
                                        <?= $subscription->order->currency->symbol ?? '' ?>
                                    </span>
                            </div>
                            <?= $this->Form->control('total', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'number',
                                'disabled' => true,
                                'value' => $subscription->plan_billing_cycle->price,
                            ]) ?>
                        </div>
                        <span class="character-length-message">
                                <?= __(
                                    sprintf(
                                        '%s (%s)',
                                        $subscription->order->currency->name ?? 'Not set',
                                        $subscription->order->currency->code ?? 'Not set'
                                    )
                                ) ?>
                        </span>
                    </div>
                    <div class="form-group col-md-6">
                        <label><?= __('Start Date') ?></label>
                        <div class="input-group">
                            <?= $this->Form->control('start_date', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                                'placeholder' => 'YYYY-MM-DD',
                                'disabled' => true,
                                'value' => $subscription->registerdate,
                            ]) ?>
                            <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="fa fa-calendar-check"></i>
                                    </span>
                            </div>
                        </div>
                        <span class="character-length-message">
                            <?= __(DATE_FORMAT_VALIDATION_MESSAGE) ?>
                        </span>
                    </div>
                    <div class="form-group col-md-6">
                        <label><?= __('End Date') ?></label>
                        <div class="input-group">
                            <?= $this->Form->control('end_date', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                                'placeholder' => 'YYYY-MM-DD',
                                'disabled' => true,
                                'value' => $subscription->nextduedate,
                            ]) ?>
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="fa fa-calendar-check"></i>
                                </span>
                            </div>
                        </div>
                        <span class="character-length-message">
                            <?= __(DATE_FORMAT_VALIDATION_MESSAGE) ?>
                        </span>
                    </div>
                </div>
                <div class="card-action w-100 text-right" style="border: none !important;">
                    <a
                        href="<?= \Cake\Routing\Router::url([
                            '_name' => 'admin:subscriptions',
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
