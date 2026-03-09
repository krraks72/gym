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
                <?= __('User Profile') ?>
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
                    <a href="javascript:void(0);">
                        <?= __('Profile') ?>
                    </a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <?= $this->Form->create($user, ['id' => 'user-form']) ?>
                            <div class="card-header">
                                <div class="card-title"><?= __('Profile') ?></div>
                            </div>
                            <div class="card-body">
                                <div class="">
                                    <?= $this->Flash->render() ?>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="form-group form-group-default">
                                            <label>
                                                <?= __('Firstname') ?>
                                            </label>
                                            <?= $this->Form->control('firstname', [
                                                'templates' => ['inputContainer' => '{{content}}'],
                                                'required' => true,
                                                'class' => 'form-control profile-input',
                                                'label' => false,
                                                'type' => 'text',
                                                'placeholder' => __('Firstname'),
                                                'data-profile' => $user->firstname,
                                            ]) ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-group-default">
                                            <label>
                                                <?= __('Lastname') ?>
                                            </label>
                                            <?= $this->Form->control('lastname', [
                                                'templates' => ['inputContainer' => '{{content}}'],
                                                'required' => true,
                                                'class' => 'form-control profile-input',
                                                'label' => false,
                                                'type' => 'text',
                                                'placeholder' => __('Lastname'),
                                                'data-profile' => $user->lastname,
                                            ]) ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-group-default">
                                            <label>
                                                <?= __('Email') ?>
                                            </label>
                                            <input
                                                class="form-control"
                                                type="email"
                                                value="<?= $user->email ?>"
                                                disabled
                                            >
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-group-default">
                                            <label>
                                                <?= __('Role') ?>
                                            </label>
                                            <input
                                                class="form-control"
                                                type="text"
                                                value="<?= strtoupper($user->role->name) ?>"
                                                disabled
                                            >
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right mt-3 mb-3">
                                    <button class="btn btn-success" id="user-edit"
                                            data-pre-title="<?= __(
                                                'Are you sure to update the {0}?',
                                                __('profile')
                                            ) ?>"
                                            data-pre-html="<?= __(
                                                'This action will update the {0}.',
                                                __('profile')
                                            ) ?>"
                                            data-pre-confirm-button-text="<?= __('Yes, update!') ?>"
                                            data-pre-cancel-button-text="<?= __('Cancel') ?>"
                                            data-confirm-title="<?= __(
                                                'Updating {0}',
                                                __('profile')
                                            ) ?>"
                                            data-confirm-html="<?= __(
                                                'Updating {0}, waiting please.',
                                                __('profile')
                                            ) ?>"
                                    >
                                        <?= __('Save') ?>
                                    </button>
<!--                                    <button class="btn btn-success">Save</button>-->
                                    <button class="btn btn-danger" id="profile-reset">Reset</button>
                                </div>
                            </div>
                            <?= $this->Form->end(); ?>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title"><?= __('Password') ?></div>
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
                                    <?= __('Save') ?>
                                </button>
                                <a
                                    href="<?= \Cake\Routing\Router::url([
                                        '_name' => 'admin:dashboard',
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
            <div class="col-md-4">
                <div class="card card-profile card-secondary">
                    <div class="card-header">
                        <div class="profile-picture">
                            <div class="avatar avatar-xl">
                                <div class="avatar-img rounded-circle d-flex justify-content-center align-items-center" style="background-color: #fdf6ea">
                                    <div class="font-weight-bold" style="color: #716aca; font-size: 24px;">
                                        <?= strtoupper($user->firstname[0]) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="user-profile text-center">
                            <div class="name">
                                <?= $user->firstname ?> <?= $user->lastname ?>
                            </div>
                            <div class="job">
                                <?= ucwords($user->role->name) ?>
                            </div>
                            <div class="desc">A man who hates loneliness</div>
                            <div class="social-media">
                                <a class="btn btn-info btn-twitter btn-sm btn-link" href="javascript:void();">
                                    <span class="btn-label just-icon"><i class="flaticon-twitter"></i> </span>
                                </a>
                                <a class="btn btn-danger btn-sm btn-link" rel="publisher" href="javascript:void();">
                                    <span class="btn-label just-icon"><i class="flaticon-google-plus"></i> </span>
                                </a>
                                <a class="btn btn-primary btn-sm btn-link" rel="publisher" href="javascript:void();">
                                    <span class="btn-label just-icon"><i class="flaticon-facebook"></i> </span>
                                </a>
                                <a class="btn btn-danger btn-sm btn-link" rel="publisher" href="javascript:void();">
                                    <span class="btn-label just-icon"><i class="flaticon-dribbble"></i> </span>
                                </a>
                            </div>
                            <div class="view-profile">
                                <a href="javascript:void();" class="btn btn-secondary btn-block">View Full Profile</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="row user-stats text-center">
                            <div class="col">
                                <div class="number">125</div>
                                <div class="title">Post</div>
                            </div>
                            <div class="col">
                                <div class="number">25K</div>
                                <div class="title">Followers</div>
                            </div>
                            <div class="col">
                                <div class="number">134</div>
                                <div class="title">Following</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
