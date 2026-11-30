<?php
/**
 * Offers (Admin). The page itself is shared with Demands: templates/element/admin_listings.php
 *
 * @var \App\View\AppView $this
 */
echo $this->element('admin_listings', [
    'entity' => 'offer',
    'ctrl' => 'offers',
    'text' => [
        'list' => __('Offers List'),
        'add' => __('Add Offer'),
        'edit' => __('Edit Offer'),
        'view' => __('View Offer'),
        'search' => __('Search offers...'),
    ],
]);
