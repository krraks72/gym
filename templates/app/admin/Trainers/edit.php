<!-- in /templates/app/admin/Trainers/edit.php -->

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
    <?= $this->Html->script('../external/azzara/js/plugin/moment/moment.min.js') ?>
    <?= $this->Html->script('../external/azzara/js/plugin/datepicker/bootstrap-datetimepicker.min.js') ?>
    <?= $this->Html->script('modals.js') ?>
    <?= $this->Html->script('pageinfo.js') ?>
    <?= $this->Html->script('admin-trainers.js') ?>
    <?= $this->Html->script('../external/azzara/js/show-password.js') ?>
<?php $this->end('script') ?>


<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">
                <?= __(
                    'Update {0}',
                    __('Trainer')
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
                            '_name' => 'admin:trainers',
                            '?' => ['lang' => $lang]
                        ]) ?>"
                    >
                        <?= __('Trainers') ?>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="javascript:void(0);">
                        <?= __(
                            'Update {0}',
                            __('Trainer')
                        ) ?>
                    </a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?= $this->Form->create(
                    $trainer,
                    [
                        'class' => 'card',
                        'id' => 'trainer-form'
                    ]
                ) ?>
                    <div class="card-header">
                        <div class="card-title">
                            <?= __(
                                'Update {0} Form',
                                __('Trainer')
                            ) ?>
                        </div>
                    </div>
                    <div class="card-body row">
                        <div class="col-md-12">
                            <?= $this->Flash->render() ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Name') ?></label>
                            <?= $this->Form->control('firstname', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Lastname') ?></label>
                            <?= $this->Form->control('lastname', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Email') ?></label>
                            <?= $this->Form->control('email', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'email',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Phone') ?></label>
                            <?= $this->Form->control('phonenumber', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => false,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Document Type') ?></label>
                            <?= $this->Form->control('document_type_id', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'select',
                                'options' => $documentTypes,
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Document') ?></label>
                            <?= $this->Form->control('document', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Country') ?></label>
                            <?= $this->Form->control('country', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('State') ?></label>
                            <?= $this->Form->control('state', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('City') ?></label>
                            <?= $this->Form->control('city', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Address 1') ?></label>
                            <?= $this->Form->control('address1', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Address 2') ?></label>
                            <?= $this->Form->control('address2', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => false,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label><?= __('Birthday') ?></label>
                            <div class="input-group">
                                <?= $this->Form->control('birthday', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => false,
                                    'class' => 'form-control',
                                    'label' => false,
                                    'type' => 'text',
                                ]) ?>
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="fa fa-calendar-check"></i>
                                    </span>
                                </div>
                            </div>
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
                                            'checked' => $trainer->hidden,
                                        ]) ?>
                                    </div>
                                </div>
                                <div class="pl-3">
                                    <?= __('(If the box is checked, then the trainer will not be visible in the system.)') ?>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Avatar') ?></label>
                            <div
                                style="
                                    width: 100%;
                                    height: 100%;
                                    background-size: contain;
                                    background-position: center;
                                    background-repeat: no-repeat;
                                    background-image: url('<?php echo '/img/uploads/trainers/' . $trainer->picture ?>');
                                    "
                                class="mb-3"
                                id="preview-avatar"
                                data-image="<?= \Cake\Routing\Router::url('/img/uploads/trainers/' . $trainer->picture) ?>"
                            ></div>
                            <div class="input-group mb-4 flex-nowrap">
                                <?= $this->Form->control('avatar', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => false,
                                    'class' => 'form-control',
                                    'label' => false,
                                    'name' => 'avatar',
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
                            <label for="email2"><?= __('Social Networks') ?></label>
                            <div class="input-group mb-3 flex-nowrap">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fab fa-facebook-f"></i>
                                    </div>
                                </div>
                                <?= $this->Form->control('social_networks[facebook]', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => false,
                                    'class' => 'form-control',
                                    'label' => false,
                                    'type' => 'text',
                                    'placeholder' => 'https://facebook/your-profile',
                                    'value' => $trainer->social_networks_links->facebook,
                                ]) ?>
                            </div>
                            <div class="input-group mb-3 flex-nowrap">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fab fa-twitter"></i>
                                    </div>
                                </div>
                                <?= $this->Form->control('social_networks[twitter]', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => false,
                                    'class' => 'form-control',
                                    'label' => false,
                                    'type' => 'text',
                                    'placeholder' => 'https://twitter/your-profile',
                                    'value' => $trainer->social_networks_links->twitter,
                                ]) ?>
                            </div>
                            <div class="input-group mb-3 flex-nowrap">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fab fa-instagram"></i>
                                    </div>
                                </div>
                                <?= $this->Form->control('social_networks[instagram]', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => false,
                                    'class' => 'form-control',
                                    'label' => false,
                                    'type' => 'text',
                                    'placeholder' => 'https://instagram/your-profile',
                                    'value' => $trainer->social_networks_links->instagram,
                                ]) ?>
                            </div>
                            <div class="input-group mb-3 flex-nowrap">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fab fa-youtube"></i>
                                    </div>
                                </div>
                                <?= $this->Form->control('social_networks[youtube]', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => false,
                                    'class' => 'form-control',
                                    'label' => false,
                                    'type' => 'text',
                                    'placeholder' => 'https://youtube/your-channel',
                                    'value' => $trainer->social_networks_links->youtube,
                                ]) ?>
                            </div>
                        </div>
                    </div>
                    <div class="card-action w-100 text-right" style="border: none !important;">
                        <button class="btn btn-success" id="trainer-edit"
                                data-pre-title="<?= __(
                                    'Are you sure to update the {0}?',
                                    __('trainer')
                                ) ?>"
                                data-pre-html="<?= __(
                                    'This action will update the {0}.',
                                    __('trainer')
                                ) ?>"
                                data-pre-confirm-button-text="<?= __('Yes, update!') ?>"
                                data-pre-cancel-button-text="<?= __('Cancel') ?>"
                                data-confirm-title="<?= __(
                                    'Updating {0}',
                                    __('trainer')
                                ) ?>"
                                data-confirm-html="<?= __(
                                    'Updating {0}, waiting please.',
                                    __('trainer')
                                ) ?>"
                        >
                            <?= __('Update') ?>
                        </button>
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'admin:trainers',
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
