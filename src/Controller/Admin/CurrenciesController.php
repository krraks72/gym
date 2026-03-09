<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Http\Exception\NotFoundException;

/**
 * Currencies Controller
 *
 * @property \App\Model\Table\CurrenciesTable $Currencies
 * @method \App\Model\Entity\Currency[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class CurrenciesController extends AppController
{
    protected $session;
//    protected $user;

    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setTemplatePath('app/admin/Payments/Currencies');
        $this->session = $this->request->getSession();
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $currency = $this->Currencies->newEmptyEntity();
        $this->Authorization->authorize($currency);
        $currencies = $this->Currencies->find();
        $this->set(compact('currencies'));
    }

    /**
     * View method
     *
     * @param string|null $id Currency id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $currency = $this->Currencies->get($id, [
            'contain' => ['Invoices', 'Orders'],
        ]);

        $this->set(compact('currency'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $currency = $this->Currencies->newEmptyEntity();
        $this->Authorization->authorize($currency);
        $currencies = $this->Currencies->find()->all();

        if ($this->request->is('post'))
        {
            $data = $this->request->getData();

            $currency = $this->Currencies->patchEntity($currency, $data);
            if ($currency->hasErrors())
            {
                return $this->processEntityErrors($currency);
            }

            if (!$currencies->count())
            {
                $currency->hidden = false;
            }

            $currency = $this->Currencies->save($currency);
            if ($currency)
            {

                $this->Flash->adminSuccess(__(
                    'The {0} {1} has been created.',
                    __('currency'),
                    strtoupper($currency->name)
                ));

                return $this->redirect([
                    'action' => 'index',
                    '?' => ['lang' => $this->session->read('lang')]
                ]);
            }

            $this->Flash->adminError(__(
                'The {0} could not be created. Please try again.',
                __('currency')
            ));
            return $this->redirect($this->referer());
        }

        $this->set(compact('currency', 'currencies'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Currency id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $currency = $this->Currencies->find()
            ->where([
                'id' => $id
            ])
            ->first();
        $currency = $currency ?? $this->Currencies->newEmptyEntity();

        $currency = $this->getEntityOrResponse(
            $currency,
            'edit',
            __('role')
        );

        if ($currency instanceof \Cake\Http\Response)
        {
            return $currency;
        }

        $currencies = $this->Currencies->find()->all();

        if ($this->request->is(['patch', 'post', 'put']))
        {
            $data = $this->request->getData();

            $currency = $this->Currencies->patchEntity($currency, $data);
            if ($currency->hasErrors())
            {
                return $this->processEntityErrors($currency, false);
            }

            /**
             * The following condition has been commented out because
             * when the first currency is created, it will have a default 'hidden' value of 'false'.
             */
//            if ($currencies->first()->hidden)
//            {
//                dd(':D');
//            }

            $currency = $this->Currencies->save($currency);
            if ($currency)
            {
                $this->Flash->adminSuccess(__(
                    'The {0} has been updated.',
                    __('currency')
                ));

                return $this->JsonResponse->success();
            }

            $this->Flash->adminError(__(
                'The {0} could not be updated. Please try again.',
                __('currency')
            ));
            return $this->JsonResponse->success();
        }

        $this->set(compact('currency', 'currencies'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Currency id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $currency = $this->Currencies->find()
            ->where(['id' => $id])
            ->contain(['Orders', 'Invoices'])
            ->first();
        $currency =  $currency ?? $this->Currencies->newEmptyEntity();

        $currency = $this->getEntityOrResponse(
            $currency,
            'delete',
            __('currency')
        );

        if ($currency instanceof \Cake\Http\Response)
        {
            return $currency;
        }

        $currencies = $this->Currencies->find()->all();

        if ($currencies->first()->id == $currency->id && $currencies->count() != 1)
        {
            return $this->JsonResponse
                ->failure(CANNOT_DELETE_INITIAL_CURRENCY_MESSAGE);
        }

        if ($currency->orders)
        {
            return $this->JsonResponse
                ->failure(__(CURRENCY_ORDERS_ASSOCIATED_CANNOT_DELETE));
        }

        if ($currency->invoices)
        {
            return $this->JsonResponse
                ->failure(__(CURRENCY_INVOICES_ASSOCIATED_CANNOT_DELETE));
        }

        if (!$this->Currencies->delete($currency))
        {
            return $this->JsonResponse
                ->failure(__(
                    'The {0} could not be deleted. Please, try again.',
                    __('currency')
                ));
        }

        return $this->JsonResponse
            ->success(__(
                'The {0} has been deleted.',
                __('currency')
            ));
    }

    public function beforeFilter(\Cake\Event\EventInterface $event): void
    {
        parent::beforeFilter($event);

        $actions_unauthenticated = [
            'setSessionDefaultCurrency',
        ];

        $this->Authentication->addUnauthenticatedActions($actions_unauthenticated);
    }

    /**
     * Set Session Default Currency
     *
     * @param string|null $id Currency id.
     * @return \Cake\Http\Response|null Redirects on success, null otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function setSessionDefaultCurrency($id = null): ?\Cake\Http\Response
    {
        $this->Authorization->skipAuthorization();

        $currency = $this->Currencies->find()
            ->where(['id' => $id])
            ->first();

        $this->session->write('DefaultCurrency', $currency);

        return $this->JsonResponse->success();
    }


//    public function searchCurrency($id)
//    {
//        $this->Authorization->skipAuthorization();
//
//        $currency = $this->Currencies->find()
//            ->where(['id' => $id])
//            ->first();
//
//        return $this->JsonResponse->success([
//            'currency' => $currency
//        ]);
//    }
}
