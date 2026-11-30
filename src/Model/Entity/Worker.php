<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Worker extends Entity
{
    protected $_accessible = [
        'category_id' => true,
        'tmplt_id' => true,
        'worker_name' => true,
        'worker_shortdesc' => true,
        'worker_cv' => true,
        'worker_photo' => true,
        'worker_mobile' => true,
        'worker_email' => true,
        'worker_country' => true,
        'worker_city' => true,
        'worker_address' => true,
        'worker_configs' => true,
        'stat_created' => true,
        'stat_updated' => true,
        'rec_state' => true,
        'category' => true,
        'tmplt' => true,
    ];

    protected function _getRecState($value)
    {
        return (int)$value;
    }
}
