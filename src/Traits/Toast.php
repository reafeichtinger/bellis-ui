<?php

namespace Bellis\Traits;

use Blade;

trait Toast
{
    public function toast(
        ?string $title = null,
        string $type = 'default',
        ?string $description = null,
        ?string $position = null,
        string $icon = 'info',
        ?string $css = null,
        int $timeout = 5000,
        ?string $redirectTo = null,
        bool $noProgress = false,
        ?string $progressClass = null,
    ) {
        $toast = [
            'type' => $type,
            'title' => $title,
            'description' => $description,
            'position' => $position,
            'icon' => Blade::render("<c-icon name='$icon' />"),
            'css' => $css,
            'timeout' => $timeout,
            'noProgress' => $noProgress,
            'progressClass' => $progressClass,
        ];

        $this->js('toast(' . json_encode(['toast' => $toast]) . ')');

        session()->flash('bellis.toast.title', $title);
        session()->flash('bellis.toast.description', $description);

        if ($redirectTo) {
            return $this->redirect($redirectTo, navigate: true);
        }
    }

    public function success(
        string $title,
        ?string $description = null,
        ?string $position = null,
        string $icon = 'check-circle',
        string $css = 'alert-success',
        int $timeout = 5000,
        ?string $redirectTo = null,
        bool $noProgress = false,
        ?string $progressClass = 'progress-neutral opacity-50',
    ) {
        return $this->toast($title, 'success', $description, $position, $icon, $css, $timeout, $redirectTo, $noProgress, $progressClass);
    }

    public function warning(
        string $title,
        ?string $description = null,
        ?string $position = null,
        string $icon = 'triangle-exclamation-point',
        string $css = 'alert-warning',
        int $timeout = 5000,
        ?string $redirectTo = null,
        bool $noProgress = false,
        ?string $progressClass = 'progress-neutral opacity-50',
    ) {
        return $this->toast($title, 'warning', $description, $position, $icon, $css, $timeout, $redirectTo, $noProgress, $progressClass);
    }

    public function error(
        string $title,
        ?string $description = null,
        ?string $position = null,
        string $icon = 'x-circle',
        string $css = 'alert-error',
        int $timeout = 5000,
        ?string $redirectTo = null,
        bool $noProgress = false,
        ?string $progressClass = 'progress-neutral opacity-50',
    ) {
        return $this->toast($title, 'error', $description, $position, $icon, $css, $timeout, $redirectTo, $noProgress, $progressClass);
    }

    public function info(
        string $title,
        ?string $description = null,
        ?string $position = null,
        string $icon = 'info',
        string $css = 'alert-info',
        int $timeout = 5000,
        ?string $redirectTo = null,
        bool $noProgress = false,
        ?string $progressClass = 'progress-neutral opacity-50',
    ) {
        return $this->toast($title, 'info', $description, $position, $icon, $css, $timeout, $redirectTo, $noProgress, $progressClass);
    }
}
