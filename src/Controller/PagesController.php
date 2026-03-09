<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Controller;

use App\Model\Entity\Client;
use Cake\Collection\Collection;
use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\Routing\Router;
use Cake\View\Exception\MissingTemplateException;
use App\Model\Table\ClientsTable;
use Cake\ORM\Locator\LocatorAwareTrait;

/**
 * Static content controller
 *
 * This controller will render views from templates/Pages/
 *
 * @link https://book.cakephp.org/4/en/controllers/pages-controller.html
 */
class PagesController extends AppController
{
    protected $session;
    protected $clients;

    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setTemplatePath('app/customer');
        $this->session = $this->request->getSession();
        $this->clients = new ClientsTable();
    }

    /**
     * Displays a view
     *
     * @param string ...$path Path segments.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Http\Exception\ForbiddenException When a directory traversal attempt.
     * @throws \Cake\View\Exception\MissingTemplateException When the view file could not
     *   be found and in debug mode.
     * @throws \Cake\Http\Exception\NotFoundException When the view file could not
     *   be found and not in debug mode.
     * @throws \Cake\View\Exception\MissingTemplateException In debug mode.
     */
    public function display(string ...$path): ?Response
    {
        if (!$path) {
            return $this->redirect('/');
        }
        if (in_array('..', $path, true) || in_array('.', $path, true)) {
            throw new ForbiddenException();
        }
        $page = $subpage = null;

        if (!empty($path[0])) {
            $page = $path[0];
        }
        if (!empty($path[1])) {
            $subpage = $path[1];
        }
        $this->set(compact('page', 'subpage'));

        try {
            return $this->render(implode('/', $path));
        } catch (MissingTemplateException $exception) {
            if (Configure::read('debug')) {
                throw $exception;
            }
            throw new NotFoundException();
        }
    }

    public function profile()
    {
        $this->Authorization->skipAuthorization();
        $identifier = $this->Authentication->getIdentity()->getIdentifier();
        $client = $this->clients->find()
            ->contain([
                'CourseEnrollments',
                'Subscriptions',
                'Invoices' => ['InvoiceItems'],
            ])
            ->where(['Clients.id'=> $identifier])
            ->first();

        if ($this->request->is(['post', 'put']))
        {
            $data = $this->request->getData();
            $client = $this->clients->patchEntity($this->clients->get($identifier), $data);
            if ($client->hasErrors())
            {
                return $this->processEntityErrors($client);
            }

            (!$this->clients->save($client))
                ? $this->Flash->success(__('The client has been saved.'))
                : $this->Flash->error(__('The client has not been saved.'));

            return $this->redirect($this->referer());
        }

        $client->documentTypes = $this->clients->DocumentTypes->find('list')->all();

        $this->set(compact(
            'client',
        ));
    }

    public function profilePassword()
    {
        $this->Authorization->skipAuthorization();
        $identifier = $this->Authentication->getIdentity()->getIdentifier();
        $client = $this->clients->find()
            ->where(['Clients.id'=> $identifier])
            ->first();

        if ($this->request->is(['post']))
        {
            $data = $this->request->getData();

            if (!password_verify($data['password'], $client->password))
            {
                $this->Flash->error(__('The client password is incorrect.'));
                return $this->redirect($this->referer());
            }

            if ($data['password1'] !== $data['password2'])
            {
                $this->Flash->error(__('The new passwords do not match.'));
                return $this->redirect($this->referer());
            }

            $client->password = $data['password1'];
            $client = $this->clients->patchEntity($client, $data);
            if ($client->hasErrors())
            {
                return $this->processEntityErrors($client);
            }

            (!$this->clients->save($client))
                ? $this->Flash->success(__('The client password has been saved.'))
                : $this->Flash->error(__('The client password has not been saved.'));

            return $this->redirect($this->referer());
        }

        $client->documentTypes = $this->clients->DocumentTypes->find('list')->all();

        $this->set(compact(
            'client',
        ));
    }

    public function profileServices()
    {
        $this->Authorization->skipAuthorization();
        $identifier = $this->Authentication->getIdentity()->getIdentifier();
        $client = $this->clients->find()
            ->contain([
                'CourseEnrollments' => ['Courses', 'Orders' => ['Currencies']],
                'Subscriptions' => [
                    'PlanBillingCycles' => ['Plans'],
                    'Orders' => ['Currencies']],
            ])
            ->where(['Clients.id'=> $identifier])
            ->first();

        $this->set(compact(
            'client',
        ));
    }

    public function profileServiceClass($id = null)
    {
        $this->Authorization->skipAuthorization();
        $identifier = $this->Authentication->getIdentity()->getIdentifier();
        $client = $this->clients->get($identifier);

        $inscriptions = $this->getTableLocator()->get('CourseEnrollments');
        $inscription = $inscriptions->find()
            ->contain(['Courses', 'Orders' => ['Currencies']])
            ->where(['CourseEnrollments.id' => $id])
            ->first();

        $client->inscription = $inscription;

        $this->set(compact(
            'client',
        ));
    }

    public function profileServicePlan($id = null)
    {
        $this->Authorization->skipAuthorization();
        $identifier = $this->Authentication->getIdentity()->getIdentifier();
        $client = $this->clients->get($identifier);

        $subscriptions = $this->getTableLocator()->get('Subscriptions');
        $subscription = $subscriptions->find()
            ->contain([
                'PlanBillingCycles' => [
                    'Plans',
                    'BillingCycles',
                    'PlanBillingCycleCourses' => ['Courses'],
                ],
                'Orders' => ['Currencies']
            ])
            ->where(['Subscriptions.id' => $id])
            ->first();

        $client->subscription = $subscription;

        $this->set(compact(
            'client',
        ));
    }

    public function profileInvoices()
    {
        $this->Authorization->skipAuthorization();
        $identifier = $this->Authentication->getIdentity()->getIdentifier();
        $client = $this->clients->find()
            ->contain([
                'Invoices' => ['Currencies'],
            ])
            ->where(['Clients.id'=> $identifier])
            ->first();

        $this->set(compact(
            'client',
        ));
    }

    public function home()
    {
        $this->Authorization->skipAuthorization();

        $trainers = $this->GymResource->getTrainers('visible');
        $courses = $this->GymResource->getCourses('visible', ['Trainers'], 2);
        $plans = $this->GymResource->getPlans('visible', $this->session->read('DefaultCurrency'));

        $this->set(compact(
            'trainers',
            'courses',
            'plans'
        ));
    }

    public function about()
    {
        $this->Authorization->skipAuthorization();

        $trainers = $this->GymResource->getTrainers('visible');

        $this->set(compact(
            'trainers',
        ));
    }

    public function classes()
    {
        $this->Authorization->skipAuthorization();

        $courses = $this->GymResource->getCourses('visible', ['Trainers'], 2);

        $this->set(compact(
            'courses',
        ));
    }

    public function gallery()
    {
        $this->Authorization->skipAuthorization();
    }

    public function contact()
    {
        $this->Authorization->skipAuthorization();
    }

    public function register()
    {
        $this->Authorization->skipAuthorization();

        if ($this->request->is('POST'))
        {
            $client = $this->clients->newEntity(
                $this->request->getData(),
                ['validate' => 'register']
            );

            $this->session->write('client_pre_payload', $client);

            return $this->redirect([
                'action' => 'register_pre_confirm',
                '?' => [
                    'lang' => $this->session->read('lang') ?? DEFAULT_LOCALE,
                ],
            ]);
        }
    }

    public function register_pre_confirm()
    {
        $this->Authorization->skipAuthorization();

        $client_pre_payload = $this->session->read('client_pre_payload');
        $document_types = $this->clients->DocumentTypes->find()->all();

        if ($this->request->is('POST'))
        {
            $data = $this->request->getData();
            $email = $data['email'];

            $client_exists = $this->clients->find()
                ->where(['email' => $email])
                ->first();

            if ($client_exists)
            {
                $this->Flash->error(
                    __(
                        'The email <strong>{0}</strong> is already registered.',
                        $data['email']
                    ),
                    ['escape' => false]
                );
                return $this->redirect($this->referer());
            }

            $client = $this->clients->newEntity($data);
            if (!$this->clients->save($client))
            {
                $this->Flash->error(__(
                    'The {0} could not be created. Please try again',
                    __('client')
                ));
                return $this->redirect($this->referer());
            }

            $this->session->delete('client_pre_payload');
            $this->session->write('email-confirmation', $client->email);

            return $this->redirect([
                'action' => 'register_confirm',
                '?' => [
                    'lang' => $this->session->read('lang') ?? DEFAULT_LOCALE,
                ],
            ]);
        }

        $this->set(compact(
            'client_pre_payload',
            'document_types',
        ));
    }

    public function register_confirm()
    {
        $this->Authorization->skipAuthorization();

        $email_confirmation = $this->session->consume('email-confirmation');
        if (!$email_confirmation)
        {
            $this->redirect([
                'action' => 'home',
                '?' => [
                    'lang' => $this->session->read('lang') ?? DEFAULT_LOCALE
                ]
            ]);
        }

        $this->set(compact(
            'email_confirmation'
        ));
    }

    public function cartPreConfirm(int $type = null, int $id = null)
    {
        $this->Authorization->skipAuthorization();

        $currency = $this->session->read('DefaultCurrency');
        $product = $this->GymResource->getProduct($type, $id, $currency);
        if (!$product) return $this->redirect([
            'action' => 'home',
            '?' => ['lang' => $this->session->read('lang')]
        ]);

        if ($this->request->is('post'))
        {
            $session_cart = $this->session->read('cart', [
                'products' => [],
//                'currency_id' => $this->session->read('DefaultCurrency')->id,
            ]);

            $product = [
                'type' => $type,
                'id' => $id,
            ];

            $has_match = $this->GymResource->matchProductCount($session_cart['products'], $product);
            $multi_purchase_enable = $this->GymResource->multiPurchaseStatus($type);

            if ($has_match && !$multi_purchase_enable)
            {
                $this->Flash->error(MULTI_PURCHASE_DENIED_MESSAGE);
                return $this->redirect($this->referer());
            }

            $session_cart['products'][] = $product;
            $this->session->write('cart', $session_cart);

            return $this->redirect([
                'action' => 'cartCheckout',
                '?' => [
                    'lang' => $this->session->read('lang'),
                ]
            ]);
        }

        $this->set(compact(
            'product',
            'currency',
        ));
    }

    public function cartCheckout()
    {
        $this->Authorization->skipAuthorization();

        $auth = $this->session->read('Auth');
        if (!($auth instanceof Client))
        {
            // Todo - render appropriate template (Destroy Admin session if this exists)
            return throw new NotFoundException();
        }

        $cart = $this->session->read('cart');
        $currency = $this->session->read('DefaultCurrency');

        if ($this->request->is('post'))
        {
            $data = $this->request->getData();
            $connection = ConnectionManager::get('default');

            try {
                $connection->begin();

                $orders = $this->getTableLocator()->get('Orders');
                $order = $orders->newEmptyEntity();

                $calculate = $this->GymResource->calculateTotalPrice($cart['products'] ?? [], $currency);
                $data = array_merge($data, [
                    'client_id' => $this->Authentication->getIdentity()->getIdentifier(),
                    'amount' => $calculate->total,
                    'currency_id' => $currency->id,
                ]);

                $order = $orders->patchEntity($order, $data);
                $order_saved = $orders->save($order);

                if (!$order_saved)
                {
                    $this->Flash->adminError(__('El usuario no pudo ser creado. Por favor, intente nuevamente.'));
                    throw new \Exception('Order has been not saved');
                }

                //
                $invoices = $this->getTableLocator()->get('Invoices');
                $invoice = $invoices->create([
                    'client_id' => $order_saved->client_id,
                    'subtotal' => $calculate->sub_total,
                    'taxtotal' => $calculate->tax_total,
                    'total' => $calculate->total,
                    'currency_id' => $currency->id,
                    'payment_method_id' => $order_saved->payment_method_id,
                ]);

                //
                $courseEnrollments = $this->getTableLocator()->get('CourseEnrollments');
                $invoiceItems = $this->getTableLocator()->get('InvoiceItems');
                $planBillingCycles = $this->getTableLocator()->get('PlanBillingCycles');
                $subscriptions = $this->getTableLocator()->get('Subscriptions');
                $itemTypes = $this->getTableLocator()->get('ItemTypes');
                $courses = $this->getTableLocator()->get('Courses');
                $plans = $this->getTableLocator()->get('Plans');

                $items = $cart['products'];
                foreach ($items as $item)
                {
                    $item_type = $itemTypes->get($item['type']);
                    $item_id = $item['id'];

                    if ($item_type->name == 'Course')
                    {
                        $course = $courses->get($item_id);
                        if ($course->hidden) throw new \Exception(
                            __('We\'re sorry! Currently, the course {0} is not available.', $course->name)
                        );
                        if ($course->qty == 0) throw new \Exception(
                            __('We sorry! Currently, there are no units available for the {0} course.', $course->name)
                        );

                        $inscription = $courseEnrollments->create([
                            'client_id' => $order_saved->client_id,
                            'course_id' => $item_id,
                            'order_id' => $order_saved->id,
                        ]);

                        $invoice_item = $invoiceItems->create([
                            'invoice_id' => $invoice->id,
                            'client_id' => $inscription->client_id,
                            'type' => 'Course',
                            'relid' => $inscription->id,
                            'description' => $inscription->course->name,
                            'amount' => round($inscription->course->total * $currency->exchange_rate, 2),
                            'tax_id' => $inscription->course->tax_id,
                        ]);

                        continue;
                    }

                    if ($item_type->name == 'Plan')
                    {
                        $pbc = $planBillingCycles->find()
                            ->where(['id' => $item_id])
                            ->first();

                        $plan = $plans->get($pbc->plan_id);
                        if ($plan->hidden) throw new \Exception(
                            __('We\'re sorry! Currently, the plan {0} is not available.', $plan->name)
                        );
                        if ($plan->qty == 0) throw new \Exception(
                            __('We sorry! Currently, there are no units available for the {0} plan.', $plan->name)
                        );

                        $subscription = $subscriptions->create([
                            'client_id' => $order_saved->client_id,
                            'plan_billing_cycles_id' => $item_id,
                            'order_id' => $order_saved->id,
                            'amount' => round($pbc->price * $currency->exchange_rate, 2),
                        ]);

                        $invoice_item = $invoiceItems->create([
                            'invoice_id' => $invoice->id,
                            'client_id' => $subscription->client_id,
                            'type' => 'Plan',
                            'relid' => $subscription->id,
                            'description' => $subscription->plan_billing_cycle->plan->name,
                            'amount' => round($pbc->price * $currency->exchange_rate, 2),
                            'tax_id' => $subscription->plan_billing_cycle->plan->tax_id,
                        ]);
                    }
                }

                $order->invoiceid = $invoice->id;
                $orders->save($order);

                $connection->commit();

//                $this->Flash->adminSuccess(__('The order has been created.'));
                $this->session->delete('cart');

                return $this->redirect([
                    'action' => 'viewInvoice',
                    'id' => $invoice->id,
                ]);

            } catch (\Exception $e) {
                $connection->rollback();
                $this->Flash->error($e->getMessage());
            }
        }

        $data = $this->GymResource->processProductsData(
            $cart['products'] ?? [],
            $currency->id,
        );

        $payment_methods = $this->GymResource->getPaymentMethods('active');

        $this->set(compact(
            'cart',
            'currency',
            'data',
            'payment_methods',
        ));
    }

    public function cleanCartCheckout()
    {
        $this->Authorization->skipAuthorization();
        $this->request->allowMethod('post');
        $cart = $this->session->read('cart');
        if ($cart)
        {
            $cart['products'] = [];
        }
        $this->session->write('cart', $cart);
        return $this->redirect($this->referer());
    }

    public function deleteProductFromCartCheckout()
    {
        $this->Authorization->skipAuthorization();
        $this->request->allowMethod('post');
        $cart = $this->session->read('cart');

        $data = $this->request->getData();
        $data = [
            'type' => (int)$data['type'],
            'id' => (int)$data['id'],
        ];

        if ($cart)
        {
            $product_key = array_search($data, $cart['products']);
            if ($product_key !== false)
            {
                unset($cart['products'][$product_key]);
            }
        }

        $this->session->write('cart', $cart);
        return $this->redirect($this->referer());
    }

    public function viewInvoice($id = null)
    {
        $this->Authorization->skipAuthorization();

        $invoices = $this->getTableLocator()->get('Invoices');
        $invoice = $invoices->find()
            ->contain([
                'Clients',
                'Currencies',
                'InvoiceItems' => [
                    'InvoiceItemTaxes',
                ],
            ])
            ->where([
                'Invoices.id' => $id,
                'Invoices.client_id' => $this->session->read('Auth')->id,
            ])
            ->first();

        if (!$invoice) return throw new NotFoundException();

        $this->set(compact(
            'invoice',
        ));
    }

    public function login()
    {
        $this->Authorization->skipAuthorization();
        $this->request->allowMethod(['get', 'post']);

        $result = $this->Authentication->getResult();

        if ($this->isResultValidWithSource($result, USERS_MODEL))
        {
            return throw new NotFoundException();
        }

        if ($this->isResultValidWithSource($result, CLIENTS_MODEL))
        {
            return $this->redirect([
                'action' => 'home',
                '?' => [
                    'lang' => $this->session->read('lang') ?? DEFAULT_LOCALE
                ]
            ]);
        }

        if ($this->request->is('post') && !$result->isValid())
        {
            $this->Flash->error(__('Invalid email or password.'));
        }
    }

    public function logout()
    {
        $this->Authorization->skipAuthorization();
        $result = $this->Authentication->getResult();

        if ($result && $result->isValid())
        {
            $this->Authentication->logout();

            return $this->redirect([
                'action' => 'login',
                '?' => [
                    'lang' => $this->session->read('lang') ?? DEFAULT_LOCALE
                ]
            ]);
        }
    }

    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);

        $actions_unauthenticated = [
            'login',
            'home',
            'about',
            'classes',
            'gallery',
            'contact',
            'register',
            'register_pre_confirm',
            'register_confirm',
            'cartPreConfirm',
        ];

        $this->Authentication->addUnauthenticatedActions($actions_unauthenticated);

        $this->initializeCurrencies();
    }

    /**
     * Checks if the result is valid with the given source.
     *
     * @param mixed $result The result to check.
     * @param string $source The source to compare against.
     * @return bool Returns true if the result is valid with the given source, false otherwise.
     */
    private function isResultValidWithSource($result, string $source): bool
    {
        return $result && $result->isValid() && $result->getData()->getSource() == $source;
    }

    /**
     * Initializes the currencies by reading the default currency from the session
     * and retrieves all currencies from the database. If the default currency is
     * not set, it sets the first currency from the retrieved list as the default
     * currency and stores it in the session.
     *
     * @return void
     */
    private function initializeCurrencies(): void
    {
        $currencies = $this->getTableLocator()->get('Currencies')
            ->find()
            ->where(['hidden' => false])
            ->all();

        $defaultCurrency = $currencies->first();
        if (!$defaultCurrency)
        {
            $defaultCurrency = $this->fetchTable('Currencies')
                ->newEntity([
                    'name' => 'Currency not defined.',
                    'symbol' => '-',
                    'code' => '---',
                    'exchange_rate' => 1,
                ]);
        }

        $currentCurrency = $this->session->read('DefaultCurrency', $defaultCurrency);
        $currentCurrency = $this->fetchTable('Currencies')
            ->find()
            ->where(['id' => $currentCurrency->id ?? 0])
            ->first();

        if ($currentCurrency)
        {
            $defaultCurrency = $currentCurrency->hidden ? $defaultCurrency : $currentCurrency;
        }

        $this->session->write('DefaultCurrency', $defaultCurrency);

        $this->set(compact('defaultCurrency'));
        $this->set(compact('currencies'));
    }
}
