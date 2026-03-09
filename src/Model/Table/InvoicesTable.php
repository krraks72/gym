<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\I18n\FrozenTime;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Invoices Model
 *
 * @property \App\Model\Table\ClientsTable&\Cake\ORM\Association\BelongsTo $Clients
 * @property \App\Model\Table\CurrenciesTable&\Cake\ORM\Association\BelongsTo $Currencies
 * @property \App\Model\Table\InvoiceItemsTable&\Cake\ORM\Association\HasMany $InvoiceItems
 *
 * @method \App\Model\Entity\Invoice newEmptyEntity()
 * @method \App\Model\Entity\Invoice newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Invoice> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Invoice get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Invoice findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Invoice patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Invoice> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Invoice|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Invoice saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Invoice>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Invoice>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Invoice>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Invoice> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Invoice>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Invoice>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Invoice>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Invoice> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class InvoicesTable extends Table
{
    protected $InvoiceConfig;
    protected $PaymentMethods;

    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('invoices');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Clients', [
            'foreignKey' => 'client_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Currencies', [
            'foreignKey' => 'currency_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('InvoiceItems', [
            'dependent' => true,
            'cascadeCallbacks' => true,
            'foreignKey' => 'invoice_id',
        ]);

        $this->InvoiceConfig = new InvoiceConfigTable();
        $this->PaymentMethods = new PaymentMethodsTable();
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
            ->nonNegativeInteger('client_id')
            ->notEmptyString('client_id');

        $validator
            ->scalar('invoicenum')
            ->requirePresence('invoicenum', 'create')
            ->notEmptyString('invoicenum');

        $validator
            ->date('date')
            ->allowEmptyDate('date');

        $validator
            ->date('duedate')
            ->allowEmptyDate('duedate');

        $validator
            ->date('datepaid')
            ->allowEmptyDate('datepaid');

        $validator
            ->decimal('subtotal')
            ->allowEmptyString('subtotal');

        $validator
            ->decimal('taxtotal')
            ->allowEmptyString('taxtotal');

        $validator
            ->decimal('total')
            ->allowEmptyString('total');

        $validator
            ->nonNegativeInteger('currency_id')
            ->notEmptyString('currency_id');

        $validator
            ->decimal('taxrate')
            ->allowEmptyString('taxrate');

        $validator
            ->scalar('status')
            ->notEmptyString('status');

        $validator
            ->scalar('paymentmethod')
            ->maxLength('paymentmethod', 100)
            ->requirePresence('paymentmethod', 'create')
            ->notEmptyString('paymentmethod');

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
        $rules->add($rules->existsIn('client_id', 'Clients'), ['errorField' => 'client_id']);
        $rules->add($rules->existsIn('currency_id', 'Currencies'), ['errorField' => 'currency_id']);

        return $rules;
    }

    /**
     * Create a new invoice
     *
     * @param mixed $payload The data for creating the invoice
     * @return \Cake\Datasource\EntityInterface The created invoice entity
     * @throws \Exception If the invoice cannot be saved
     */
    public function create($payload)
    {
        // Generate the invoice num and update current num
        $invoice_config = $this->InvoiceConfig->find()->first();
        $invoice_num = $invoice_config->current_num + $invoice_config->increase_by;
        $invoice_config->current_num = $invoice_num;
        $this->InvoiceConfig->save($invoice_config);

        // Get the payment method name
        $payment_method = $this->PaymentMethods->find()
            ->where(['id' => (int)$payload['payment_method_id']])
            ->first()
            ->name ?? '-';

        // Add payment method name, date and invoice num into payload
        $payload['date'] = FrozenTime::today()->i18nFormat('yyyy-MM-dd');
        $payload['paymentmethod'] = $payment_method;
        $payload['invoicenum'] = sprintf(
            '%s-%s%s',
            $invoice_config->prefix,
            date('Ymd'),
            $invoice_num,
        );

        // Create empty entity and validate values
        $invoice = $this->newEmptyEntity();
        $invoice = $this->patchEntity($invoice, $payload);

        // save invoice information
        if (!$this->save($invoice)) {
            throw new \Exception(__('Invoice has not been saved.'));
        }

        // return invoice information
        return $invoice;
    }
}
