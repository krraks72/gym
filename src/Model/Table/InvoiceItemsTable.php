<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\ORM\Locator\LocatorAwareTrait;

/**
 * InvoiceItems Model
 *
 * @property \App\Model\Table\InvoicesTable&\Cake\ORM\Association\BelongsTo $Invoices
 * @property \App\Model\Table\ClientsTable&\Cake\ORM\Association\BelongsTo $Clients
 * @property \App\Model\Table\InvoiceItemTaxesTable&\Cake\ORM\Association\HasMany $InvoiceItemTaxes
 *
 * @method \App\Model\Entity\InvoiceItem newEmptyEntity()
 * @method \App\Model\Entity\InvoiceItem newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\InvoiceItem> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\InvoiceItem get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\InvoiceItem findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\InvoiceItem patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\InvoiceItem> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\InvoiceItem|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\InvoiceItem saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\InvoiceItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\InvoiceItem>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\InvoiceItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\InvoiceItem> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\InvoiceItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\InvoiceItem>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\InvoiceItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\InvoiceItem> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class InvoiceItemsTable extends Table
{
    use LocatorAwareTrait;

    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('invoice_items');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Invoices', [
            'foreignKey' => 'invoice_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Clients', [
            'foreignKey' => 'client_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('InvoiceItemTaxes', [
            'dependent' => true,
            'foreignKey' => 'invoice_item_id',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->nonNegativeInteger('invoice_id')
            ->notEmptyString('invoice_id');

        $validator
            ->nonNegativeInteger('client_id')
            ->notEmptyString('client_id');

        $validator
            ->scalar('type')
            ->maxLength('type', 30)
            ->allowEmptyString('type');

        $validator
            ->nonNegativeInteger('relid')
            ->requirePresence('relid', 'create')
            ->notEmptyString('relid');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->decimal('subtotal')
            ->allowEmptyString('subtotal');

        $validator
            ->decimal('taxtotal')
            ->allowEmptyString('taxtotal');

        $validator
            ->decimal('amount')
            ->allowEmptyString('amount');

        $validator
            ->boolean('taxed')
            ->allowEmptyString('taxed');

        $validator
            ->dateTime('duedate')
            ->allowEmptyDateTime('duedate');

        $validator
            ->scalar('paymentmethod')
            ->maxLength('paymentmethod', 255)
            ->allowEmptyString('paymentmethod');

        $validator
            ->scalar('notes')
            ->allowEmptyString('notes');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('invoice_id', 'Invoices'), ['errorField' => 'invoice_id']);
        $rules->add($rules->existsIn('client_id', 'Clients'), ['errorField' => 'client_id']);

        return $rules;
    }

    public function create($payload)
    {
        $payload['invoice_item_taxes'] = [
            ['tax_id' => $payload['tax_id']]
        ];

        $taxes = $this->getTableLocator()->get('Taxes');
        $tax = $taxes->get($payload['tax_id']);

        $payload = array_merge($payload, [
            'subtotal' => round(($payload['amount'] / (1 + $tax->fee / 100)), 2),
            'taxtotal' => round(($payload['amount'] / (1 + $tax->fee / 100)) * ($tax->fee / 100), 2),
        ]);

        $invoice_item = $this->newEmptyEntity();
        $invoice_item = $this->patchEntity($invoice_item, $payload);

        if (!$this->save($invoice_item)) {
            throw new \Exception(__('Invoice item has not been saved.'));
        }

        return $invoice_item;
    }
}
