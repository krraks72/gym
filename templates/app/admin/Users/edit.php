<!-- in /templates/app/backoffice/Users/add.php -->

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
    <?= $this->Html->script('pageinfo.js') ?>
    <?= $this->Html->script('admin.user.js') ?>
    <?= $this->Html->script('../external/azzara/js/show-password.js') ?>
<?php $this->end('script') ?>


<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">
                <?= __(
                    'Update {0}',
                    __('User')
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
                            '_name' => 'admin:users',
                                '?' => ['lang' => $lang]
                        ]) ?>"
                    >
                        <?= __('Users') ?>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="javascript:void(0);">
                        <?= __(
                            'Update {0}',
                            __('User')
                        ) ?>
                    </a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?= $this->Form->create($user, ['class' => 'card', 'id' => 'user-form']) ?>
                <div class="card-header">
                    <div class="card-title">
                        <?= __(
                            'Update {0} Form',
                            __('User')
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
                    <?php
                        if ($user->id != 1):
                    ?>
                    <div class="form-group col-md-6">
                        <label for="email2"><?= __('Active') ?></label>
                        <div class="input-group mb-3 flex-nowrap">
                            <div class="input-group-prepend">
                                <div class="input-group-text">
                                    <?= $this->Form->control('active', [
                                        'templates' => ['inputContainer' => '{{content}}'],
                                        'class' => 'form-control',
                                        'label' => false,
                                        'type' => 'checkbox',
                                        'disabled' => $user->id == $admin->id,
                                    ]) ?>
                                </div>
                            </div>
                            <div class="pl-3">
                                <?= __("(If the checkbox is not checked, then the user won't be able to access the system.)") ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="form-group col-md-6">
                        <label for=""><?= __('Role') ?></label>
                        <?= $this->Form->control('role_id', [
                            'templates' => ['inputContainer' => '{{content}}'],
                            'required' => true,
                            'class' => 'form-control',
                            'label' => false,
                            'options' => $roles,
                            'type' => 'select',
                            'disabled' => $user->id == $admin->id,
                        ]) ?>
                    </div>
                </div>
                <div class="card-action w-100 text-right" style="border: none !important;">
                    <button class="btn btn-success" id="user-edit"
                        data-pre-title="<?= __(
                            'Are you sure to update the {0}?',
                            __('user')
                        ) ?>"
                        data-pre-html="<?= __(
                            'This action will update the {0}.',
                            __('user')
                        ) ?>"
                        data-pre-confirm-button-text="<?= __('Yes, update!') ?>"
                        data-pre-cancel-button-text="<?= __('Cancel') ?>"
                        data-confirm-title="<?= __(
                            'Updating {0}',
                            __('user')
                        ) ?>"
                        data-confirm-html="<?= __(
                            'Updating {0}, waiting please.',
                            __('user')
                        ) ?>"
                    >
                        <?= __('Update') ?>
                    </button>
                    <a
                        href="<?= \Cake\Routing\Router::url([
                            '_name' => 'admin:users',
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

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title"><?= __('User Password') ?></div>
                    </div>
                    <div class="card-body row">
                        <div class="form-group col-md-6">
                            <label for="password"><?= __('New Password') ?></label>
                            <div class="input-group">
                                <?= $this->Form->control('new-password', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => true,
                                    'class' => 'form-control',
                                    'label' => false,
                                    'type' => 'password',
                                ]) ?>
                                <div class="input-group-append show-password">
                                    <span class="input-group-text" style="cursor: pointer">
                                        <i class="flaticon-interface"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="password"><?= __('Repeat new Password') ?></label>
                            <div class="input-group">
                                <?= $this->Form->control('repeat-new-password', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => true,
                                    'class' => 'form-control',
                                    'label' => false,
                                    'type' => 'password',
                                ]) ?>
                                <div class="input-group-append show-password">
                                    <span class="input-group-text" style="cursor: pointer">
                                        <i class="flaticon-interface"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-action w-100 text-right" style="border: none !important;">
                        <button
                            class="btn btn-success"
                            id="btn-save-new-password"
                            data-pre-title="<?= __(
                                'Are you sure to update the {0}?',
                                __('password')
                            ) ?>"
                            data-pre-html="<?= __(
                                'This action will update the user {0}.',
                                __('password')
                            ) ?>"
                            data-pre-confirm-button-text="<?= __('Update') ?>"
                            data-pre-cancel-button-text="<?= __('Cancel') ?>"
                            data-cond1-title="<?= __('The minimum character count!') ?>"
                            data-cond1-html="<?= __('The minimum character count for the password is 6 characters.') ?>"
                            data-cond2-title="<?= __('The password do not match.') ?>"
                            data-cond2-html="<?= __('The password do not match, verify the values.') ?>"
                        >
                            <?= __('Update') ?>
                        </button>
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'admin:users',
                                    '?' => ['lang' => $lang]
                            ]) ?>"
                            class="btn btn-danger"
                        >
                            <?= __('Cancel') ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
