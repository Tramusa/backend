<?php

namespace App\Http\Controllers;

use App\Exports\KardexExport;
use App\Models\InventoryDetails;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class InventoryDetailsController extends Controller
{
    public function index(Request $request)
    {
        try {
            $inventoryId = $request->input('id_inventory');

            $details = InventoryDetails::where('id_inventory', $inventoryId)
                        ->with('product')
                        ->get();
            $details->each(function ($detail) {
                $detail->product?->append('net_cost');
            });

            return response()->json($details);
        } catch (\Throwable $e) {

            return response()->json([
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ],500);
        }
    }

    public function show($id)
    {
        try {

            $details = InventoryDetails::where('id_inventory', $id)
                        ->with('product')
                        ->get();
            $details->each(function ($detail) {
                $detail->product?->append('net_cost');
            });

            return response()->json($details);
        } catch (\Throwable $e) {

            return response()->json([
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ],500);
        }
    }

     public function export(Request $request)
    {
        $request->validate([
            'warehouse' => 'required|string|max:255',
            'groups' => 'required|array',
            'groups.*.name' => 'nullable|string',
            'groups.*.code' => 'nullable',
            'groups.*.category' => 'nullable|string',
            'groups.*.unit' => 'nullable|string',
            'groups.*.existence' => 'nullable|numeric',
            'groups.*.movements' => 'nullable|array',
            'groups.*.movements.*.type' => 'nullable|in:entrada,salida',
            'groups.*.movements.*.quantity' => 'nullable|numeric',
            'groups.*.movements.*.date' => 'nullable|date',
            'groups.*.movements.*.folio' => 'nullable',
            'groups.*.movements.*.observation' => 'nullable|string',
        ]);

        $fileName = 'Kardex_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(
            new KardexExport(
                $request->groups,
                $request->warehouse
            ),
            $fileName
        );
    }
}
