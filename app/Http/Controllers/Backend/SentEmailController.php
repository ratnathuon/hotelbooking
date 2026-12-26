<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\SentEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class SentEmailController extends Controller
{
    public function index(Request $request): View
    {
        $emails = SentEmail::latest()->get();

        $selectedEmail = $request->filled('email')
            ? $emails->firstWhere('id', (int) $request->input('email'))
            : $emails->first();

        return view('backend.emails.index', [
            'emails' => $emails,
            'selectedEmail' => $selectedEmail,
        ]);
    }

    public function preview(SentEmail $sentEmail): Response
    {
        $html = $sentEmail->html_body;

        if (str_contains($html, '<head>')) {
            $html = str_replace('<head>', '<head><base target="_top">', $html);
        } else {
            $html = '<base target="_top">'.$html;
        }

        return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
    }

    public function clear(): RedirectResponse
    {
        SentEmail::query()->delete();

        return redirect()
            ->route('backend.emails.index')
            ->with('status', 'Cleared all logged sent emails.');
    }
}
