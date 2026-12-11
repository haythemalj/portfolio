<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;

class LeadAdminController extends Controller
{
    public function index()
    {
        return view('admin.leads', [
            'leads' => Lead::latest()->paginate(30),
            'total' => Lead::count(),
        ]);
    }

    public function export()
    {
        $rows = Lead::orderBy('created_at')->get(['email', 'name', 'source', 'consented_at', 'downloads']);

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['email', 'name', 'source', 'consented_at', 'downloads']);
            foreach ($rows as $r) {
                fputcsv($out, [$r->email, $r->name, $r->source, optional($r->consented_at)->toDateTimeString(), $r->downloads]);
            }
            fclose($out);
        }, 'leads-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();

        return back()->with('status', 'Sign-up removed.');
    }
}
