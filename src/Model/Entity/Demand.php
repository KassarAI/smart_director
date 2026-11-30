<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Demand extends Entity
{
    protected $_accessible = [
        "company_id" => true,
        "user_id" => true,
        "category_id" => true,
        "demand_title" => true,
        "demand_desc" => true,
        "demand_photos" => true,
        "demand_videos" => true,
        "demand_price" => true,
        "demand_currency" => true,
        "demand_configs" => true,
        "stat_created" => true,
        "stat_updated" => true,
        "rec_state" => true,

        "Companies" => true,
        "Users" => true,
        "Categories" => true,
    ];

}
