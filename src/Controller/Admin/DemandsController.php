<?php
declare(strict_types=1);

namespace App\Controller\Admin;

/**
 * Demands (Admin): every user's demands. Same actions as offers, on the demands table.
 */
class DemandsController extends OffersController
{
    protected $listing = ['model' => 'Demands', 'field' => 'demand'];
}
