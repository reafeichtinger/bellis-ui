<?php

return [
    /**
     * Default iconset.
     *
     * Find your iconset on https://blade-ui-kit.com/blade-icons.
     */
    'iconset' => 'lucide',

    /**
     * Component specific settings.
     */
    'components' => [
        'button' => [
            // The class to use for tooltips. Can be used to hide tooltips on mobile.
            'tooltip_class' => 'tooltip', // E. g. 'lg:tooltip' – Default 'tooltip'

            // The class to use for the spinner. Use any loading-* style from daisyUI. https://daisyui.com/components/loading/
            'spinner_class' => 'loading-spinner', // E. g. 'loading-dots' – Default 'loading-spinner'
        ],

        'breadcrumbs' => [
            // The icon to use as the default separator.
            'separator_icon' => 'chevron-right',
        ],

        'carousel' => [
            // The icon to use for the previous button.
            'prev_icon' => 'chevron-left',

            // The icon to use for the next button.
            'next_icon' => 'chevron-right',
        ],
    ],
];
