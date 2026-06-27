<?php

namespace App\Traits;

trait HasAlerts
{
    public function toast(string $type, string $title, string $message = ''): void
    {
        $this->dispatch('toast', [
            'type' => $type,
            'title' => $title,
            'message' => $message
        ]);
    }
}
