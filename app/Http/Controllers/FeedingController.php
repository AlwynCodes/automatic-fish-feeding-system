<?php

namespace App\Http\Controllers;

use App\Models\FeedingRecord;
use App\Models\FeedingSchedule;
use App\Models\Pond;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FeedingController extends Controller
{
    /**
     * Display feeding schedules and feeding records.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $pondsQuery = Pond::query();

        if ($user->isFarmer()) {
            $pondsQuery->where('farmer_id', $user->id);
        }

        $ponds = $pondsQuery->orderBy('pond_name')->get();

        $pondIds = $ponds->pluck('id');

        $schedules = FeedingSchedule::with('pond')
            ->whereIn('pond_id', $pondIds)
            ->latest()
            ->get();

        $records = FeedingRecord::with(['pond', 'feedingSchedule', 'recordedBy'])
            ->whereIn('pond_id', $pondIds)
            ->latest('fed_at')
            ->paginate(10);

        return view('feeding.index', compact(
            'ponds',
            'schedules',
            'records'
        ));
    }

    /**
     * Show the form for creating a feeding schedule.
     */
    public function createSchedule()
    {
        $ponds = $this->getAccessiblePonds();

        return view('feeding.schedules.create', compact('ponds'));
    }

    /**
     * Store a new feeding schedule.
     */
    public function storeSchedule(Request $request)
    {
        $validated = $request->validate([
            'pond_id' => ['required', 'exists:ponds,id'],
            'schedule_name' => ['required', 'string', 'max:255'],
            'feed_type' => ['required', 'string', 'max:255'],
            'feed_amount_kg' => ['required', 'numeric', 'gt:0'],
            'scheduled_time' => ['required', 'date_format:H:i'],
            'days_of_week' => ['nullable', 'array'],
            'days_of_week.*' => [
                'string',
                Rule::in([
                    'Monday',
                    'Tuesday',
                    'Wednesday',
                    'Thursday',
                    'Friday',
                    'Saturday',
                    'Sunday',
                ]),
            ],
            'notes' => ['nullable', 'string'],
        ]);

        $this->authorizePond($validated['pond_id']);

        FeedingSchedule::create($validated);

        return redirect()
            ->route('feeding.index')
            ->with('success', 'Feeding schedule created successfully.');
    }

    /**
     * Show the form for editing a feeding schedule.
     */
    public function editSchedule(FeedingSchedule $schedule)
    {
        $this->authorizePond($schedule->pond_id);

        $ponds = $this->getAccessiblePonds();

        return view('feeding.schedules.edit', compact(
            'schedule',
            'ponds'
        ));
    }

    /**
     * Update a feeding schedule.
     */
    public function updateSchedule(Request $request, FeedingSchedule $schedule)
    {
        $this->authorizePond($schedule->pond_id);

        $validated = $request->validate([
            'pond_id' => ['required', 'exists:ponds,id'],
            'schedule_name' => ['required', 'string', 'max:255'],
            'feed_type' => ['required', 'string', 'max:255'],
            'feed_amount_kg' => ['required', 'numeric', 'gt:0'],
            'scheduled_time' => ['required', 'date_format:H:i'],
            'days_of_week' => ['nullable', 'array'],
            'days_of_week.*' => [
                'string',
                Rule::in([
                    'Monday',
                    'Tuesday',
                    'Wednesday',
                    'Thursday',
                    'Friday',
                    'Saturday',
                    'Sunday',
                ]),
            ],
            'is_active' => ['required', 'boolean'],
            'notes' => ['nullable', 'string'],
        ]);

        $this->authorizePond($validated['pond_id']);

        $schedule->update($validated);

        return redirect()
            ->route('feeding.index')
            ->with('success', 'Feeding schedule updated successfully.');
    }

    /**
     * Delete a feeding schedule.
     */
    public function destroySchedule(FeedingSchedule $schedule)
    {
        $this->authorizePond($schedule->pond_id);

        $schedule->delete();

        return redirect()
            ->route('feeding.index')
            ->with('success', 'Feeding schedule deleted successfully.');
    }

    /**
     * Show the form for recording an actual feeding activity.
     */
    public function createRecord()
    {
        $ponds = $this->getAccessiblePonds();

        return view('feeding.records.create', compact('ponds'));
    }

    /**
     * Store an actual feeding record.
     */
    public function storeRecord(Request $request)
    {
        $validated = $request->validate([
            'pond_id' => ['required', 'exists:ponds,id'],
            'feeding_schedule_id' => [
                'nullable',
                'exists:feeding_schedules,id',
            ],
            'feed_type' => ['required', 'string', 'max:255'],
            'quantity_kg' => ['required', 'numeric', 'gt:0'],
            'fed_at' => ['required', 'date'],
            'feeding_method' => [
                'required',
                Rule::in(['manual', 'automatic']),
            ],
            'notes' => ['nullable', 'string'],
        ]);

        $this->authorizePond($validated['pond_id']);

        if (!empty($validated['feeding_schedule_id'])) {
            $schedule = FeedingSchedule::findOrFail(
                $validated['feeding_schedule_id']
            );

            abort_unless(
                $schedule->pond_id == $validated['pond_id'],
                422,
                'The selected feeding schedule does not belong to this pond.'
            );
        }

        $validated['recorded_by'] = auth()->id();

        FeedingRecord::create($validated);

        return redirect()
            ->route('feeding.index')
            ->with('success', 'Feeding record saved successfully.');
    }

    /**
     * Return ponds accessible to the logged-in user.
     */
    private function getAccessiblePonds()
    {
        $query = Pond::query();

        if (auth()->user()->isFarmer()) {
            $query->where('farmer_id', auth()->id());
        }

        return $query->orderBy('pond_name')->get();
    }

    /**
     * Ensure the logged-in user can access the selected pond.
     */
    private function authorizePond(int $pondId): void
    {
        $pond = Pond::findOrFail($pondId);

        if (auth()->user()->isFarmer()) {
            abort_unless(
                $pond->farmer_id === auth()->id(),
                403,
                'You are not authorized to access this pond.'
            );
        }
    }
}
