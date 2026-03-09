<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use App\Model\Table\CurrenciesTable;

/**
 * PlanBillingCycles Controller
 *
 * @property \App\Model\Table\PlanBillingCyclesTable $PlanBillingCycles
 * @method \App\Model\Entity\PlanBillingCycle[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class PlanBillingCyclesController extends AppController
{
    protected $Currencies;

    public function initialize(): void
    {
        parent::initialize();
        $this->Currencies = new CurrenciesTable();
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
//        $this->paginate = [
//            'contain' => ['Plans', 'BillingCycles'],
//        ];
//        $planBillingCycles = $this->paginate($this->PlanBillingCycles);
//
//        $this->set(compact('planBillingCycles'));
    }

    /**
     * View method
     *
     * @param string|null $id Plan Billing Cycle id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
//        $planBillingCycle = $this->PlanBillingCycles->get($id, [
//            'contain' => ['Plans', 'BillingCycles', 'PlanBillingCycleCourses'],
//        ]);
//
//        $this->set(compact('planBillingCycle'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
//        $planBillingCycle = $this->PlanBillingCycles->newEmptyEntity();
//        if ($this->request->is('post')) {
//            $planBillingCycle = $this->PlanBillingCycles->patchEntity($planBillingCycle, $this->request->getData());
//            if ($this->PlanBillingCycles->save($planBillingCycle)) {
//                $this->Flash->success(__('The plan billing cycle has been saved.'));
//
//                return $this->redirect(['action' => 'index']);
//            }
//            $this->Flash->error(__('The plan billing cycle could not be saved. Please, try again.'));
//        }
//        $plans = $this->PlanBillingCycles->Plans->find('list', ['limit' => 200])->all();
//        $billingCycles = $this->PlanBillingCycles->BillingCycles->find('list', ['limit' => 200])->all();
//        $this->set(compact('planBillingCycle', 'plans', 'billingCycles'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Plan Billing Cycle id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
//        $planBillingCycle = $this->PlanBillingCycles->get($id, [
//            'contain' => [],
//        ]);
//        if ($this->request->is(['patch', 'post', 'put'])) {
//            $planBillingCycle = $this->PlanBillingCycles->patchEntity($planBillingCycle, $this->request->getData());
//            if ($this->PlanBillingCycles->save($planBillingCycle)) {
//                $this->Flash->success(__('The plan billing cycle has been saved.'));
//
//                return $this->redirect(['action' => 'index']);
//            }
//            $this->Flash->error(__('The plan billing cycle could not be saved. Please, try again.'));
//        }
//        $plans = $this->PlanBillingCycles->Plans->find('list', ['limit' => 200])->all();
//        $billingCycles = $this->PlanBillingCycles->BillingCycles->find('list', ['limit' => 200])->all();
//        $this->set(compact('planBillingCycle', 'plans', 'billingCycles'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Plan Billing Cycle id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
//        $this->request->allowMethod(['post', 'delete']);
//        $planBillingCycle = $this->PlanBillingCycles->get($id);
//        if ($this->PlanBillingCycles->delete($planBillingCycle)) {
//            $this->Flash->success(__('The plan billing cycle has been deleted.'));
//        } else {
//            $this->Flash->error(__('The plan billing cycle could not be deleted. Please, try again.'));
//        }
//
//        return $this->redirect(['action' => 'index']);
    }

    public function item($id = null)
    {
        $this->Authorization->skipAuthorization();
        $data = $this->request->getData();
        $currency = $this->Currencies->get($data['currencyId']);

        $pbc = $this->PlanBillingCycles->find()
            ->select([
                'id' => 'PlanBillingCycles.id',
                'price' => 'ROUND(PlanBillingCycles.price * '. $currency->exchange_rate .', 2)',
                'status' => 'PlanBillingCycles.status',
                'subtotal' => 'ROUND((PlanBillingCycles.price / (1 + (t.fee / 100))) * '. $currency->exchange_rate .', 2)',
                'tax' => 'ROUND(((PlanBillingCycles.price / (1 + (t.fee / 100))) * t.fee / 100) * '. $currency->exchange_rate .', 2)',
                'total' => 'ROUND(PlanBillingCycles.price * '. $currency->exchange_rate .', 2)',
                'taxrate' => 't.fee',
            ])
            ->leftJoin(
                ['p' => 'plans'],
                ['PlanBillingCycles.plan_id = p.id']
            )
            ->leftJoin(
                ['t' => 'taxes'],
                ['p.tax_id = t.id'],
            )
            ->where(['PlanBillingCycles.id' => $id])
            ->first();

        $pbc->currencySymbol = $currency->symbol;
        $pbc->currencyCode = $currency->code;

        return $this->JsonResponse->success([
            'item' => $pbc
        ]);
    }
}
