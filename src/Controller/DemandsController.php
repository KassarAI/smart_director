<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Demands (Frontend): a signed-in user's own demands. Same actions as offers, on the demands table.
 */
class DemandsController extends OffersController
{
    protected $listing = ['model' => 'Demands', 'field' => 'demand'];
}
