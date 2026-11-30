<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Offer extends Entity
{
    protected $_accessible = [
        "company_id" => true,
        "user_id" => true,
        "category_id" => true,
        "offer_title" => true,
        "offer_desc" => true,
        "offer_photos" => true,
        "offer_videos" => true,
        "offer_price" => true,
        "offer_currency" => true,
        "offer_configs" => true,
        "stat_created" => true,
        "stat_updated" => true,
        "rec_state" => true,

        "Companies" => true,
        "Users" => true,
        "Categories" => true,
    ];

}
