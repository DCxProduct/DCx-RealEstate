<?php

// Shared display order for the sidebar and the Add/Edit Role permission menus.
// Permission actions, routes and stored grants remain in admin_permissions.php.
return [
    'workspace' => ['Workspace', [
        'land_price_map', 'rentals', 'other_rentals', 'appointments', 'subscriptions', 'payments',
    ]],
    'property_settings' => ['Property Settings', [
        'property_types', 'rental_types', 'amenities', 'plans', 'contract_types',
    ]],
    'settings' => ['Settings', [
        'geo_locations', 'users', 'admins', 'roles', 'testimonials', 'settings',
    ]],
];
