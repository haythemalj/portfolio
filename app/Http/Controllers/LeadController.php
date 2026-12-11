<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;

/**
 * Free guide for an email: /free-guide shows the form, a valid sign-up stores the
 * email (with consent) and opens a thank-you page with a signed download link.
 * The PDF lives in resources/lead-magnets, outside public, so it is only served
 * through that signed, time-limited link.
 */
class LeadController extends Controller
{
    public const SOURCE = 'found-quick-start';
    public const FILE = 'lead-magnets/found-quick-start.pdf';

    public function show()
    {
        return view('free-guide.show');
    }

    public function store(Request $request)
    {
        // Honeypot: real visitors never see or fill the "website" field.
        if (filled($request->input('website'))) {
            return redirect()->route('free-guide.show');
        }

        $data = $request->validate([
            'name' => 'nullable|string|max:120',
            'email' => 'required|email:rfc|max:180',
            'consent' => 'accepted',
        ], [
            'consent.accepted' => 'Please tick the box so I can send you the guide.',
        ]);

        $lead = Lead::firstOrNew(['email' => mb_strtolower(trim($data['email'])), 'source' => self::SOURCE]);
        if (filled($data['name'] ?? null)) {
            $lead->name = trim($data['name']);
        }
        $lead->consented_at = now();
        $lead->save();

        // Id only, never the email address.
        Log::info('New free guide sign-up.', ['id' => $lead->id]);

        return redirect()->to(URL::temporarySignedRoute('free-guide.thanks', now()->addDays(7), ['lead' => $lead->id]));
    }

    public function thanks(Request $request, Lead $lead)
    {
        return view('free-guide.thanks', [
            'downloadUrl' => URL::temporarySignedRoute('free-guide.download', now()->addDays(7), ['lead' => $lead->id]),
        ]);
    }

    public function download(Lead $lead)
    {
        $lead->increment('downloads');

        return response()->download(resource_path(self::FILE), 'Found-Quick-Start-AH-Web-Design.pdf', [
            'Content-Type' => 'application/pdf',
            'X-Robots-Tag' => 'noindex, nofollow',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
