<?php
/**
 * Demands (Admin). The page itself is shared with Offers: templates/element/admin_listings.php
 *
 * @var \App\View\AppView $this
 */
echo $this->element('admin_listings', [
    'entity' => 'demand',
    'ctrl' => 'demands',
    'text' => [
        'list' => __('Demands List'),
        'add' => __('Add Demand'),
        'edit' => __('Edit Demand'),
        'view' => __('View Demand'),
        'search' => __('Search demands...'),
    ],
]);
