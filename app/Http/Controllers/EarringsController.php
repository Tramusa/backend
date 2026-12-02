<?php

namespace App\Http\Controllers;

use App\Models\Autobuses;
use App\Models\Dollys;
use App\Models\Earrings;
use App\Models\Inspections;
use App\Models\Maquinarias;
use App\Models\Remolques;
use App\Models\Sprinters;
use App\Models\Toneles;
use App\Models\Tortons;
use App\Models\Tractocamiones;
use App\Models\Utilitarios;
use App\Models\Volteos;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EarringsController extends Controller
{
    public function index(Request $request)
    {
        $tipo = $request->tipo;
        $status = $request->status_filter; // active | finished | all

        $query = DB::table('earrings')
            ->join('units_all', function ($join) {
                $join->on('units_all.unit_id', '=', 'earrings.unit')
                    ->on('units_all.type', '=', 'earrings.type');
            })
            ->leftJoin('order_details', 'order_details.id_earring', '=', 'earrings.id')
            ->select(
                'earrings.*',
                'units_all.no_economic',
                'units_all.logistic',
                'units_all.customer',
                'order_details.id_order'
            );

        // Estado
        if ($status == 'active') {
            $query->whereIn('earrings.status', [1, 2]);
        }

        if ($status == 'finished') {
            $query->where('earrings.status', 0);
        }

        // Logística
        if ($tipo === 'personal') {
            $query->where('units_all.logistic', 'Logistica Personal');
        }

        if ($tipo === 'cc') {
            $query->where('units_all.logistic', 'Logistica cc');
        }

        if ($tipo === 'utilitario') {
            $query->where('units_all.logistic', 'Utilitarios');
        }

        return response()->json($query->get());
    }

    public function create(Request $request)
    {
        $requestData = $request->all(); // Obtén todos los datos del objeto $request como un arreglo asociativo
        $inspection = $request->inspection; // Obtén el valor de 'inspection' del objeto $request
        unset($requestData['inspection']); // Elimina 'inspection' del objeto $request
        //GENERAMOS LA INFORMACION DE $data QUE ES LA INFO DE LOS PENDIENTES A CREAR
        $data = [];
        $data['unit'] = $inspection['unit'];
        $data['type'] = $inspection['type'];
        foreach ($requestData as $key => $value) {
            $description = 'En '.$key.' No cumple: '.$value;

            // Verificar si la descripción ya existe en los pendientes registrados
            $existingEarring = Earrings::where('description', 'like', '%' . $description . '%')
                            ->where('status', 1)
                            ->where('type', $data['type'])
                            ->where('unit', $data['unit'])
                            ->first();
            if ($existingEarring) {
                continue; // La descripción ya existe, pasa al siguiente pendiente
            }else{
                $data['description'] = $description;
                $earrings = new Earrings($data);//GENERAMOS LOS PENDIENTES UNO A UNO 
                $earrings->save();
            }            
        } 
        //CAMBIAR STATUS
        Inspections::find($inspection['id'])->update(['status'=> 2]);
        $status['status'] = 'available';
        switch ($inspection['type']) {
            case 1:
                Tractocamiones::find($inspection['unit'])->update($status);
                break;   
            case 2:
                Remolques::find($inspection['unit'])->update($status);
                break;
            case 3:
                Dollys::find($inspection['unit'])->update($status);
                break;
            case 4:       
                Volteos::find($inspection['unit'])->update($status);
                break;
            case 5:       
                Toneles::find($inspection['unit'])->update($status);
                break;
            case 6:       
                Tortons::find($inspection['unit'])->update($status);
                break;
            case 7:       
                Autobuses::find($inspection['unit'])->update($status);
                break;
            case 8:       
                Sprinters::find($inspection['unit'])->update($status);
                break;
            case 9:       
                Utilitarios::find($inspection['unit'])->update($status);
                break;
            case 10:       
                Maquinarias::find($inspection['unit'])->update($status);
                break;
            default:            
                break;
        }
        return response()->json(['message' => 'Inspeccion terminada existosamente.']);
    }

    public function show($id)
    {
        $earring = Earrings::find($id);
        $id_unit = $earring->unit;
        $tablas = ['', 'tractocamiones', 'remolques', 'dollys', 'volteos', 'toneles', 'tortons', 'autobuses', 'sprinters', 'utilitarios', 'maquinarias'];

        if ($earring->type == 3) {
            $unit = DB::table('dollys')->select('no_seriously')->where('id', $id_unit)->first();
            $earring->unit = $unit->no_seriously;
        } else {
            $unit = DB::table($tablas[$earring->type])->select('no_economic')->where('id', $id_unit)->first();
            $earring->unit = $unit->no_economic;
        }
        $earring->type = $tablas[$earring->type];
        return response()->json($earring);
    }

    public function update(Request $request, $id)
    {
        $earring = Earrings::findOrFail($id);

        $earring->update([
            'description'     => $request->description ?? $earring->description,
            'type_mtto'       => $request->type_mtto ?? $earring->type_mtto,
            'priority'        => $request->priority ?? $earring->priority,
            'committed_date'  => $request->committed_date ?? $earring->committed_date,
        ]);

        return response()->json([
            'message' => 'Earring updated successfully.'
        ]);
    }

    public function destroy($id)
    {
        $earring = Earrings::findOrFail($id);
        if (!$earring) {
            return response()->json(['message' => 'Falla no encontrada.'], 404);
        }
    
        $user = auth()->user();
    
        if ($user) {
            $allowedRoles = ['Coordinador Logistica Concentrado', 'Coordinador Logistica Personal', 'Coordinador Mantenimiento', 'Administrador', 'Auxiliar Administrativo'];
    
            if (!in_array($user->rol, $allowedRoles)) {
                return response()->json(['message' => 'No tienes permiso para eliminar esta falla.'], 403);
            }
    
            $earring->delete();
    
            return response()->json(['message' => 'Falla eliminada exitosamente.'], 201);
        }
    
        return response()->json(['message' => 'Usuario no autenticado.'], 401);
    }
    
    public function generarPDFFallas(Request $request)
    {
        $request->validate([
            'earrings' => 'required|array|min:1',
            'earrings.*.id' => 'required|integer',

            'tipo' => 'nullable|string',
            'type_mtto' => 'nullable|string',
            'customer' => 'nullable|string',

            'resumen' => 'nullable|array',
            'resumen.no_iniciadas' => 'nullable|integer|min:0',
            'resumen.iniciadas' => 'nullable|integer|min:0',
            'resumen.cerradas_tiempo' => 'nullable|integer|min:0',
            'resumen.cerradas_destiempo' => 'nullable|integer|min:0',
            'resumen.cerradas_sin_fecha' => 'nullable|integer|min:0',
            'resumen.total' => 'nullable|integer|min:0',
            'resumen.total_cerradas_validas' => 'nullable|integer|min:0',
            'resumen.efectividad' => 'nullable|numeric|min:0|max:100',

            'resumen.porcentajes' => 'nullable|array',
            'resumen.porcentajes.no_iniciadas' => 'nullable|numeric|min:0|max:100',
            'resumen.porcentajes.iniciadas' => 'nullable|numeric|min:0|max:100',
            'resumen.porcentajes.cerradas_tiempo' => 'nullable|numeric|min:0|max:100',
            'resumen.porcentajes.cerradas_destiempo' => 'nullable|numeric|min:0|max:100',
            'resumen.porcentajes.cerradas_sin_fecha' => 'nullable|numeric|min:0|max:100',

            'grafica_circular' => [
                'nullable',
                'string',
                'max:5000000',
                'regex:/^data:image\/png;base64,[A-Za-z0-9+\/=]+$/',
            ],
        ]);

        // Registros enviados desde React.
        $earrings = collect($request->input('earrings'))
            ->sortBy('no_economic')
            ->values();

        // Resumen calculado completamente en React.
        $resumen = $request->input('resumen');

        // Gráfica PNG generada en React.
        $graficaCircular = $request->input('grafica_circular');

        // Filtros.
        $tipo = $request->input('tipo');
        $typeMtto = $request->input('type_mtto');
        $customer = $request->input('customer');

        $types = [
            1 => 'Tractocamión',
            2 => 'Remolque',
            3 => 'Dolly',
            4 => 'Volteo',
            5 => 'Tonel',
            6 => 'Torton',
            7 => 'Autobús',
            8 => 'Sprinter',
            9 => 'Utilitario',
            10 => 'Maquinaria',
        ];

        $fecha = Carbon::now()
            ->locale('es')
            ->isoFormat('dddd, D [de] MMMM [de] YYYY');

        $logoImage = $this->getImageBase64(public_path('imgPDF/logo.png'));

        $html = view('pdf.EARRINGS', [
            'earrings' => $earrings,
            'types' => $types,
            'fecha' => $fecha,
            'logoImage' => $logoImage,

            'tipo' => $tipo,
            'typeMtto' => $typeMtto,
            'customer' => $customer,

            'resumen' => $resumen,
            'graficaCircular' => $graficaCircular,
        ])->render();

        $dompdf = new Dompdf();

        $dompdf->loadHtml($html);

        $dompdf->setPaper('A4', 'landscape');

        $dompdf->render();

        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="Concentrado-de-Fallas.pdf"');
    }

    public function getImageBase64($path)
    {
        if (!file_exists($path)) {
            return null;
        }

        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);

        return 'data:image/' . $type . ';base64,' . base64_encode($data);
    }
}
