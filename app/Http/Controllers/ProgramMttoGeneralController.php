<?php

namespace App\Http\Controllers;

use App\Models\ProgramMttoGeneral;
use Illuminate\Http\Request;
use Monolog\Logger;

class ProgramMttoGeneralController extends Controller
{
    public function index()
    {
        return ProgramMttoGeneral::with('weeks')
            ->orderBy('category')
            ->orderBy('building')
            ->orderBy('activity')
            ->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'activity'      => 'required|string|max:255',
            'category'      => 'required|in:COMPUTO,INFRAESTRUCTURA',
            'area'          => 'nullable|required_if:category,COMPUTO|string|max:255',
            'building'      => 'required|string|max:255',
            'observations'  => 'nullable|string',
        ]);

        $category = $request->category;

        $activity = ProgramMttoGeneral::create([
            'activity'      => $request->activity,
            'area'          => $category === 'INFRAESTRUCTURA' ? 'Mantenimiento' : $request->area,
            'building'      => $request->building,
            'category'      => $category,
            'observations'  => $request->observations,
            'status'        => 1,
        ]);

        return response()->json($activity, 201);
    }

    public function show($id)
    {
        return ProgramMttoGeneral::with('weeks')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $activity = ProgramMttoGeneral::findOrFail($id);

        $category = $request->input('category', $activity->category);

        $request->validate([
            'activity'      => 'required|string|max:255',
            'category'      => 'required|in:COMPUTO,INFRAESTRUCTURA',
            'area'          => 'nullable|required_if:category,COMPUTO|string|max:255',
            'building'      => 'required|string|max:255',
            'observations'  => 'nullable|string',
            'status'        => 'sometimes|boolean',
        ]);

        $activity->update([
            'activity'      => $request->activity,
            'area'          => $category === 'INFRAESTRUCTURA' ? 'Mantenimiento' : $request->area,
            'building'      => $request->building,
            'category'      => $category,
            'observations'  => $request->observations,
            'status'        => $request->status ?? $activity->status,
        ]);

        return response()->json([
            'message' => 'Actividad actualizada',
        ]);
    }

    public function destroy($id)
    {
        $activity = ProgramMttoGeneral::findOrFail($id);

        $activity->schedules()->delete();
        $activity->delete();

        return response()->json([
            'message' => 'Actividad eliminada correctamente.',
        ]);
    }

    public function toggleStatus(ProgramMttoGeneral $programMttoGeneral)
    {
        $programMttoGeneral->update(['status' => !$programMttoGeneral->status,]);

        return response()->json([
            'message' => 'Estado actualizado',
            'status' => $programMttoGeneral->status,
        ]);
    }
}
