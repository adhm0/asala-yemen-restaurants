<?php

namespace App\Services;

use App\Models\ContactMessage;

class ContactMessageService
{
    /**
     * Store a visitor inquiry from the contact form.
     *
     * @param  array{name: string, email: string, phone?: ?string, subject?: ?string, message: string}  $data
     */
    public function store(array $data): ContactMessage
    {
        return ContactMessage::create($data);
    }

    public function markAsRead(ContactMessage $message): void
    {
        $message->update(['is_read' => true]);
    }
}
