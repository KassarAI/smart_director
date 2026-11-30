<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Demands: what a company is looking for. Shares its shape with OffersTable.
 */
class DemandsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('demands');
        $this->setDisplayField('demand_title');
        $this->setPrimaryKey('id');

        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
        ]);
        $this->belongsTo('Categories', [
            'foreignKey' => 'category_id',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->requirePresence('demand_title', 'create')
            ->notEmptyString('demand_title', __('Please enter a title'))
            ->maxLength('demand_title', 255)
            ->requirePresence('company_id', 'create')
            ->requirePresence('user_id', 'create');

        return $validator;
    }
}
