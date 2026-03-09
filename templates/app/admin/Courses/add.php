<!-- in /templates/app/backoffice/Courses/add.php -->

<?php
    $this->layout = 'app/admin/backoffice';
    $this->assign('csrfToken', $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')));
?>

<?php $this->start('css') ?>
    <?= $this->Html->css('sweetalert2/wordpress-admin-theme.css') ?>
    <?= $this->Html->css('azzara-custom.css') ?>
<?php $this->end('css') ?>

<?php $this->start('script') ?>
    <?= $this->Html->script('plugins/axios/axios.min.js') ?>
    <?= $this->Html->script('plugins/sweetalert2/sweetalert2.min.js') ?>
    <?= $this->Html->script('../external/azzara/js/plugin/moment/moment.min.js') ?>
    <?= $this->Html->script('../external/azzara/js/plugin/datepicker/bootstrap-datetimepicker.min.js') ?>
    <?= $this->Html->script('modals.js') ?>
    <?= $this->Html->script('pageinfo.js') ?>
    <?= $this->Html->script('admin-courses.js') ?>
<?php $this->end('script') ?>


<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">
                <?= __(
                    'Create {0}',
                    __('Class')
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
                            '_name' => 'admin:classes',
                            '?' => ['lang' => $lang]
                        ]) ?>"
                    >
                        <?= __('Classes') ?>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="javascript:void(0);">
                        <?= __(
                            'Create {0}',
                            __('Class')
                        ) ?>
                    </a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?= $this->Form->create($course, [
                    'class' => 'card',
                    'id' => 'course-form',
                    'type' => 'file'
                ]) ?>
                    <div class="card-header">
                        <div class="card-title">
                            <?= __(
                                'Create {0} Form',
                                __('Class')
                            ) ?>
                        </div>
                    </div>
                    <div class="card-body row">
                        <div class="col-md-12">
                            <?= $this->Flash->render() ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Name') ?></label>
                            <?= $this->Form->control('name', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                                'minlength' => 3,
                            ]) ?>
                            <span class="character-length-message">
                                <?= __(
                                    CHARACTER_LENGTH_BETWEEN_MESSAGE,
                                    3, 100
                                ) ?>
                            </span>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Slots') ?></label>
                            <?= $this->Form->control('qty', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'number',
                                'max' => 999,
                            ]) ?>
                            <span class="character-length-message">
                                <?= __(
                                    INTEGER_VALUE_RANGE_MESSAGE,
                                    0, 999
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
                                'empty' => __(
                                    'Choose One {0}',
                                    __('Trainer')
                                ),
                                'options' => $trainers->map(function($trainer) {
                                    return [
                                        'value' => $trainer->id,
                                        'text' => sprintf(
                                            '%s %s',
                                            $trainer->firstname,
                                            $trainer->lastname
                                        ),
                                    ];
                                })
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label><?= __('Price') ?></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text font-weight-bold">
                                        <?= $currency->symbol ?? '' ?>
                                    </span>
                                </div>
                                <?= $this->Form->control('total', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => true,
                                    'class' => 'form-control',
                                    'label' => false,
                                    'type' => 'number',
                                ]) ?>
                            </div>
                            <span class="character-length-message">
                                <?= __(
                                    DEFAULT_CURRENCY_MESSAGE,
                                    sprintf(
                                        '%s (%s)',
                                        $currency->name ?? 'Not set',
                                        $currency->code ?? 'Not set'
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
                                    'value' => '',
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
                                    'value' => '',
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
                                    'value' => '',
                                    'name' => 'pre_start_time',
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
                                    'value' => '',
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
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="email2"><?= __('Hidden') ?></label>
                            <div class="input-group mb-3 flex-nowrap">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <?= $this->Form->control('hidden', [
                                            'templates' => ['inputContainer' => '{{content}}'],
                                            'class' => 'form-control',
                                            'label' => false,
                                            'type' => 'checkbox',
                                            'checked' => true,
                                        ]) ?>
                                    </div>
                                </div>
                                <div class="pl-3">
                                    <?= __('(If the box is checked, then the class will not be displayed in the client interface.)') ?>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <div class="form-label"><?= ucwords(__(sprintf('%s', 'Días'))) ?></div>
                            <div class="custom-controls-stacked">
                                <label class="custom-control custom-checkbox">
                                    <?= $this->Form->checkbox('days[]', [
                                        'hiddenField' => false,
                                        'class' => 'custom-control-input role-checkbox',
                                        'value' => __('Monday'),
                                        'data-type' => '',
                                    ]) ?>
                                    <span class="custom-control-label"><?= __('Monday') ?></span>
                                </label>
                                <label class="custom-control custom-checkbox">
                                    <?= $this->Form->checkbox('days[]', [
                                        'hiddenField' => false,
                                        'class' => 'custom-control-input role-checkbox',
                                        'value' => __('Tuesday'),
                                        'data-type' => '',
                                    ]) ?>
                                    <span class="custom-control-label"><?= __('Tuesday') ?></span>
                                </label>
                                <label class="custom-control custom-checkbox">
                                    <?= $this->Form->checkbox('days[]', [
                                        'hiddenField' => false,
                                        'class' => 'custom-control-input role-checkbox',
                                        'value' => __('Wednesday'),
                                        'data-type' => '',
                                    ]) ?>
                                    <span class="custom-control-label"><?= __('Wednesday') ?></span>
                                </label>
                                <label class="custom-control custom-checkbox">
                                    <?= $this->Form->checkbox('days[]', [
                                        'hiddenField' => false,
                                        'class' => 'custom-control-input role-checkbox',
                                        'value' => __('Thursday'),
                                        'data-type' => '',
                                    ]) ?>
                                    <span class="custom-control-label"><?= __('Thursday') ?></span>
                                </label>
                                <label class="custom-control custom-checkbox">
                                    <?= $this->Form->checkbox('days[]', [
                                        'hiddenField' => false,
                                        'class' => 'custom-control-input role-checkbox',
                                        'value' => __('Friday'),
                                        'data-type' => '',
                                    ]) ?>
                                    <span class="custom-control-label"><?= __('Friday') ?></span>
                                </label>
                                <label class="custom-control custom-checkbox">
                                    <?= $this->Form->checkbox('days[]', [
                                        'hiddenField' => false,
                                        'class' => 'custom-control-input role-checkbox',
                                        'value' => __('Saturday'),
                                        'data-type' => '',
                                    ]) ?>
                                    <span class="custom-control-label"><?= __('Saturday') ?></span>
                                </label>
                                <label class="custom-control custom-checkbox">
                                    <?= $this->Form->checkbox('days[]', [
                                        'hiddenField' => false,
                                        'class' => 'custom-control-input role-checkbox',
                                        'value' => __('Sunday'),
                                        'data-type' => '',
                                    ]) ?>
                                    <span class="custom-control-label"><?= __('Sunday') ?></span>
                                </label>
                            </div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for=""><?= __('Image 370x255') ?></label>
                            <div
                                style="
                                    width: 100%;
                                    height: 100%;
                                    background-size: contain;
                                    background-position: center;
                                    background-repeat: no-repeat;
                                    background-image: url('<?php echo '/img/uploads/classes/370x255.png' ?>');
                                    "
                                class="mb-3"
                                id="preview-avatar"
                                data-image="<?= \Cake\Routing\Router::url('/img/uploads/classes/370x255.png') ?>"
                            ></div>
                            <div class="input-group mb-4 flex-nowrap">
                                <?= $this->Form->control('avatar', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => false,
                                    'class' => 'form-control',
                                    'label' => false,
                                    'type' => 'file',
                                    'accept' => '.jpg, .jpeg, .png, .PNG, .JPG, .JPEG',
                                ]) ?>
                                <div class="input-group-append">
                                    <span class="input-group-text" style="cursor: pointer" id="preview-rollback">
                                        <i class="fa fa-undo-alt text-warning"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Tax') ?></label>
                            <?= $this->Form->control('tax_id', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'empty' => __(
                                    'Choose One {0}',
                                    __('Tax')
                                ),
                                'options' => $taxes->map(function($tax) {
                                    return [
                                        'value' => $tax->id,
                                        'text' => $tax->name,
                                    ];
                                })
                            ]) ?>
                        </div>
                        <div class="form-group col-md-12">
                            <label for=""><?= __('Short Description') ?></label>
                            <?= $this->Form->control('short_description', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'textarea',
                                'placeholder' => __('Máximo 255 caracteres'),
                            ]) ?>
                        </div>
                        <div class="form-group col-md-12">
                            <label for=""><?= __('Description') ?></label>
                            <?= $this->Form->control('description', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'textarea',
                                'rows' => 15,
                            ]) ?>
                        </div>
                    </div>
                    <div class="card-action w-100 text-right" style="border: none !important;">
                        <button class="btn btn-success" id="course-create"
                                data-pre-title="<?= __(
                                    'Are you sure to create a {0}?',
                                    __('class')
                                ) ?>"
                                data-pre-html="<?= __(
                                    'This action will create a new {0}.',
                                    __('class')
                                ) ?>"
                                data-pre-confirm-button-text="<?= __('Yes, create!') ?>"
                                data-pre-cancel-button-text="<?= __('Cancel') ?>"
                                data-confirm-title="<?= __(
                                    'Creating {0}',
                                    __('class')
                                ) ?>"
                                data-confirm-html="<?= __(
                                    'Creating {0}, waiting please.',
                                    __('class')
                                ) ?>"
                        >
                            <?= __('Create') ?>
                        </button>
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'admin:classes',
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
