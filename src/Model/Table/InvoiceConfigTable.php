<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * InvoiceConfig Model
 *
 * @method \App\Model\Entity\InvoiceConfig newEmptyEntity()
 * @method \App\Model\Entity\InvoiceConfig newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\InvoiceConfig[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\InvoiceConfig get($primaryKey, $options = [])
 * @method \App\Model\Entity\InvoiceConfig findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\InvoiceConfig patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\InvoiceConfig[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\InvoiceConfig|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\InvoiceConfig saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\InvoiceConfig[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\InvoiceConfig[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\InvoiceConfig[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\InvoiceConfig[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class InvoiceConfigTable extends Table
{
    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('invoice_config');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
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
            ->scalar('prefix')
            ->maxLength('prefix', 100)
            ->requirePresence('prefix', 'create')
            ->notEmptyString('prefix');

        $validator
            ->integer('increase_by')
            ->allowEmptyString('increase_by');

        $validator
            ->integer('current_num')
            ->allowEmptyString('current_num');

        return $validator;
    }
}
