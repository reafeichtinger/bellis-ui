<?php

namespace Bellis\View\Components\Bellis;

class H6 extends Header
{
    public function __construct(
        public ?string $title = null,
        public ?string $titleClass = 'text-base sm:text-lg font-extrabold',
        public ?string $subtitle = null,
        public ?string $subtitleClass = 'text-sm text-base-content/65 mt-1',
        public ?string $containerClass = 'mt-6 mb-1',
        public null|bool|string $anchor = false,
        public ?bool $divider = false,
        public ?string $dividerClass = null,
        public null|bool|string $progress = null,
        public ?string $progressClass = 'progress-primary',
        // Icon
        public ?string $icon = null,
        public ?string $iconClass = null,
        // Slots
        public mixed $end = null,
    ) {
        parent::__construct(
            title: $title,
            titleClass: $titleClass,
            subtitle: $subtitle,
            subtitleClass: $subtitleClass,
            containerClass: $containerClass,
            anchor: $anchor,
            level: 'h6',
            divider: $divider,
            dividerClass: $dividerClass,
            progress: $progress,
            progressClass: $progressClass,
            // Icon
            icon: $icon,
            iconClass: $iconClass,
            // Slots
            end: $end,
        );
    }
}
