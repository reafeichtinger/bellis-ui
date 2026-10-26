<?php

return [
    /**
     * Default route prefix.
     *
     * Some bellis-ui components make network request to its internal routes.
     *
     *      route_prefix => ''
     *          - Spotlight: '/bellis/spotlight'
     *          - Editor: '/bellis/upload'
     *          - ...
     *
     *      route_prefix => 'my-components'
     *          - Spotlight: '/my-components/bellis/spotlight'
     *          - Editor: '/my-components/bellis/upload'
     *          - ...
     */
    'route_prefix' => '',

    /**
     * Default iconset.
     *
     * Find your iconset on https://blade-ui-kit.com/blade-icons.
     */
    'iconset' => 'lucide',

    /**
     * Components settings
     */
    'components' => [
        'spotlight' => [
            'class' => 'App\Support\Spotlight',
        ],
    ],
];
