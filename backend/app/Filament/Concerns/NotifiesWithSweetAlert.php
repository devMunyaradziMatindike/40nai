<?php

namespace App\Filament\Concerns;

use Filament\Notifications\Notification;

trait NotifiesWithSweetAlert
{
    protected function getCreatedNotification(): ?Notification
    {
        return null;
    }

    protected function getSavedNotification(): ?Notification
    {
        return null;
    }

    protected function afterCreate(): void
    {
        session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Saved',
            'text' => 'The record was created successfully.',
        ]);
    }

    protected function afterSave(): void
    {
        $this->dispatch('swal:success', title: 'Saved', text: 'Your changes were saved successfully.');
    }
}
