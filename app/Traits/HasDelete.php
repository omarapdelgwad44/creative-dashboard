<?php

namespace App\Traits;

trait HasDelete
{
    public function confirmDelete(int $id, string $message, string $title, string $confirmButtonText, string $cancelButtonText, string $icon, string $callback): void
    {
        $this->dispatch('show-confirm-delete', [
            'id'                => $id,
            'componentId'       => $this->getId(),
            'callback'          => $callback,
            'message'           => $message,
            'title'             => $title,
            'confirmButtonText' => $confirmButtonText,
            'cancelButtonText'  => $cancelButtonText,
            'icon'              => $icon,
        ]);
    }
}
