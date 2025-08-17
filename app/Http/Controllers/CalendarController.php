<?php

namespace App\Http\Controllers;

use App\Models\Calendar;
use App\Models\User;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $resources = User::all();

        return view("admin.calendar.index", compact( 'resources'));
    }

    public function event(Request $request)
    {
        $start = $request->query('start', '');
        $end   = $request->query('end', '');

        $start = \Carbon\Carbon::parse($start);
        $end   = \Carbon\Carbon::parse($end);

        $events = Calendar::where('start', '>=', $start)
                        ->where('end', '<=', $end)
                        ->get(['id', 'title', 'start', 'end', 'color', 'resource_id'])
                        ->map(function($event) {
                            return [
                                'id' => $event->id,
                                'title' => $event->title,
                                'start' => $event->start,
                                'end' => $event->end,
                                'color' => $event->color,
                                'resourceId' => $event->resource_id, // obrigatório para FullCalendar Scheduler
                            ];
                        });

        return response()->json($events);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'start' => 'required|date',
            'end'   => 'nullable|date|after_or_equal:start',
            'resourceId' => 'nullable|string',
            'color' => 'nullable|string',
        ]);

        $event = Calendar::create([
            'title' => $request->title,
            'start' => $request->start,
            'end' => $request->end,
            'resource_id' => $request->resourceId,
            'color' => $request->color ?? 'gray',
        ]);

        return response()->json($event);
    }

    /**
     * Display the specified resource.
     */
    public function show(Calendar $calendar)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Calendar $calendar)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Calendar $calendar)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Calendar $calendar)
    {
        //
    }
}
