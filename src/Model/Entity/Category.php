<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Category extends Entity
{
    protected $_accessible = [
        'company_id' => true,
        'parent_id' => true,
        'category_name' => true,
        'category_configs' => true,
        'category_priority' => true,
        'rec_state' => true,

        'company' => true,
        'parent' => true,
        'children' => true,
    ];

    protected function _getRecState($value)
    {
        return (int)$value;
    }
}
