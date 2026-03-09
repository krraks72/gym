<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ServicesStatus Model
 *
 * @method \App\Model\Entity\ServicesStatus newEmptyEntity()
 * @method \App\Model\Entity\ServicesStatus newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ServicesStatus> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ServicesStatus get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ServicesStatus findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ServicesStatus patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ServicesStatus> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ServicesStatus|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ServicesStatus saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ServicesStatus>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ServicesStatus>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ServicesStatus>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ServicesStatus> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ServicesStatus>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ServicesStatus>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ServicesStatus>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ServicesStatus> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ServicesStatusTable extends Table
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

        $this->setTable('services_status');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');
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
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('type')
            ->maxLength('type', 255)
            ->requirePresence('type', 'create')
            ->notEmptyString('type');

        $validator
            ->boolean('status')
            ->allowEmptyString('status');

        return $validator;
    }
}
