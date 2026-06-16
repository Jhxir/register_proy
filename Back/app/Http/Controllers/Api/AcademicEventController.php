<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AcademicEvent;
use Illuminate\Http\Request;

class AcademicEventController extends Controller
{
    public function index(Request $request)
    {
        $q = AcademicEvent::query();

        if ($request->type)   $q->where('type',   $request->type);
        if ($request->status) $q->where('status', $request->status);

        return response()->json(
            $q->orderBy('event_date')->get()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'      => 'required|string|max:255',
            'description'=> 'nullable|string',
            'event_date' => 'required|date',
            'time'       => 'nullable|string|max:50',
            'location'   => 'nullable|string|max:255',
            'type'       => 'in:academico,cultural,deportivo,administrativo',
            'status'     => 'in:planificado,confirmado,cancelado',
            'color'      => 'nullable|string',
        ]);

        $event = AcademicEvent::create($data);
        return response()->json($event, 201);
    }

    public function update(Request $request, AcademicEvent $academicEvent)
    {
        $data = $request->validate([
            'title'      => 'sometimes|required|string|max:255',
            'description'=> 'nullable|string',
            'event_date' => 'sometimes|required|date',
            'time'       => 'nullable|string|max:50',
            'location'   => 'nullable|string|max:255',
            'type'       => 'in:academico,cultural,deportivo,administrativo',
            'status'     => 'in:planificado,confirmado,cancelado',
            'color'      => 'nullable|string',
        ]);

        $academicEvent->update($data);
        return response()->json($academicEvent);
    }

    public function destroy(AcademicEvent $academicEvent)
    {
        $academicEvent->delete();
        return response()->json(null, 204);
    }
}
