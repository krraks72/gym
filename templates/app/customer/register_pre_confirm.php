<!-- in /templates/app/web/register_pre_confirm.php -->

<?php
    $this->layout = 'app/customer/web';
    $this->assign('csrfToken', $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')));
?>

<?php $this->start('css') ?>
    <?= $this->Html->css('gum.css') ?>
    <?= $this->Html->css('air-datepicker/air-datepicker.css') ?>
<?php $this->end('css') ?>

<?php $this->start('script') ?>
    <?= $this->Html->script('plugins/air-datepicker/air-datepicker.js') ?>
    <?= $this->Html->script('../external/azzara/js/show-password.js') ?>
    <?= $this->Html->script('../external/gutim/js/date.js') ?>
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
                    <h2>
                        <?= __('Sign Up') ?>
                    </h2>
                    <div class="breadcrumb-option">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:home',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                        >
                            <i class="fa fa-home"></i> <?= __('Home') ?>
                        </a>
                        <span>
                            <?= __('Sign Up') ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<!-- Register Section Begin -->
<section class="register-section classes-page spad" style="padding-bottom: 50px;">
    <div class="container">
        <div class="classes-page-text">
            <div class="row">
                <div class="col-lg-12">
                    <div class="register-text">
                        <?php if ($client_pre_payload): ?>
                            <div class="section-title">
                                <h2>
                                    <?= __('Sign Up Now') ?>
                                </h2>
                            </div>
                            <div class="col-md-12 px-0">
                                <?= $this->Flash->render() ?>
                            </div>
                            <?= $this->Form->create(
                                null,
                                [
                                    'class' => 'register-form',
//                                    'url' => \Cake\Routing\Router::url([
//                                        '_name' => 'clients:confirm',
//                                        '?' => ['a' => 'confirm'],
//                                    ]),
                                ]
                            ) ?>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <label for="name">
                                            <?= __('First Name') ?>
                                        </label>
                                        <?= $this->Form->input('firstname', [
                                            'templates' => ['inputContainer' => '{{content}}'],
                                            'required' => true,
                                            'label' => false,
                                            'type' => 'text',
                                            'value' => $client_pre_payload->firstname
                                        ]) ?>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="email">
                                            <?= __('Email') ?>
                                        </label>
                                        <?= $this->Form->input('email', [
                                            'templates' => ['inputContainer' => '{{content}}'],
                                            'required' => true,
                                            'label' => false,
                                            'type' => 'text',
                                            'value' => $client_pre_payload->email
                                        ]) ?>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="last-name">
                                            <?= __('Last Name') ?>
                                        </label>
                                        <?= $this->Form->input('lastname', [
                                            'templates' => ['inputContainer' => '{{content}}'],
                                            'required' => true,
                                            'label' => false,
                                            'type' => 'text',
                                            'value' => $client_pre_payload->lastname
                                        ]) ?>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="mobile">
                                            <?= __('Phone') ?>
                                        </label>
                                        <?= $this->Form->input('phonenumber', [
                                            'templates' => ['inputContainer' => '{{content}}'],
                                            'label' => false,
                                            'type' => 'number',
                                            'value' => $client_pre_payload->phonenumber
                                        ]) ?>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="document-type">
                                            <?= __('Document Type') ?>
                                        </label>
                                        <?= $this->Form->control('document_type_id', [
                                            'templates' => ['inputContainer' => '{{content}}'],
                                            'required' => true,
                                            'class' => 'form-control shadow-none',
                                            'label' => false,
                                            'empty' => __('Choose one'),
                                            'type' => 'select',
                                            'options' => $document_types->map(function($document_type) {
                                                return [
                                                    'value' => $document_type->id,
                                                    'text' => strtoupper($document_type->name),
                                                ];
                                            }),
                                        ]) ?>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="document">
                                            <?= __('Document') ?>
                                        </label>
                                        <?= $this->Form->input('document', [
                                            'templates' => ['inputContainer' => '{{content}}'],
                                            'required' => true,
                                            'label' => false,
                                            'type' => 'text',
                                        ]) ?>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="country">
                                            <?= __('Country') ?>
                                        </label>
                                        <input type="text" name="country" id="country">
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="state">
                                            <?= __('State') ?>
                                        </label>
                                        <input type="text" name="state" id="state">
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="city">
                                            <?= __('City') ?>
                                        </label>
                                        <input type="text" name="city" id="city">
                                    </div>
                                    <div class="col-lg-6">
                                        <label>
                                            <?= __('Date of birth') ?>
                                        </label>
                                        <div class="input-group">
                                            <?= $this->Form->control('birthday', [
                                                'templates' => ['inputContainer' => '{{content}}'],
                                                'required' => false,
                                                'class' => 'form-control mb-0',
                                                'label' => false,
                                                'type' => 'text',
                                                'data-days' => json_encode([
                                                    __d('date', 'Sunday'),
                                                    __d('date', 'Monday'),
                                                    __d('date', 'Tuesday'),
                                                    __d('date', 'Wednesday'),
                                                    __d('date', 'Thursday'),
                                                    __d('date', 'Friday'),
                                                    __d('date', 'Saturday')
                                                ]),
                                                'data-days-short' => json_encode([
                                                    __d('date', 'Sun'),
                                                    __d('date', 'Mon'),
                                                    __d('date', 'Tue'),
                                                    __d('date', 'Wed'),
                                                    __d('date', 'Thu'),
                                                    __d('date', 'Fri'),
                                                    __d('date', 'Sat')
                                                ]),
                                                'data-days-min' => json_encode([
                                                    __d('date', 'Su'),
                                                    __d('date', 'Mo'),
                                                    __d('date', 'Tu'),
                                                    __d('date', 'We'),
                                                    __d('date', 'Th'),
                                                    __d('date', 'Fr'),
                                                    __d('date', 'Sa')
                                                ]),
                                                'data-months' => json_encode([
                                                    __d('date', 'January'),
                                                    __d('date', 'February'),
                                                    __d('date', 'March'),
                                                    __d('date', 'April'),
                                                    __d('date', 'May'),
                                                    __d('date', 'June'),
                                                    __d('date', 'July'),
                                                    __d('date', 'August'),
                                                    __d('date', 'September'),
                                                    __d('date', 'October'),
                                                    __d('date', 'November'),
                                                    __d('date', 'December')
                                                ]),
                                                'data-months-short' => json_encode([
                                                    __d('date', 'Jan'),
                                                    __d('date', 'Feb'),
                                                    __d('date', 'Mar'),
                                                    __d('date', 'Apr'),
                                                    __d('date', 'May'),
                                                    __d('date', 'Jun'),
                                                    __d('date', 'Jul'),
                                                    __d('date', 'Aug'),
                                                    __d('date', 'Sep'),
                                                    __d('date', 'Oct'),
                                                    __d('date', 'Nov'),
                                                    __d('date', 'Dec')
                                                ])
                                            ]) ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text">
                                                    <i class="fa fa-calendar-o"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="address1">
                                            <?= __('Address1') ?>
                                        </label>
                                        <input type="text" name="address1" id="address1">
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="address2">
                                            <?= __('Address2') ?>
                                        </label>
                                        <input type="text" name="address2" id="address2">
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="password">
                                            <?= __('Password') ?>
                                        </label>
                                        <div class="input-group">
                                            <?= $this->Form->control('password', [
                                                'templates' => ['inputContainer' => '{{content}}'],
                                                'required' => true,
                                                'class' => 'form-control mb-0 shadow-none',
                                                'label' => false,
                                                'type' => 'password',
                                            ]) ?>
                                            <div class="input-group-append show-password">
                                                <span class="input-group-text cursor-pointer">
                                                    <i class="fa fa-eye"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="register-btn">
                                    <?= __('Create Account') ?>
                                </button>
                            <?= $this->Form->end(); ?>
                        <?php else: ?>
                            <div class="section-title">
                                <h3 class="mb-4">
                                    <?= __('Register process has been interrupted') ?>
                                </h3>
                                <p>
                                    <?= __('The customer registration process has experienced a significant delay. Please click on the following link to restart the account creation process.') ?>
                                </p>
                                <?= $this->Html->link(
                                    __('Click Here'),
                                    \Cake\Routing\Router::url([
                                        '_name' => 'page:register',
                                        '?' => ['lang' => $lang]
                                    ]),
                                    ['class' => ['text-decoration-none', 'txt-secondary']],
                                ) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Register Section End -->
