<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use App\Model\Table\CurrenciesTable;
use Cake\Http\Exception\NotFoundException;

/**
 * Clients Controller
 *
 * @property \App\Model\Table\ClientsTable $Clients
 * @method \App\Model\Entity\Client[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class ClientsController extends AppController
{
    protected $session;

    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setTemplatePath('app/admin/Clients');
        $this->session = $this->request->getSession();
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $client = $this->Clients->newEmptyEntity();
        $this->Authorization->authorize($client);
        $clients = $this->Clients->find()->all();
        $this->set(compact('clients'));
    }

    /**
     * View method
     *
     * @param string|null $id Client id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $client = $this->Clients->get($id, [
            'contain' => ['DocumentTypes', 'ClassEnrollments', 'InvoiceItems', 'Invoices', 'Orders', 'Subscriptions'],
        ]);

        $this->set(compact('client'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $client = $this->Clients->newEmptyEntity();
        $this->Authorization->authorize($client);

        if ($this->request->is('post'))
        {
            $data = $this->request->getData();
            $client_name_exists = $this->Clients->find()
                ->where(['email' => $data['email']])
                ->first();

            if ($client_name_exists)
            {
                $this->Flash->adminError(
                    __(
                        'The email <strong>{0}</strong> is already registered.',
                        $data['email']
                    ),
                    ['escape' => false]
                );
                return $this->redirect($this->referer());
            }

            $client = $this->Clients->newEntity($data);
            if ($this->Clients->save($client))
            {
                $this->Flash->adminSuccess(__(
                    'The {0} {1} has been created.',
                    __('client'),
                    $data['email']
                ));

                return $this->redirect([
                    'action' => 'index',
                    '?' => ['lang' => $this->session->read('lang') ?? DEFAULT_LOCALE]
                ]);
            }

            $this->Flash->adminError(__(
                'The {0} could not be created. Please try again.',
                __('client')
            ));

            return $this->redirect($this->referer());
        }

        $documentTypes = $this->Clients->DocumentTypes->find()->all();

        $this->set(compact('client', 'documentTypes'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Client id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $client = $this->Clients->find()
            ->where(['id' => $id])
            ->first();
        $client = $client ?? $this->Clients->newEmptyEntity();

        $client = $this->getEntityOrResponse(
            $client,
            'edit',
            __('client')
        );

        if ($client instanceof \Cake\Http\Response)
        {
            return $client;
        }

        if ($this->request->is(['patch', 'post', 'put']))
        {
            $data = $this->request->getData();
            $email = strtolower($data['email'] ?? '');

            if ($client->email != $email)
            {
                $client_email_exists = $this->Clients->find()
                    ->where([
                        'email' => $email
                    ])
                    ->first();

                if ($client_email_exists)
                {
                    $this->Flash->adminError(__(CLIENT_EMAIL_EXISTS_MESSAGE));
                    return $this->JsonResponse
                        ->success();
                }
            }

            $password_exists = isset($data['password1']);
            if ($password_exists)
            {
                if ($data['password1'] !== $data['password2'])
                {
                    return $this->JsonResponse
                        ->failure(__(
                            'The password do not match, verify the values.'
                        ));
                }

                $data['password'] = $data['password1'];
            }

            $client = $this->Clients->patchEntity($client, $data);

            if ($this->Clients->save($client))
            {
                if ($password_exists)
                {
                    return $this->JsonResponse
                        ->success(__(
                            'The {0} has been updated.',
                            __('password')
                        ));
                }

                $this->Flash->adminSuccess(__(
                    'The {0} has been updated.',
                    __('client')
                ));

                return $this->JsonResponse
                    ->success();
            }

            if ($password_exists)
            {
                return $this->JsonResponse
                    ->failure(__(
                        'The {0} could not be updated. Please try again.',
                        __('password')
                    ));
            }

            $this->Flash->adminError(__(
                'The {0} could not be updated. Please try again.',
                __('client')
            ));

            return $this->JsonResponse
                ->success();
        }

        $documentTypes = $this->Clients->DocumentTypes->find('list')->all();
        $documentTypes = $documentTypes->map(function ($value) {
            return strtoupper($value);
        });

        $this->set(compact('client', 'documentTypes'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Client id.
     * @return \Cake\Http\Response|null|void Redirects on successful delete, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $client = $this->Clients->find()
            ->contain(['Orders', 'CourseEnrollments', 'Subscriptions', 'Invoices', 'InvoiceItems'])
            ->where(['id' => $id])
            ->first();
        $client =  $client ?? $this->Clients->newEmptyEntity();

        $client = $this->getEntityOrResponse(
            $client,
            'delete',
            __('client')
        );

        if ($client instanceof \Cake\Http\Response)
        {
            return $client;
        }

        /**
         * The provided PHP code is part of a method named delete in a class named ClientsController.
         * This method is designed to remove a client (identified by $id) from the database.
         * The block of code you're interested in is checking if the client ($client)
         * has any associated orders ($client->orders) or subscriptions ($client->subscriptions).
         * If the client has either, it will not allow deletion.
         */
        if ($client->orders) return $this->JsonResponse->failure(
            __(ORDER_CLIENTS_ASSOCIATED_CANNOT_DELETE)
        );

        if ($client->course_enrollments) return $this->JsonResponse->failure(
            __(COURSE_ENROLLMENT_CLIENTS_ASSOCIATED_CANNOT_DELETE)
        );

        if ($client->subscription) return $this->JsonResponse->failure(
            __(SUBSCRIPTION_CLIENTS_ASSOCIATED_CANNOT_DELETE)
        );

        if ($client->invoices) return $this->JsonResponse->failure(
            __(INVOICES_CLIENTS_ASSOCIATED_CANNOT_DELETE)
        );

        if ($client->invoice_items) return $this->JsonResponse->failure(
            __(INVOICE_ITEM_CLIENTS_ASSOCIATED_CANNOT_DELETE)
        );

        if (!$this->Clients->delete($client))
        {
            return $this->JsonResponse
                ->failure(__(
                    'The {0} could not be deleted. Please, try again.',
                    __('client')
                ));
        }

        return $this->JsonResponse
            ->success(__(
                'The {0} has been deleted.',
                __('client')
            ));
    }

    public function searchClients($characters)
    {
        $this->Authorization->skipAuthorization();

        $clients = $this->Clients->find()
            ->where(function ($exp, $q) use ($characters) {
                return $exp->or([
                    'firstname LIKE' => '%' . $characters . '%',
                    'lastname LIKE' => '%' . $characters . '%'
                ]);
            })
            ->all();

        return $this->JsonResponse->success([
            'clients' => $clients
        ]);
    }

    public function getCurrency($type = null, $conditions = null)
    {
        $currencies = new CurrenciesTable();
        $conditions = $conditions ?? ['hidden' => 0];

        if ($type === 'all')
        {
            return $currencies->find()
                ->where($conditions)
                ->all();
        }

        return $currencies->find()
            ->where($conditions)
            ->first();
    }
}
