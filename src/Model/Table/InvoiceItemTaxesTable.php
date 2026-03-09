<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * InvoiceItemTaxes Model
 *
 * @property \App\Model\Table\InvoiceItemsTable&\Cake\ORM\Association\BelongsTo $InvoiceItems
 * @property \App\Model\Table\TaxesTable&\Cake\ORM\Association\BelongsTo $Taxes
 *
 * @method \App\Model\Entity\InvoiceItemTax newEmptyEntity()
 * @method \App\Model\Entity\InvoiceItemTax newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\InvoiceItemTax> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\InvoiceItemTax get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\InvoiceItemTax findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\InvoiceItemTax patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\InvoiceItemTax> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\InvoiceItemTax|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\InvoiceItemTax saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\InvoiceItemTax>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\InvoiceItemTax>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\InvoiceItemTax>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\InvoiceItemTax> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\InvoiceItemTax>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\InvoiceItemTax>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\InvoiceItemTax>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\InvoiceItemTax> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class InvoiceItemTaxesTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('invoice_item_taxes');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('InvoiceItems', [
            'foreignKey' => 'invoice_item_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Taxes', [
            'foreignKey' => 'tax_id',
            'joinType' => 'INNER',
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
            ->nonNegativeInteger('invoice_item_id')
            ->notEmptyString('invoice_item_id');

        $validator
            ->nonNegativeInteger('tax_id')
            ->notEmptyString('tax_id');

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
        $rules->add($rules->existsIn('invoice_item_id', 'InvoiceItems'), ['errorField' => 'invoice_item_id']);
        $rules->add($rules->existsIn('tax_id', 'Taxes'), ['errorField' => 'tax_id']);

        return $rules;
    }
}
