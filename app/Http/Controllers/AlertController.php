<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    /**
     * Display alerts based on the user's role.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Alert::with([
            'pond',
            'sensor',
            'acknowledgedBy',
            'resolvedBy',
        ]);

        // Farmers can only view alerts from their own ponds.
        if ($user->isFarmer()) {
            $query->whereHas('pond', function ($pondQuery) use ($user) {
                $pondQuery->where('farmer_id', $user->id);
            });
        } elseif (!$user->isAdmin()) {
            abort(403);
        }

        $alerts = $query->latest()->paginate(15);

        return view('alerts.index', compact('alerts'));
    }

    /**
     * Allow farmers to acknowledge alerts from their own ponds.
     */
    public function acknowledge(Request $request, Alert $alert)
    {
        $user = $request->user();

        abort_unless($user->isFarmer(), 403);

        abort_unless(
            $alert->pond()->where('farmer_id', $user->id)->exists(),
            403
        );

        if ($alert->status !== 'active') {
            return back()->with(
                'error',
                'Only active alerts can be acknowledged.'
            );
        }

        $alert->update([
            'status' => 'acknowledged',
            'acknowledged_by' => $user->id,
            'acknowledged_at' => now(),
        ]);

        return redirect()->route('alerts.index')
            ->with('success', 'Alert acknowledged successfully.');
    }

    /**
     * Allow administrators to resolve alerts.
     */
    public function resolve(Request $request, Alert $alert)
    {
        $user = $request->user();

        abort_unless($user->isAdmin(), 403);

        if (!in_array($alert->status, ['active', 'acknowledged'])) {
            return back()->with(
                'error',
                'This alert has already been resolved.'
            );
        }

        $alert->update([
            'status' => 'resolved',
            'resolved_by' => $user->id,
            'resolved_at' => now(),
        ]);

        return redirect()->route('alerts.index')
            ->with('success', 'Alert resolved successfully.');
    }
}
