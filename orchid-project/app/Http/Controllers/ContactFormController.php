<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitContactFormRequest;
use App\Mail\ContactFormSubmitted;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class ContactFormController extends Controller
{
    public function __invoke(SubmitContactFormRequest $request): JsonResponse|RedirectResponse
    {
        $contact = Contact::query()->first();
        $recipient = $contact?->email
            ?: config('mail.to.address')
            ?: config('mail.from.address');

        abort_unless($recipient, Response::HTTP_SERVICE_UNAVAILABLE, 'Contact recipient is not configured.');

        $payload = $request->safe()->only([
            'name',
            'phone',
            'email',
            'subject',
            'message',
        ]);

        try {
            Mail::to($recipient)->send(new ContactFormSubmitted(
                data: $payload,
                replyToEmail: $payload['email'],
                replyToName: $payload['name'],
            ));
        } catch (Throwable $exception) {
            Log::error('Contact form mail delivery failed.', [
                'exception' => $exception,
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Unable to send your message right now.',
                ], Response::HTTP_INTERNAL_SERVER_ERROR);
            }

            return back()
                ->withErrors(['form' => 'Unable to send your message right now.'])
                ->withInput()
                ->withFragment('contact');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Your message has been sent.',
            ]);
        }

        return back()
            ->with('contact_form_status', 'success')
            ->withFragment('contact');
    }
}
