<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Trainers Model
 *
 * @property \App\Model\Table\DocumentTypesTable&\Cake\ORM\Association\BelongsTo $DocumentTypes
 * @property \App\Model\Table\CoursesTable&\Cake\ORM\Association\HasMany $Courses
 *
 * @method \App\Model\Entity\Trainer newEmptyEntity()
 * @method \App\Model\Entity\Trainer newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Trainer[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Trainer get($primaryKey, $options = [])
 * @method \App\Model\Entity\Trainer findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Trainer patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Trainer[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Trainer|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Trainer saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Trainer[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Trainer[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Trainer[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Trainer[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class TrainersTable extends Table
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

        $this->setTable('trainers');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('DocumentTypes', [
            'foreignKey' => 'document_type_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('Courses', [
            'foreignKey' => 'trainer_id',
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
            ->scalar('firstname')
            ->maxLength('firstname', 100)
            ->requirePresence('firstname', 'create')
            ->notEmptyString('firstname');

        $validator
            ->scalar('lastname')
            ->maxLength('lastname', 100)
            ->requirePresence('lastname', 'create')
            ->notEmptyString('lastname');

        $validator
            ->email('email')
            ->requirePresence('email', 'create')
            ->notEmptyString('email')
            ->add('email', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('phonenumber')
            ->maxLength('phonenumber', 50)
            ->allowEmptyString('phonenumber');

        $validator
            ->nonNegativeInteger('document_type_id')
            ->notEmptyString('document_type_id');

        $validator
            ->scalar('document')
            ->maxLength('document', 50)
            ->requirePresence('document', 'create')
            ->notEmptyString('document');

        $validator
            ->scalar('country')
            ->maxLength('country', 50)
            ->allowEmptyString('country');

        $validator
            ->scalar('state')
            ->maxLength('state', 50)
            ->allowEmptyString('state');

        $validator
            ->scalar('city')
            ->maxLength('city', 50)
            ->allowEmptyString('city');

        $validator
            ->scalar('address1')
            ->maxLength('address1', 50)
            ->allowEmptyString('address1');

        $validator
            ->scalar('address2')
            ->maxLength('address2', 50)
            ->allowEmptyString('address2');

        $validator
            ->date('birthday')
            ->allowEmptyDate('birthday');

        $validator
            ->boolean('hidden');

        $validator
            ->scalar('picture')
            ->allowEmptyString('picture');

        $validator
            ->requirePresence('social_networks', 'create')
            ->add('social_networks', 'required', [
                'rule' => function ($value, array $context) {
                    $data = json_decode($value);
                    foreach ($data as $key => $val)
                    {
                        if (!in_array($key, SOCIAL_NETWORKS))
                        {
                            return false;
                        }
                    }
                    return true;
                },
            ]);

        $validator
            ->allowEmptyFile('avatar')
            ->add('avatar', [
                'mime' => [
                    'rule' => function ($value, $context) {
                        $mime = strtolower($value->getClientMediaType());
                        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                        return in_array($mime, $allowedMimeTypes);
                    },
                    'message' => 'The uploaded file must be of image type such as png, jpg, jpeg.'
                ],
                'filesize' => [
                    'rule' => function ($value) {
                        if ($value->getSize() > 2097152) {
                            return false;
                        }
                        return true;
                    },
                    'message' => 'Image file size must be less than 2MB'
                ],
            ]);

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
        $rules->add($rules->isUnique(['email']), ['errorField' => 'email']);
        $rules->add($rules->existsIn('document_type_id', 'DocumentTypes'), ['errorField' => 'document_type_id']);

        return $rules;
    }
}
