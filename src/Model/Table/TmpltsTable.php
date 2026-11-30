<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class TmpltsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('tmplts');
        $this->setDisplayField('tmplt_name');
        $this->setPrimaryKey('id');

        $this->belongsTo('Categories', [
            'foreignKey' => 'category_id',
        ]);
        $this->hasMany('Users', [
            'foreignKey' => 'tmplt_id',
        ]);
        $this->hasMany('Companies', [
            'foreignKey' => 'tmplt_id',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->notEmptyString('tmplt_name');
        $validator
            ->notEmptyString('tmplt_code');

        return $validator;
    }
}
