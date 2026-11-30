<?php

namespace App\Http\Controllers;

use App\Models\ComputerServiceOrder;
use App\Models\ComputerServiceOrderActivity;
use App\Models\MaintenanceGeneralConcentrate;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ComputerServiceOrderController extends Controller
{
    /**
     * Relaciones que se cargan al consultar una orden.
     */
    private function orderRelations()
    {
        return [
            'activities.concentrate',
            'authorizer',
            'responsible',
            'starter',
            'finalizer',
            'creator',
        ];
    }

    /**
     * Normalizar observaciones para comparar.
     */
    private function normalizeObservations($value)
    {
        return mb_strtolower(preg_replace('/\s+/u', ' ', trim((string) $value)), 'UTF-8');
    }

    /**
     * Extraer un dato específico del texto de observaciones.
     */
    private function extractObservationValue($text, $field)
    {
        $pattern = '/(?:^|[.;\r\n])\s*'
            . preg_quote($field, '/') . '\s*:\s*(.*?)(?=\s*(?:[.;\r\n]|$))/iu';

        if (preg_match($pattern, (string) $text, $matches)) {
            return trim($matches[1]);
        }

        return null;
    }

    /**
     * Actualizar el estado de las actividades originales
     * relacionadas con una orden.
     */
    private function updateConcentrateActivities($order, $status)
    {
        $concentrateIds = $order->activities()
            ->pluck('concentrate_id')
            ->filter()
            ->values()
            ->all();

        if (!empty($concentrateIds)) {
            MaintenanceGeneralConcentrate::whereIn('id', $concentrateIds)
                ->update(['status' => $status,]);
        }
    }

    /**
     * Listar órdenes.
     */
    public function index(Request $request)
    {
        $query = ComputerServiceOrder::with(
            $this->orderRelations()
        );

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('id')) {
            $query->where('id', $request->id);
        }

        return response()->json(
            $query->orderByDesc('id')->get()
        );
    }

    /**
     * Mostrar detalle de una orden.
     */
    public function show($id)
    {
        $order = ComputerServiceOrder::with($this->orderRelations())->findOrFail($id);

        return response()->json($order);
    }

    /**
     * Crear orden de servicio de cómputo.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'concentrate_ids' => ['required', 'array', 'min:1', 'max:30',],
            'concentrate_ids.*' => ['required', 'integer', 'distinct', 'exists:maintenance_general_concentrates,id',],
        ]);

        $order = DB::transaction(function () use ($validated) {

            $ids = $validated['concentrate_ids'];

            $activities = MaintenanceGeneralConcentrate::with('program')
                ->whereIn('id', $ids)
                ->lockForUpdate()
                ->get();

            if ($activities->count() !== count($ids)) {
                throw ValidationException::withMessages([
                    'concentrate_ids' => 'No se encontraron todas las actividades seleccionadas.',
                ]);
            }

            $observationsList = [];
            $areasList = [];

            foreach ($activities as $activity) {

                if (!$activity->program) {
                    throw ValidationException::withMessages([
                        'concentrate_ids' => "La actividad {$activity->id} no tiene un programa relacionado.",
                    ]);
                }

                if (strtoupper(trim($activity->program->category ?? '')) !== 'COMPUTO') {
                    throw ValidationException::withMessages([
                        'concentrate_ids' => 'Solo se permiten actividades de categoría COMPUTO.',
                    ]);
                }

                if ((int) $activity->status === 2) {
                    throw ValidationException::withMessages([
                        'concentrate_ids' => "La actividad {$activity->id} ya está finalizada.",
                    ]);
                }

                $alreadyAssigned = ComputerServiceOrderActivity::where('concentrate_id', $activity->id)->exists();

                if ($alreadyAssigned) {
                    throw ValidationException::withMessages([
                        'concentrate_ids' => "La actividad {$activity->id} ya pertenece a una orden de servicio.",
                    ]);
                }

                $observations = $this->normalizeObservations($activity->observations);

                if ($observations === '') {
                    throw ValidationException::withMessages([
                        'concentrate_ids' => "La actividad {$activity->id} no tiene observaciones. No se puede identificar el equipo.",
                    ]);
                }

                $observationsList[] = $observations;

                $areasList[] = mb_strtolower(trim($activity->program->area ?? ''), 'UTF-8');
            }

            if (count(array_unique($observationsList)) !== 1) {
                throw ValidationException::withMessages([
                    'concentrate_ids' => 'Las actividades seleccionadas corresponden a diferentes equipos. Debes generar una orden por equipo.',
                ]);
            }

            if (
                count(array_unique($areasList)) !== 1 ||
                in_array('', $areasList, true)
            ) {
                throw ValidationException::withMessages([
                    'concentrate_ids' => 'Todas las actividades deben pertenecer a la misma área.',
                ]);
            }

            $first = $activities->first();
            $originalObservations = $first->observations;

            $order = ComputerServiceOrder::create([
                'area' => $first->program->area,
                'equipment' => $this->extractObservationValue(
                    $originalObservations, 'Equipo'
                ),
                'equipment_model' => $this->extractObservationValue(
                    $originalObservations, 'Marca/modelo'
                ),
                'equipment_user' => $this->extractObservationValue(
                    $originalObservations, 'Usuario responsable'
                ),
                'equipment_observations' => $originalObservations,
                'status' => 0,
                'created_by' => Auth::id(),
            ]);

            foreach ($activities as $activity) {
                ComputerServiceOrderActivity::create([
                    'service_order_id' => $order->id,
                    'concentrate_id' => $activity->id,
                    'description' => $activity->description,
                    'observations' => $activity->observations,
                    'completed' => false,
                ]);
            }

            return $order;
        });

        return response()->json([
            'message' => 'Orden de servicio creada correctamente.',
            'id' => $order->id,
            'area' => $order->area,
            'equipment' => $order->equipment,
            'equipment_model' => $order->equipment_model,
            'equipment_user' => $order->equipment_user,
            'responsible_id' => $order->responsible_id,
            'equipment_observations' => $order->equipment_observations,
            'activities_count' => $order->activities()->count(),
            'status' => $order->status,
        ], 201);
    }

    /**
     * Modificar información del equipo.
     */
    public function updateEquipment(Request $request, $id)
    {
        $validated = $request->validate([
            'equipment' => ['required', 'string', 'max:255'],
            'equipment_model' => ['nullable', 'string', 'max:255'],
            'equipment_user' => ['nullable', 'string', 'max:255'],
        ]);

        $order = ComputerServiceOrder::findOrFail($id);

        if (in_array((int) $order->status, [3, 4], true)) {
            throw ValidationException::withMessages([
                'order' => 'No puedes modificar los datos de una orden finalizada o cancelada.',
            ]);
        }

        $order->update([
            'equipment' => $validated['equipment'],
            'equipment_model' => $validated['equipment_model'] ?? null,
            'equipment_user' => $validated['equipment_user'] ?? null,
        ]);

        return response()->json([
            'message' => 'Información del equipo actualizada correctamente.',
            'order' => $order->fresh()->load($this->orderRelations()),
        ]);
    }

    /**
     * Autorizar una orden.
     *
     * 0 = Pendiente de autorización
     * 1 = Autorizada
     */
    public function authorizeOrder($id)
    {
        $order = DB::transaction(function () use ($id) {

            $order = ComputerServiceOrder::lockForUpdate()->findOrFail($id);

            if ((int) $order->status !== 0) {
                throw ValidationException::withMessages([
                    'order' => 'Solamente se pueden autorizar órdenes pendientes.',
                ]);
            }

            $order->update([
                'status' => 1,
                'authorized_by' => Auth::id(),
                'authorized_at' => now(),
            ]);

            return $order;
        });

        return response()->json([
            'message' => 'Orden autorizada correctamente.',
            'order' => $order->fresh()->load($this->orderRelations()),
        ]);
    }

    /**
     * Iniciar una orden.
     *
     * 1 = Autorizada
     * 2 = En proceso
     *
     * Las actividades originales pasan a status 1.
     */
    public function start(Request $request, $id)
    {
        $validated = $request->validate([
            'responsible_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],
        ]);

        $order = DB::transaction(function () use ($validated, $id) {

            $order = ComputerServiceOrder::lockForUpdate()
                ->findOrFail($id);

            if ((int) $order->status !== 1) {
                throw ValidationException::withMessages([
                    'order' => 'Solamente se pueden iniciar órdenes autorizadas.',
                ]);
            }

            $order->update([
                'status' => 2,
                'responsible_id' => $validated['responsible_id'],
                'started_by' => Auth::id(),
                'started_at' => now(),
            ]);

            $this->updateConcentrateActivities($order, 1);

            return $order;
        });

        return response()->json([
            'message' => 'Orden iniciada correctamente.',
            'order' => $order->fresh()->load($this->orderRelations()),
        ]);
    }

    /**
     * Guardar avances de una orden en proceso.
     *
     * No cambia el estado de la orden.
     */
    public function saveProgress(Request $request, $id)
    {
        $validated = $request->validate([
            'equipment' => ['required', 'string', 'max:255'],
            'equipment_model' => ['required', 'string', 'max:255'],
            'equipment_user' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'materials' => ['nullable', 'string'],
            'observations' => ['nullable', 'string'],
        ]);

        $order = DB::transaction(function () use ($validated, $id) {

            $order = ComputerServiceOrder::lockForUpdate()
                ->findOrFail($id);

            if ((int) $order->status !== 2) {
                throw ValidationException::withMessages([
                    'order' => 'Solo puedes guardar avances de órdenes en proceso.',
                ]);
            }

            $order->update([
                'equipment' => $validated['equipment'],
                'equipment_model' => $validated['equipment_model'],
                'equipment_user' => $validated['equipment_user'] ?? null,
                'summary' => $validated['summary'] ?? null,
                'materials' => $validated['materials'] ?? null,
                'observations' => $validated['observations'] ?? null,
            ]);

            return $order;
        });

        return response()->json([
            'message' => 'Avances guardados correctamente.',
            'order' => $order->fresh()->load($this->orderRelations()),
        ]);
    }

    /**
     * Finalizar una orden.
     *
     * 2 = En proceso
     * 3 = Finalizada
     *
     * Las actividades originales pasan a status 2.
     */
    public function finish(Request $request, $id)
    {
        $validated = $request->validate([
            'equipment' => ['required', 'string', 'max:255'],
            'equipment_model' => ['required', 'string', 'max:255'],
            'equipment_user' => ['nullable', 'string', 'max:255'],
            'summary' => ['required', 'string'],
            'materials' => ['nullable', 'string'],
            'observations' => ['nullable', 'string'],
        ]);

        $order = DB::transaction(function () use ($validated, $id) {

            $order = ComputerServiceOrder::lockForUpdate()->findOrFail($id);

            if ((int) $order->status !== 2) {
                throw ValidationException::withMessages([
                    'order' => 'Solamente se pueden finalizar órdenes que están en proceso.',
                ]);
            }

            $order->update([
                'equipment' => $validated['equipment'],
                'equipment_model' => $validated['equipment_model'],
                'equipment_user' => $validated['equipment_user'] ?? null,
                'summary' => $validated['summary'],
                'materials' => $validated['materials'] ?? null,
                'observations' => $validated['observations'] ?? null,
                'status' => 3,
                'finished_by' => Auth::id(),
                'finished_at' => now(),
            ]);

            $this->updateConcentrateActivities($order, 2);

            return $order;
        });

        return response()->json([
            'message' => 'Orden finalizada correctamente.',
            'order' => $order->fresh()->load($this->orderRelations()),
        ]);
    }

    /**
     * Cancelar una orden.
     *
     * Solo permite cancelar órdenes pendientes o autorizadas.
     * Se eliminan los detalles de la orden, NO las actividades
     * originales del concentrado.
     */
    public function cancel($id)
    {
        DB::transaction(function () use ($id) {

            $order = ComputerServiceOrder::lockForUpdate()->findOrFail($id);

            if (!in_array((int) $order->status, [0, 1], true)) {
                throw ValidationException::withMessages([
                    'order' => 'Solo se pueden cancelar órdenes pendientes o autorizadas.',
                ]);
            }

            $order->update(['status' => 4,]);
            // Eliminar únicamente el detalle de la orden.
            // Las actividades originales permanecen intactas.
            $order->activities()->delete();
        });

        return response()->json(['message' => 'Orden cancelada correctamente.',]);
    }

    /**
     * Regresar una orden en proceso a pendiente.
     *
     * 2 = En proceso
     * 0 = Pendiente de autorización
     *
     * Se limpian los datos de inicio y el técnico asignado.
     * La autorización se conserva.
     * Las actividades originales regresan a status 0.
     */
    public function returnToPending($id)
    {
        $order = DB::transaction(function () use ($id) {

            $order = ComputerServiceOrder::lockForUpdate()
                ->findOrFail($id);

            if ((int) $order->status !== 2) {
                throw ValidationException::withMessages([
                    'order' => 'Solamente se pueden regresar a pendiente órdenes en proceso.',
                ]);
            }

            $order->update([
                'status' => 0,
                'responsible_id' => null,
                'started_by' => null,
                'started_at' => null,
            ]);

            $this->updateConcentrateActivities($order, 0);

            return $order;
        });

        return response()->json([
            'message' => 'La orden regresó a pendiente correctamente.',
            'order' => $order->fresh()->load($this->orderRelations()),
        ]);
    }

    /**
     * Generar PDF de la orden de servicio.
     */    
    private function PDF($id)
    {
        $orderData = ComputerServiceOrder::with([
            'activities.concentrate',
            'authorizer',
            'responsible',
            'starter',
            'finalizer',
            'creator',
        ])->findOrFail($id);

        // Usuarios relacionados con la orden.
        $autorizo = $orderData->authorizer;
        $realizo = $orderData->finalizer ?? $orderData->responsible;
        $creador = $orderData->creator;

        // Firmas.
        $autorizoFirma = ($autorizo && $autorizo->signature)
            ? $this->getImageBase64($autorizo->signature) : null;

        $realizoFirma = ($realizo && $realizo->signature)
            ? $this->getImageBase64($realizo->signature) : null;

        // Logo.
        $logoImage = $this->getImageBase64(public_path('imgPDF/logo.png'));

        // Preparar actividades para la vista.
        $activities = $orderData->activities;

        // Etiquetas de estado.
        $statuses = [
            0 => 'PENDIENTE DE AUTORIZACIÓN',
            1 => 'AUTORIZADA',
            2 => 'EN PROCESO',
            3 => 'FINALIZADA',
            4 => 'CANCELADA',
        ];

        $statusLabel = $statuses[(int) $orderData->status] ?? 'DESCONOCIDO';

        $data = [
            'logoImage' => $logoImage,
            'orderData' => $orderData,
            'activities' => $activities,

            'autorizo' => $autorizo,
            'realizo' => $realizo,
            'creador' => $creador,

            'autorizoFirma' => $autorizoFirma,
            'realizoFirma' => $realizoFirma,

            'statusLabel' => $statusLabel,
        ];

        $html = view(
            'F-05-29 ORDEN DE SERVICIO DE EQUIPO DE COMPUTO', $data
        )->render();

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', false);

        $dompdf = new Dompdf($options);

        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }

    public function GeneratePDF($id)
    {
        $pdfContent = $this->PDF($id);

        return response($pdfContent, 200)
            ->header('Content-Type', 'application/pdf')
            ->header(
                'Content-Disposition',
                'inline; filename="orden-computo-' . $id . '.pdf"'
            );
    }

    private function getImageBase64($path)
    {
        // Ruta absoluta.
        if (file_exists($path)) {
            $file = file_get_contents($path);
            $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

            return 'data:image/' . $extension . ';base64,' . base64_encode($file);
        }

        // Ruta almacenada en Storage.
        if (Storage::exists($path)) {
            $file = Storage::get($path);
            $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

            return 'data:image/' . $extension . ';base64,' . base64_encode($file);
        }

        return null;
    }

}
