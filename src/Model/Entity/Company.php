<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Company extends Entity
{
    protected $_accessible = [
        "category_id" => true,
        "tmplt_id" => true,
        "company_name" => true,
        "company_shortdesc" => true,
        "company_desc" => true,
        "company_logo" => true,
        "company_mobile" => true,
        "company_phone" => true,
        "company_email" => true,
        "company_country" => true,
        "company_city" => true,
        "company_address" => true, 
        "company_isregistered" => true,
        "company_verified" => true,
        "company_certificates" => true,
        "company_rate" => true,
        "company_configs" => true,
        "stat_created" => true,
        "stat_updated" => true,
        "rec_state" => true, 
    ];

    protected function _getRecState($value)
    {
        return (int)$value;
    }
}
