<!-- in /templates/app/backoffice/Inscriptions/view.php -->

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
                            '_name' => 'admin:inscriptions',
                            '?' => ['lang' => $lang]
                        ])
                        ?>"
                    >
                        <?= __('Inscriptions') ?>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="javascript:void(0);">
                        <?= __('View Inscription') ?>
                    </a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?= $this->Form->create($courseEnrollment, ['class' => 'card', 'id' => 'course-form']) ?>
                <div class="card-header">
                    <div class="card-title">
                        <?= __('Inscription') ?>
                        <?php
                            $status = [
                                'Active' => '<span class="font-weight-bold text-success me-1 mb-1 mt-1">'. sprintf('%s', __($courseEnrollment->status)) .'</span>',
                                'Cancelled' => '<span class="font-weight-bold me-1 mb-1 mt-1" style="color: #949494">' . sprintf('%s', __($courseEnrollment->status)) .'</span>',
                                'Pending' => '<span class="font-weight-bold text-danger me-1 mb-1 mt-1">'. sprintf('%s', __($courseEnrollment->status)) .'</span>',
                            ];
                        ?>
                        -
                        <?= $status[$courseEnrollment->status] ?>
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
                            'value' => $courseEnrollment->client->fullname,
                        ]) ?>
                        <span class="character-length-message">
                            <?= __(
                                CHARACTER_LENGTH_BETWEEN_MESSAGE,
                                3, 100
                            ) ?>
                        </span>
                    </div>
                    <div class="form-group col-md-6">
                        <label for=""><?= __('Class') ?></label>
                        <?= $this->Form->control('name', [
                            'templates' => ['inputContainer' => '{{content}}'],
                            'required' => true,
                            'class' => 'form-control',
                            'label' => false,
                            'type' => 'text',
                            'disabled' => true,
                            'value' => $courseEnrollment->course->name,
                        ]) ?>
                        <span class="character-length-message">
                            <?= __(
                                CHARACTER_LENGTH_BETWEEN_MESSAGE,
                                3, 100
                            ) ?>
                        </span>
                    </div>
                    <div class="form-group col-md-6">
                        <label for=""><?= __('Trainer') ?></label>
                        <?= $this->Form->control('trainer_id', [
                            'templates' => ['inputContainer' => '{{content}}'],
                            'required' => true,
                            'class' => 'form-control',
                            'label' => false,
                            'empty' => 'Selecciona un entrenador',
                            'type' => 'text',
                            'value' => $courseEnrollment->course->trainer->fullname,
                            'disabled' => true,
                        ]) ?>
                    </div>
                    <div class="form-group col-md-6">
                        <label for=""><?= __('Price') ?></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                    <span class="input-group-text font-weight-bold">
                                        <?= $courseEnrollment->order->currency->symbol ?? '' ?>
                                    </span>
                            </div>
                            <?= $this->Form->control('total', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'number',
                                'disabled' => true,
                                'value' => $courseEnrollment->course->total,
                            ]) ?>
                        </div>
                        <span class="character-length-message">
                                <?= __(
                                    sprintf(
                                        '%s (%s)',
                                        $courseEnrollment->order->currency->name ?? 'Not set',
                                        $courseEnrollment->order->currency->code ?? 'Not set'
                                    )
                                ) ?>
                        </span>
                    </div>
                    <div class="form-group col-md-6">
                        <label><?= __('Register Date') ?></label>
                        <div class="input-group">
                            <?= $this->Form->control('registerdate', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                                'placeholder' => 'YYYY-MM-DD',
                                'disabled' => true,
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
                                'value' => $courseEnrollment->course->end_date,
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
                        <label><?= __('Start Time') ?></label>
                        <div class="input-group">
                            <?= $this->Form->control('start_time', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                                'placeholder' => 'HH:MM',
                                'disabled' => true,
                                'value' => \Cake\I18n\FrozenTime::parse($courseEnrollment->course->start_time)
                                    ->i18nFormat('hh:mm a'),
                            ]) ?>
                            <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="fa fa-clock"></i>
                                    </span>
                            </div>
                        </div>
                        <span class="character-length-message">
                            <?= __(TIME_FORMAT_VALIDATION_MESSAGE) ?>
                        </span>
                    </div>
                    <div class="form-group col-md-6">
                        <label><?= __('End Time') ?></label>
                        <div class="input-group">
                            <?= $this->Form->control('end_time', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                                'disabled' => true,
                                'value' => \Cake\I18n\FrozenTime::parse($courseEnrollment->course->start_time)
                                    ->addMinutes($courseEnrollment->course->duration_minutes)
                                    ->i18nFormat('hh:mm a'),
                            ]) ?>
                            <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="fa fa-clock"></i>
                                    </span>
                            </div>
                        </div>
                        <span class="character-length-message">
                            <?= __(TIME_FORMAT_VALIDATION_MESSAGE) ?>
                        </span>
                    </div>
                    <div class="form-group col-md-6">
                        <label for=""><?= __('Duration (minutes)') ?></label>
                        <?= $this->Form->control('duration_minutes', [
                            'templates' => ['inputContainer' => '{{content}}'],
                            'required' => true,
                            'class' => 'form-control',
                            'label' => false,
                            'type' => 'number',
                            'disabled' => true,
                            'value' => $courseEnrollment->course->duration_minutes,
                        ]) ?>
                    </div>
                    <div class="form-group col-md-6">
                        <div class="form-label">
                            <?= __('Days') ?>
                            <?php
                                $days = explode(',', $courseEnrollment->course['days']);
                            ?>
                        </div>
                        <div class="custom-controls-stacked">
                            <label class="custom-control custom-checkbox">
                                <?= $this->Form->checkbox('days[]', [
                                    'hiddenField' => false,
                                    'class' => 'custom-control-input role-checkbox',
                                    'value' => __('Monday'),
                                    'data-type' => '',
                                    'disabled' => true,
                                    'checked' => in_array('Monday', $days),
                                ]) ?>
                                <span class="custom-control-label"><?= __('Monday') ?></span>
                            </label>
                            <label class="custom-control custom-checkbox">
                                <?= $this->Form->checkbox('days[]', [
                                    'hiddenField' => false,
                                    'class' => 'custom-control-input role-checkbox',
                                    'value' => __('Tuesday'),
                                    'data-type' => '',
                                    'disabled' => true,
                                    'checked' => in_array('Tuesday', $days),
                                ]) ?>
                                <span class="custom-control-label"><?= __('Tuesday') ?></span>
                            </label>
                            <label class="custom-control custom-checkbox">
                                <?= $this->Form->checkbox('days[]', [
                                    'hiddenField' => false,
                                    'class' => 'custom-control-input role-checkbox',
                                    'value' => __('Wednesday'),
                                    'data-type' => '',
                                    'disabled' => true,
                                    'checked' => in_array('Wednesday', $days),
                                ]) ?>
                                <span class="custom-control-label"><?= __('Wednesday') ?></span>
                            </label>
                            <label class="custom-control custom-checkbox">
                                <?= $this->Form->checkbox('days[]', [
                                    'hiddenField' => false,
                                    'class' => 'custom-control-input role-checkbox',
                                    'value' => __('Thursday'),
                                    'data-type' => '',
                                    'disabled' => true,
                                    'checked' => in_array('Thursday', $days),
                                ]) ?>
                                <span class="custom-control-label"><?= __('Thursday') ?></span>
                            </label>
                            <label class="custom-control custom-checkbox">
                                <?= $this->Form->checkbox('days[]', [
                                    'hiddenField' => false,
                                    'class' => 'custom-control-input role-checkbox',
                                    'value' => __('Friday'),
                                    'data-type' => '',
                                    'disabled' => true,
                                    'checked' => in_array('Friday', $days),
                                ]) ?>
                                <span class="custom-control-label"><?= __('Friday') ?></span>
                            </label>
                            <label class="custom-control custom-checkbox">
                                <?= $this->Form->checkbox('days[]', [
                                    'hiddenField' => false,
                                    'class' => 'custom-control-input role-checkbox',
                                    'value' => __('Saturday'),
                                    'data-type' => '',
                                    'disabled' => true,
                                    'checked' => in_array('Saturday', $days),
                                ]) ?>
                                <span class="custom-control-label"><?= __('Saturday') ?></span>
                            </label>
                            <label class="custom-control custom-checkbox">
                                <?= $this->Form->checkbox('days[]', [
                                    'hiddenField' => false,
                                    'class' => 'custom-control-input role-checkbox',
                                    'value' => __('Sunday'),
                                    'data-type' => '',
                                    'disabled' => true,
                                    'checked' => in_array('Sunday', $days),
                                ]) ?>
                                <span class="custom-control-label"><?= __('Sunday') ?></span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="card-action w-100 text-right" style="border: none !important;">
                    <a
                        href="<?= \Cake\Routing\Router::url([
                            '_name' => 'admin:inscriptions',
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
