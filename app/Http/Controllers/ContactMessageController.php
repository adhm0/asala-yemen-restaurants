<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Services\ContactMessageService;
use Illuminate\Http\RedirectResponse;

class ContactMessageController extends Controller
{
    public function store(StoreContactMessageRequest $request, ContactMessageService $messages): RedirectResponse
    {
        $messages->store($request->validated());

        return back()->with('status', 'message-sent');
    }
}
