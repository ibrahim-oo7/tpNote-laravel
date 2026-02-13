<?php

namespace App\Http\Controllers;


use App\Models\Event;
use App\Models\Speaker;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Exports\EventParticipantsExport;
use Maatwebsite\Excel\Facades\Excel;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::get();
        return view('events.index')->with('events',$events);
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $speakers = Speaker::all();
        return view('events.create')->with('speakers',$speakers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
        'title' => 'required',
        'description' => 'required',
        'date' => 'required|date',
        'location' => 'required',
        'speakers' => 'required|array'
    ]);

    $event = new Event();
    $event->title = $request->title;
    $event->description = $request->description;
    $event->date = $request->date;
    $event->location = $request->location;
    $event->user_id = Auth()->id();
    $event->save();

    $event->speakers()->attach($request->speakers);
    //katzid fi table intermidiare hit ana maeandichi module o eaml withPivot

    return redirect()->route('events.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $event = Event::with(['participants','speakers'])->find($id);
        return view('events.show')->with('event',$event);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $event = Event::find($id);
        $speakers = Speaker::all();
        return view('events.update')->with(['event'=> $event , 'speakers' => $speakers]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
        'title' => 'required',
        'description' => 'required',
        'date' => 'required|date',
        'location' => 'required',
        'speakers' => 'required|array'
    ]);

    $event = Event::find($id);

    $event->title = $request->title;
    $event->description = $request->description;
    $event->date = $request->date;
    $event->location = $request->location;
    $event->save();

    
    $event->speakers()->sync($request->speakers);
    //kihayd la dublication dyal speakers mn event kikhali ghir hadok speakers eandom liaison mea event 

    return redirect()->route('events.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('events.index');
    }

    public function search(Request $request)
{
    $request->validate([
        'search' => 'nullable|string'
    ]);

    $search = $request->search;
    if($search === null){
        $events = Event::get();
    } else {
        $events = Event::where('title', 'like', "%$search%")->get();
    }
    return view('events.index')->with('events',$events);
}
public function pdf(string $id)
{
    $event = Event::with(['participants','speakers'])->findOrFail($id);
    $pdf = Pdf::loadView('events.pdf', compact('event'));
    return $pdf->download('event.pdf');
}

public function exportExcel($id)
{
    return Excel::download(new EventParticipantsExport($id), 'participants_event_'.$id.'.xlsx');
}
}
