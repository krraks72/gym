<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Http\Exception\NotFoundException;

/**
 * Taxes Controller
 *
 * @property \App\Model\Table\TaxesTable $Taxes
 * @method \App\Model\Entity\Tax[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class TaxesController extends AppController
{
    protected $session;

    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setTemplatePath('app/admin/Payments/Taxes');
        $this->session = $this->request->getSession();
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $tax = $this->Taxes->newEmptyEntity();
        $this->Authorization->authorize($tax);
        $taxes = $this->Taxes->find();
        $this->set(compact('taxes'));
    }

    /**
     * View method
     *
     * @param string|null $id Tax id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $tax = $this->Taxes->get($id, [
            'contain' => ['ClassTaxes', 'PlanTaxes'],
        ]);

        $this->set(compact('tax'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $tax = $this->Taxes->newEmptyEntity();
        $this->Authorization->authorize($tax);

        if ($this->request->is('post'))
        {
            $data = $this->request->getData();
            $tax = $this->Taxes->patchEntity($tax, $data);

            if ($tax->hasErrors())
            {
                return $this->processEntityErrors($tax);
            }

            if ($this->Taxes->save($tax))
            {
                $this->Flash->adminSuccess(__(
                    'The {0} {1} has been created.',
                    __('tax'),
                    strtoupper($tax->name)
                ));

                return $this->redirect([
                    'action' => 'index',
                    '?' => ['lang' => $this->session->read('lang')]
                ]);
            }

            $this->Flash->adminError(__(
                'The {0} could not be created. Please try again.',
                __('tax')
            ));
            return $this->redirect($this->referer());
        }

        $this->set(compact('tax'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Tax id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $tax = $this->Taxes->find()
            ->where([
                'id' => $id
            ])
            ->first();
        $tax = $tax ?? $this->Taxes->newEmptyEntity();

        $tax = $this->getEntityOrResponse(
            $tax,
            'edit',
            __('tax')
        );

        if ($tax instanceof \Cake\Http\Response)
        {
            return $tax;
        }

        if ($this->request->is(['patch', 'post', 'put']))
        {
            $data = $this->request->getData();

            $tax = $this->Taxes->patchEntity($tax, $data);
            if ($tax->hasErrors())
            {
                return $this->processEntityErrors($tax, false);
            }

            if ($this->Taxes->save($tax))
            {
                $this->Flash->adminSuccess(__(
                    'The {0} has been updated.',
                    __('tax')
                ));

                return $this->JsonResponse->success();
            }

            $this->Flash->adminError(__(
                'The {0} could not be updated. Please try again.',
                __('tax')
            ));
            return $this->JsonResponse->success();
        }

        $this->set(compact('tax'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Tax id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $tax = $this->Taxes->find()
            ->contain(['Plans', 'Courses'])
            ->where(['id' => $id])
            ->first();
        $tax =  $tax ?? $this->Taxes->newEmptyEntity();

        $tax = $this->getEntityOrResponse($tax, 'delete', __('tax'));
        if ($tax instanceof \Cake\Http\Response) return $tax;

        if ($tax->plans || $tax->courses) return $this->JsonResponse->failure(
            __(PLANS_COURSES_TAXES_ASSOCIATED_CANNOT_DELETE)
        );

        if (!$this->Taxes->delete($tax))
        {
            return $this->JsonResponse
                ->failure(__(
                    'The {0} could not be deleted. Please, try again.',
                    __('tax')
                ));
        }

        return $this->JsonResponse
        ->success(__(
            'The {0} has been deleted.',
            __('tax')
        ));
    }
}
