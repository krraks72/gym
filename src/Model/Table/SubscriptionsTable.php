<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Subscriptions Model
 *
 * @property \App\Model\Table\ClientsTable&\Cake\ORM\Association\BelongsTo $Clients
 * @property \App\Model\Table\OrdersTable&\Cake\ORM\Association\BelongsTo $Orders
 *
 * @method \App\Model\Entity\Subscription newEmptyEntity()
 * @method \App\Model\Entity\Subscription newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Subscription[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Subscription get($primaryKey, $options = [])
 * @method \App\Model\Entity\Subscription findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Subscription patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Subscription[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Subscription|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Subscription saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Subscription[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Subscription[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Subscription[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Subscription[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class SubscriptionsTable extends Table
{
    protected $PlanBillingCycles;

    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('subscriptions');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Clients', [
            'foreignKey' => 'client_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('PlanBillingCycles', [
            'foreignKey' => 'plan_billing_cycles_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Orders', [
            'foreignKey' => 'order_id',
            'joinType' => 'INNER',
        ]);

        $this->PlanBillingCycles = new PlanBillingCyclesTable();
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
            ->nonNegativeInteger('plan_billing_cycles_id')
            ->notEmptyString('plan_billing_cycles_id');

        $validator
            ->nonNegativeInteger('order_id')
            ->notEmptyString('order_id');

        $validator
            ->date('registerdate')
            ->allowEmptyDate('registerdate');

        $validator
            ->scalar('status')
            ->notEmptyString('status');

        $validator
            ->date('nextduedate')
            ->allowEmptyDate('nextduedate');

        $validator
            ->date('nextinvoicedate')
            ->allowEmptyDate('nextinvoicedate');

        $validator
            ->decimal('amount')
            ->allowEmptyString('amount');

        $validator
            ->integer('autorenew')
            ->allowEmptyString('autorenew');

        $validator
            ->date('terminationdate')
            ->allowEmptyDate('terminationdate');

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
        $rules->add($rules->existsIn('plan_billing_cycles_id', 'PlanBillingCycles'), ['errorField' => 'plan_billing_cycles_id']);
        $rules->add($rules->existsIn('order_id', 'Orders'), ['errorField' => 'order_id']);

        return $rules;
    }

    /**
     * Create a new subscription
     *
     * @param array $payload The payload containing the subscription data.
     * @return \Cake\Datasource\EntityInterface The saved subscription entity.
     * @throws \Exception If the subscription failed to save.
     */
    public function create($payload)
    {
        // Create empty entity and validate values
        $subscription = $this->newEmptyEntity();
        $subscription = $this->patchEntity($subscription, $payload);

        // Save subscription information
        if (!$this->save($subscription)) {
            throw new \Exception('Subscription has been not saved.');
        }

        // Return subscription information
        return $this->find()
            ->contain([
                'PlanBillingCycles' => [
                    'Plans',
                    'BillingCycles'
                ],
            ])
            ->where([
                'Subscriptions.id' => $subscription->id,
            ])
            ->first();
    }
}
