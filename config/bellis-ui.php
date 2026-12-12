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
        'shared' => [
            // The icon to use for the info popover on various input components.
            'info_icon' => 'circle-question-mark',
        ],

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

        'dropdown' => [
            // The icon to use as the default trigger.
            'trigger_icon' => 'chevron-down',
        ],

        'fab' => [
            // The class to use for the spinner. Use any loading-* style from daisyUI. https://daisyui.com/components/loading/
            'spinner_class' => 'loading-spinner', // E. g. 'loading-dots' – Default 'loading-spinner'
        ],

        'fab_item' => [
            // The class to use for tooltips. Can be used to hide tooltips on mobile.
            'tooltip_class' => 'tooltip', // E. g. 'lg:tooltip' – Default 'tooltip'

            // The class to use for the spinner. Use any loading-* style from daisyUI. https://daisyui.com/components/loading/
            'spinner_class' => 'loading-spinner', // E. g. 'loading-dots' – Default 'loading-spinner'
        ],

        'menu_item' => [
            // The class to use for tooltips. Can be used to hide tooltips on mobile.
            'tooltip_class' => 'tooltip', // E. g. 'lg:tooltip' – Default 'tooltip'

            // The class to use for the spinner. Use any loading-* style from daisyUI. https://daisyui.com/components/loading/
            'spinner_class' => 'loading-spinner', // E. g. 'loading-dots' – Default 'loading-spinner'
        ],

        'stat' => [
            // The class to use for tooltips. Can be used to hide tooltips on mobile.
            'tooltip_class' => 'tooltip', // E. g. 'lg:tooltip' – Default 'tooltip'
        ],

        'swap' => [
            // The icon to use for the true state.
            'true_icon' => 'sun',

            // The icon to use for the false state.
            'false_icon' => 'moon',
        ],

        'theme_toggle' => [
            // The icon to use for the light theme.
            'light_icon' => 'sun',

            // The icon to use for the dark theme.
            'dark_icon' => 'moon',
        ],

        'validation' => [
            // The icon to use for the dismiss button.
            'dismiss_icon' => 'x',
        ],
    ],
];
