<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use App\Model\Table\CurrenciesTable;
use Cake\Utility\Inflector;

/**
 * ItemTypes Controller
 *
 * @property \App\Model\Table\ItemTypesTable $ItemTypes
 * @method \App\Model\Entity\ItemType[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class ItemTypesController extends AppController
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
        $itemTypes = $this->paginate($this->ItemTypes);

        $this->set(compact('itemTypes'));
    }

    /**
     * View method
     *
     * @param string|null $id Item Type id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $itemType = $this->ItemTypes->get($id, [
            'contain' => ['Courses', 'Plans'],
        ]);

        $this->set(compact('itemType'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $itemType = $this->ItemTypes->newEmptyEntity();
        if ($this->request->is('post')) {
            $itemType = $this->ItemTypes->patchEntity($itemType, $this->request->getData());
            if ($this->ItemTypes->save($itemType)) {
                $this->Flash->success(__('The item type has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The item type could not be saved. Please, try again.'));
        }
        $this->set(compact('itemType'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Item Type id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $itemType = $this->ItemTypes->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $itemType = $this->ItemTypes->patchEntity($itemType, $this->request->getData());
            if ($this->ItemTypes->save($itemType)) {
                $this->Flash->success(__('The item type has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The item type could not be saved. Please, try again.'));
        }
        $this->set(compact('itemType'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Item Type id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $itemType = $this->ItemTypes->get($id);
        if ($this->ItemTypes->delete($itemType)) {
            $this->Flash->success(__('The item type has been deleted.'));
        } else {
            $this->Flash->error(__('The item type could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function getProducts($id = null)
    {
        $this->Authorization->skipAuthorization();

        $item_type = $this->ItemTypes->find()
            ->where([
                'id' => $id,
            ])
            ->first();

        $table_name = Inflector::pluralize($item_type->name);
        $entity = $this->getTableLocator()->get($table_name);

        $associations = [
            'Courses' => [],
            'Plans' => ['PlanBillingCycles' => ['BillingCycles']],
            'Products' => [],
        ];

        // products related to item type
        $items = $entity->find()
            ->contain($associations[$table_name])
            ->where([
                'hidden' => 0,
                'qty >' => 0,
            ])
            ->all();

        return $this->JsonResponse->success([
            'entity' => $table_name,
            'items' => $items,
        ]);
    }

    public function getProduct($id = null, $pid = null)
    {
        $this->Authorization->skipAuthorization();

        $data = $this->request->getData();
        $currency = $this->Currencies->get($data['currencyId']);
        $item_type = $this->ItemTypes->find()
            ->where([
                'id' => $id
            ])
            ->first();

        $table_name = Inflector::pluralize($item_type->name);
        $entity = $this->getTableLocator()->get($table_name);

        $associations = [
            'Courses' => [],
            'Plans' => ['PlanBillingCycles' => ['BillingCycles']],
            'Products' => [],
        ];

        $product = null;

        if ($table_name == 'Courses') {
            $product = $entity->find()
                ->select([
                    'id' => 'Courses.id',
                    'name' => 'Courses.name',
                    'total' => 'ROUND(Courses.total * '. $currency->exchange_rate .', 2)',
                    'hidden' => 'Courses.hidden',
                    'subtotal' => 'ROUND((Courses.total / (1 + (t.fee / 100))) * '. $currency->exchange_rate .', 2)',
                    'tax' => 'ROUND(((Courses.total / (1 + (t.fee / 100))) * t.fee / 100) * ' . $currency->exchange_rate . ', 2)',
                    'taxrate' => 't.fee',
                ])
                ->leftJoin(
                    ['t' => 'taxes'],
                    ['Courses.tax_id = t.id'],
                )
                ->where(['Courses.id' => $pid])
                ->first();
        }

        if ($table_name == 'Plans') {
            $product = $entity->find()
                ->contain($associations[$table_name])
                ->where(['id' => $pid])
                ->first();
        }

        $product->currencySymbol = $currency->symbol;
        $product->currencyCode = $currency->code;
        $product->name = __($product->name);
        $product->source = $product->getSource();

        if ($product->plan_billing_cycles)
        {
            foreach ($product->plan_billing_cycles as $pbc)
            {
                $pbc->billing_cycle->name = ucwords(__($pbc->billing_cycle->name));
            }
        }

        return $this->JsonResponse->success([
            'item' => $product
        ]);
    }

    public function processProductData()
    {
        $this->Authorization->skipAuthorization();
        $data = $this->request->getData();

        $products = $data['products'];
        $_products = [];
        $total = $sub_total = $tax_total = 0;

        $currency = $this->Currencies->find()
            ->select([
                'id',
                'name',
                'code',
                'symbol',
                'hidden',
                'exchange_rate'
            ])
            ->where(['id' => $data['currency_id']])
            ->first();

        foreach ($products as $product)
        {
            $item_type = $this->ItemTypes->get($product['type']);

            if ($item_type->name == 'Course')
            {
                $courses = $this->getTableLocator()->get('Courses');
                $item = $courses->find()
                    ->select([
                        'id' => 'Courses.id',
                        'name' => 'Courses.name',
                        'total' => 'ROUND(Courses.total * '. $currency->exchange_rate .', 2)',
                        'hidden' => 'Courses.hidden',
                        'subtotal' => 'ROUND((Courses.total / (1 + (t.fee / 100))) * '. $currency->exchange_rate .', 2)',
                        'tax' => 'ROUND(((Courses.total / (1 + (t.fee / 100))) * t.fee / 100) * ' . $currency->exchange_rate . ', 2)',
                        'taxrate' => 't.fee',
                    ])
                    ->leftJoin(
                        ['t' => 'taxes'],
                        ['Courses.tax_id = t.id'],
                    )
                    ->where(['Courses.id' => $product['id']])
                    ->first();

                if ($item)
                {
                    $_products[] = [
                        'id' => $item->id,
                        'type' => $product['type'],
                        'product' => $item,
                    ];

                    $total += $item->total;
                    $sub_total += $item->subtotal;
                    $tax_total += $item->tax;
                }
            }

            if ($item_type->name == 'Plan')
            {
                $planBillingCycles = $this->getTableLocator()->get('PlanBillingCycles');
                $item = $planBillingCycles->find()
                    ->select([
                        'id' => 'PlanBillingCycles.id',
                        'name' => 'CONCAT(p.name, " - ", bc.name)',
                        'subtotal' => 'ROUND((PlanBillingCycles.price / (1 + (t.fee / 100))) * '. $currency->exchange_rate .', 2)',
                        'tax' => 'ROUND(((PlanBillingCycles.price / (1 + (t.fee / 100))) * t.fee / 100) * ' . $currency->exchange_rate . ', 2)',
                        'total' => 'ROUND(PlanBillingCycles.price * '. $currency->exchange_rate .', 2)',
                        'taxrate' => 't.fee',
                    ])
                    ->leftJoin(
                        ['p' => 'plans'],
                        ['PlanBillingCycles.plan_id = p.id']
                    )
                    ->leftJoin(
                        ['t' => 'taxes'],
                        ['p.tax_id = t.id']
                    )
                    ->leftJoin(
                        ['bc' => 'billing_cycles'],
                        ['PlanBillingCycles.billing_cycle_id = bc.id']
                    )
                    ->where([
                        'PlanBillingCycles.id' => $product['id']
                    ])
                    ->first();

                if ($item)
                {
                    $_products[] = [
                        'id' => $item->id,
                        'type' => $product['type'],
                        'product' => $item,
                    ];

                    $total += $item->total;
                    $sub_total += $item->subtotal;
                    $tax_total += $item->tax;
                }
            }
        }

        return $this->JsonResponse->success(
            [
                'products' => $_products,
                'total' => round($total, 2),
                'sub_total' => round($sub_total, 2),
                'tax_total' => round($tax_total, 2),
                'currency' => $currency,
            ]
        );
    }
}
