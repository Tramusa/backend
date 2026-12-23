<?php

namespace App\Http\Controllers;

use App\Models\Retrabajo;
use App\Models\WaitingHour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\Auth;

class KpisController extends Controller
{
    public function kpi1(Request $request)
    {
        $year = $request->year ?? Carbon::now()->year;
        // Estados válidos como realizados
        $estatusRealizados = ['done', 'late'];
        // Logística seleccionada desde React
        $selectedLogistics = strtoupper($request->logistic ?? 'PERSONAL');
        // Cliente seleccionado desde React
        $selectedCustomer = $request->customer ?? 'Todos';
        /*--------------------------------------------------------------------------
        | 📅 RELACIÓN MES → SEMANAS OPERATIVAS
        |--------------------------------------------------------------------------*/
        $months = [
            'ENE' => 5, 'FEB' => 4, 'MAR' => 4, 'ABR' => 4,
            'MAY' => 4, 'JUN' => 5, 'JUL' => 4, 'AGO' => 4,
            'SEP' => 5, 'OCT' => 4, 'NOV' => 4, 'DIC' => 5
        ];
        /*--------------------------------------------------------------------------
        | 🔥 FUNCIÓN SEMANA → MES
        |--------------------------------------------------------------------------*/
        $obtenerMesPorSemana = function ($week) use ($months) {
            $acumulado = 0;
            $numeroMes = 1;

            foreach ($months as $mes => $semanas) {
                $acumulado += $semanas;
                if ($week <= $acumulado) {
                    return $numeroMes;
                }
                $numeroMes++;
            }
            return 12;
        };
        /*--------------------------------------------------------------------------
        | 1️⃣ CONSULTA BASE
        |--------------------------------------------------------------------------*/
        $registros = DB::table('programs_mtto_vehicle_schedule as s')
            ->join('programs_mtto_vehicles as v', 'v.id', '=', 's.program_mtto_vehicle_id')
            ->join('units_all as u', function ($join) {
                $join->on('u.unit_id', '=', 'v.unit')
                    ->on('u.type', '=', 'v.type');
            })
            ->where('s.year', $year)
            /*-----------------------------------------------------------------------
            | 🔥 FILTRO POR LOGÍSTICA
            |--------------------------------------------------------------------------
            | Primero filtramos la logística. */
            ->when($selectedLogistics === 'PERSONAL',
                function ($query) {
                    $query->whereRaw("LOWER(u.logistic) LIKE '%personal%'");
                }
            )->when($selectedLogistics === 'CC',
                function ($query) {
                    $query->whereRaw("LOWER(u.logistic) LIKE '%cc%'");
                }
            )

            ->when($selectedLogistics === 'UTILITARIOS',
                function ($query) {
                    $query->whereRaw("LOWER(u.logistic) LIKE '%utilitario%'");
                }
            )
            /*------------------------------------------------------------------------
            | 🔥 FILTRO POR CLIENTE
            |--------------------------------------------------------------------------
            | Solamente se aplica para PERSONAL.
            | "Todos" = no filtrar.*/
            ->when(
                $selectedLogistics === 'PERSONAL'
                && $selectedCustomer !== ''
                && $selectedCustomer !== 'Todos',
                function ($query) use ($selectedCustomer) {
                    $query->where('u.customer', $selectedCustomer);
                }
            )
            ->select('s.*', 'u.no_economic', 'u.logistic', 'u.type', 'u.customer')
            ->get()
            ->map(function ($item) use ($obtenerMesPorSemana) {
                // ✅ MES basado en SEMANA
                $item->mes = $obtenerMesPorSemana($item->week);
                return $item;
            });
        /*--------------------------------------------------------------------------
        | 2️⃣ SEPARAR POR LOGÍSTICA
        |--------------------------------------------------------------------------*/
        $logisticas = [
            'personal' => collect(),
            'cc' => collect(),
            'utilitarios' => collect(),
        ];

        foreach ($registros as $registro) {
            $logistica = strtolower($registro->logistic ?? '');
            if (str_contains($logistica, 'personal')) {
                $logisticas['personal']->push($registro);
            }
            if (str_contains($logistica, 'cc')) {
                $logisticas['cc']->push($registro);
            }
            if (str_contains($logistica, 'utilitario')) {
                $logisticas['utilitarios']->push($registro);
            }
        }
        /*--------------------------------------------------------------------------
        | 3️⃣ CALCULAR KPIs
        |--------------------------------------------------------------------------*/
        $resultado = [];

        foreach ($logisticas as $nombre => $items) {
            /*====================== GENERAL ================================*/
            $totalProgramadas = $items->count();
            $totalRealizadas = $items
                ->whereIn('status', $estatusRealizados)
                ->count();
            $kpiGeneral = $totalProgramadas > 0 ? round(($totalRealizadas / $totalProgramadas) * 100, 2) : 0;

            /*========================== KPI POR MES ===============================*/
            $meses = collect(range(1, 12))->map(
                function ($mes) use ($items, $estatusRealizados) {
                    $itemsMes = $items->where('mes', $mes);
                    $realizadasMes = $itemsMes ->whereIn('status', $estatusRealizados);
                    return [
                        'mes' => $mes,
                        'total_programadas' => $itemsMes->count(),
                        'realizadas' => $realizadasMes->count(),
                        'kpi1' =>  $itemsMes->count() > 0 ? round(($realizadasMes->count() / $itemsMes->count()) * 100, 2) : 0
                    ];
                }
            );

            /*============================= KPI POR UNIDAD =============================*/
            $unidades = $items
                ->groupBy('no_economic')
                ->map(function ($unidadItems) use ($estatusRealizados) {
                        $programadas = $unidadItems->count();
                        $realizadas = $unidadItems
                            ->whereIn('status', $estatusRealizados)
                            ->count();
                        $mesesUnidad = collect(range(1, 12))->map(
                            function ($mes) use ($unidadItems, $estatusRealizados) {
                                $itemsMes = $unidadItems->where('mes', $mes);
                                $realizadasMes = $itemsMes->whereIn('status', $estatusRealizados);
                                return [
                                    'mes' => $mes,
                                    'total_programadas' => $itemsMes->count(),
                                    'realizadas' => $realizadasMes->count(),
                                    'kpi1' => $itemsMes->count() > 0 ? round(($realizadasMes->count() / $itemsMes->count()) * 100, 2) : 0
                                ];
                            }
                        );

                        return [
                            'no_economico' => $unidadItems->first()->no_economic,
                            'type' => $unidadItems->first()->type,
                            'customer' => $unidadItems->first()->customer,
                            'total_programadas' => $programadas,
                            'realizadas' => $realizadas,
                            'kpi1' => $programadas > 0 ? round(($realizadas / $programadas) * 100, 2) : 0,
                            'meses' => $mesesUnidad
                        ];
                    }
                )->values();

            /*=============== RESULTADO =======================================*/
            $resultado[$nombre] = [
                'general' => [
                    'total_programadas' => $totalProgramadas,
                    'realizadas' => $totalRealizadas,
                    'kpi1' => $kpiGeneral
                ],
                'meses' => $meses,
                'unidades' => $unidades
            ];
        }

        /*---------------------- RESPUESTA --------------------*/
        return response()->json(['kpi1' => $resultado]);
    }

    public function kpi2(Request $request)
    {
        $year = $request->year ?? Carbon::now()->year;

        // Logística seleccionada desde React
        $selectedLogistics = strtoupper($request->logistic ?? 'PERSONAL');

        // Cliente seleccionado desde React
        $selectedCustomer = $request->customer ?? 'Todos';

        // Límites del año seleccionado
        $inicioAnio = Carbon::create($year, 1, 1, 0, 0, 0);
        $finAnio = Carbon::create($year + 1, 1, 1, 0, 0, 0);

        /*--------------------------------------------------------------------------
        | 1. SUBQUERY HORAS DE ESPERA
        |--------------------------------------------------------------------------*/
        $waitingSub = DB::table('waiting_hours')
            ->select('order_id', DB::raw('SUM(hours) as total_waiting_hours'))
            ->groupBy('order_id');

        /*--------------------------------------------------------------------------
        | 2. SUBQUERY PRIMER EARRING POR ORDEN
        |--------------------------------------------------------------------------*/
        $firstEarringSub = DB::table('order_details as od')
            ->select('od.id_order', DB::raw('MIN(od.id_earring) as id_earring'))
            ->groupBy('od.id_order');

        /*--------------------------------------------------------------------------
        | 3. ÓRDENES TERMINADAS QUE AFECTAN EL AÑO SELECCIONADO
        |
        | Se consideran también órdenes iniciadas en años anteriores,
        | siempre que hayan afectado el año seleccionado.
        |--------------------------------------------------------------------------*/
        $ordenes = DB::table('orders as o')
            ->leftJoinSub($waitingSub, 'wh', function ($join) {
                $join->on('wh.order_id', '=', 'o.id');
            })
            ->leftJoinSub($firstEarringSub, 'fe', function ($join) {
                $join->on('fe.id_order', '=', 'o.id');
            })
            ->leftJoin('earrings as e', 'e.id', '=', 'fe.id_earring')
            ->leftJoin('units_all as u', function ($join) {
                $join->on('u.unit_id', '=', 'e.unit')
                    ->on('u.type', '=', 'e.type');
            })

            ->where('o.status', 4)

            // La orden debe haber afectado el año seleccionado
            ->where('o.date_in', '<', $finAnio)
            ->where('o.date_attended', '>', $inicioAnio)

            /*----------------------------------------------------------------------
            | FILTRO POR LOGÍSTICA
            |-----------------------------------------------------------------------*/
            ->when(
                $selectedLogistics === 'PERSONAL',
                function ($query) {
                    $query->whereRaw("LOWER(u.logistic) LIKE '%personal%'");
                }
            )
            ->when(
                $selectedLogistics === 'CC',
                function ($query) {
                    $query->whereRaw("LOWER(u.logistic) LIKE '%cc%'");
                }
            )
            ->when(
                $selectedLogistics === 'UTILITARIOS',
                function ($query) {
                    $query->whereRaw("LOWER(u.logistic) LIKE '%utilitario%'");
                }
            )

            /*----------------------------------------------------------------------
            | FILTRO POR CLIENTE
            |-----------------------------------------------------------------------*/
            ->when(
                $selectedLogistics === 'PERSONAL'
                && $selectedCustomer !== ''
                && $selectedCustomer !== 'Todos',
                function ($query) use ($selectedCustomer) {
                    $query->where('u.customer', $selectedCustomer);
                }
            )

            ->select(
                'o.id as order_id',
                'o.date_in',
                'o.date_attended',
                'u.unit_id',
                'u.no_economic',
                'u.logistic',
                'u.type',
                'u.customer',
                DB::raw('COALESCE(wh.total_waiting_hours, 0) as horas_espera')
            )
            ->get();

        /*--------------------------------------------------------------------------
        | 4. DISTRIBUIR HORAS REALES DE MANTENIMIENTO POR MES
        |
        | Una orden puede generar registros en varios meses.
        | Las horas se calculan por diferencia real de tiempo.
        | Las horas de espera se contabilizan una sola vez,
        | en el mes de finalización de la orden.
        |--------------------------------------------------------------------------*/
        $ordenes = $ordenes->flatMap(function ($orden) use (
            $year, $inicioAnio, $finAnio
        ) {

            if (!$orden->date_in || !$orden->date_attended) {
                return [];
            }

            $inicioOriginal = Carbon::parse($orden->date_in);
            $finOriginal = Carbon::parse($orden->date_attended);

            if ($finOriginal->lessThanOrEqualTo($inicioOriginal)) {
                return [];
            }

            // Recortar el intervalo al año seleccionado
            $cursor = $inicioOriginal->greaterThan($inicioAnio)
                ? $inicioOriginal->copy() : $inicioAnio->copy();

            $fin = $finOriginal->lessThan($finAnio)
                ? $finOriginal->copy() : $finAnio->copy();

            $resultado = collect();

            while ($cursor->lessThan($fin)) {

                // Inicio del siguiente mes
                $siguienteMes = $cursor->copy()
                    ->startOfMonth()
                    ->addMonth();

                // El segmento termina al finalizar el intervalo
                // o al iniciar el siguiente mes.
                $finSegmento = $fin->lessThan($siguienteMes)
                    ? $fin->copy() : $siguienteMes->copy();

                // Horas exactas del segmento, incluyendo fracciones
                $horas = $cursor->diffInSeconds($finSegmento, true) / 3600;

                $mes = (int) $cursor->month;

                $copia = clone $orden;

                $copia->mes = $mes;
                $copia->horas_mtto = $horas;

                // Las horas de espera se cuentan una sola vez,
                // en el mes en que terminó la orden.
                $copia->horas_espera = (
                    (int) $finOriginal->year === (int) $year
                    && (int) $finOriginal->month === $mes
                )
                    ? (float) $orden->horas_espera : 0;

                $resultado->push($copia);

                $cursor = $finSegmento->copy();
            }

            return $resultado;

        })->values();

        /*--------------------------------------------------------------------------
        | 5. AGRUPAR POR LOGÍSTICA
        |--------------------------------------------------------------------------*/
        $logisticas = [
            'personal' => collect(),
            'cc' => collect(),
            'utilitarios' => collect(),
        ];

        foreach ($ordenes as $orden) {

            $logistica = strtolower($orden->logistic ?? '');

            if (str_contains($logistica, 'personal')) {
                $logisticas['personal']->push($orden);
            }

            if (str_contains($logistica, 'cc')) {
                $logisticas['cc']->push($orden);
            }

            if (str_contains($logistica, 'utilitario')) {
                $logisticas['utilitarios']->push($orden);
            }
        }

        /*--------------------------------------------------------------------------
        | 6. CALCULAR KPI 2
        |--------------------------------------------------------------------------*/
        $resultado = [];

        foreach ($logisticas as $nombre => $items) {

            /*======================================================================
            | UNIDADES
            ======================================================================*/
            $unidades = $items
                ->groupBy(function ($item) {
                    return $item->unit_id . '-' . $item->type;
                })
                ->map(function ($unidadItems) {

                    $first = $unidadItems->first();

                    $logistic = strtolower($first->logistic ?? '');

                    /*------------------------------------------------------------------
                    | HORAS PROGRAMADAS MENSUALES
                    |------------------------------------------------------------------*/
                    $horasProgramadasMes = (
                        str_contains($logistic, 'personal') || str_contains($logistic, 'utilitario')
                    ) ? 720 : 720;

                    /*------------------------------------------------------------------
                    | MESES POR UNIDAD
                    |------------------------------------------------------------------*/
                    $mesesUnidad = collect(range(1, 12))->map(
                        function ($mes) use ($unidadItems, $horasProgramadasMes) {

                            $itemsMes = $unidadItems->where('mes', $mes);

                            $horasMtto = $itemsMes->sum('horas_mtto');

                            $horasEspera = $itemsMes->sum('horas_espera');

                            $horasDisponibles = ($horasProgramadasMes - $horasMtto + $horasEspera);

                            if ($horasDisponibles > $horasProgramadasMes) {
                                $horasDisponibles = $horasProgramadasMes;
                            }

                            $percent = $horasProgramadasMes > 0
                                ? round(($horasDisponibles / $horasProgramadasMes) * 100,) : 0;

                            return [
                                'mes' => $mes,
                                'horas_programadas' => $horasProgramadasMes,
                                'horas_mtto' => $horasMtto,
                                'horas_espera' => $horasEspera,
                                'horas_disponibles' => $horasDisponibles,
                                'percent' => $percent
                            ];
                        }
                    );

                    /*------------------------------------------------------------------
                    | TOTAL ANUAL UNIDAD
                    |------------------------------------------------------------------*/
                    $horasProgramadasAnual = $horasProgramadasMes * 12;

                    $horasMttoAnual = $unidadItems->sum('horas_mtto');

                    $horasEsperaAnual = $unidadItems->sum('horas_espera');

                    $horasDisponiblesAnual = ($horasProgramadasAnual - $horasMttoAnual + $horasEsperaAnual);

                    if ($horasDisponiblesAnual > $horasProgramadasAnual) {
                        $horasDisponiblesAnual = $horasProgramadasAnual;
                    }

                    $percentAnual = $horasProgramadasAnual > 0
                        ? round(($horasDisponiblesAnual / $horasProgramadasAnual) * 100,) : 0;

                    return [
                        'unit_id' => $first->unit_id,
                        'no_economico' => $first->no_economic,
                        'type' => $first->type,
                        'customer' => $first->customer,
                        'horas_programadas' => $horasProgramadasAnual,
                        'horas_mtto' => $horasMttoAnual,
                        'horas_espera' => $horasEsperaAnual,
                        'horas_disponibles' => $horasDisponiblesAnual,
                        'percent' => $percentAnual,
                        'meses' => $mesesUnidad
                    ];

                })
                ->values();

            /*======================================================================
            | GENERAL ANUAL
            ======================================================================*/
            $totalProgramadas = $unidades->sum('horas_programadas');
            $totalMtto = $unidades->sum('horas_mtto');
            $totalEspera = $unidades->sum('horas_espera');
            $totalDisponibles = ($totalProgramadas - $totalMtto + $totalEspera);
            $kpiGeneral = $totalProgramadas > 0
                ? round(($totalDisponibles / $totalProgramadas) * 100,2) : 0;

            /*======================================================================
            | GENERAL POR MES
            ======================================================================*/
            $meses = collect(range(1, 12))->map(
                function ($mes) use ($unidades) {

                    $prog = 0;
                    $mtto = 0;
                    $espera = 0;

                    foreach ($unidades as $u) {
                        $m = $u['meses']->firstWhere('mes', $mes);
                        $prog += $m['horas_programadas'];
                        $mtto += $m['horas_mtto'];
                        $espera += $m['horas_espera'];
                    }

                    $disp = $prog - $mtto + $espera;

                    if ($disp > $prog) {
                        $disp = $prog;
                    }

                    $percent = $prog > 0 ? round(($disp / $prog) * 100, 2) : 0;

                    return [
                        'mes' => $mes,
                        'horas_programadas' => $prog,
                        'horas_mtto' => $mtto,
                        'horas_espera' => $espera,
                        'horas_disponibles' => $disp,
                        'percent' => $percent
                    ];
                }
            );

            /*======================================================================
            | RESULTADO
            ======================================================================*/
            $resultado[$nombre] = [
                'general' => [
                    'horas_programadas' => $totalProgramadas,
                    'horas_mtto' => $totalMtto,
                    'horas_espera' => $totalEspera,
                    'horas_disponibles' => $totalDisponibles,
                    'kpi2' => $kpiGeneral
                ],
                'meses' => $meses,
                'unidades' => $unidades
            ];
        }

        /*--------------------------------------------------------------------------
        | RESPUESTA
        |--------------------------------------------------------------------------*/
        return response()->json([
            'kpi2' => $resultado
        ]);
    }

    public function kpi3(Request $request)
    {
        $year = $request->year ?? Carbon::now()->year;
        // ================ FILTROS =========================
        $selectedLogistics = strtoupper($request->logistic ?? 'PERSONAL');
        $selectedCustomer = $request->customer ?? 'Todos';

        // ============  ORDENES REALIZADAS ================================
        $ordenes = DB::table('orders as o')
            ->join('order_details as od', 'od.id_order', '=', 'o.id')
            ->join('earrings as e', 'e.id', '=', 'od.id_earring')
            ->join('units_all as u', function ($join) {
                $join->on('u.unit_id', '=', 'e.unit')
                    ->on('u.type', '=', 'e.type');
            })
            ->whereYear('o.date', $year)
            ->where('o.status', 4)

            // ================== FILTRO LOGÍSTICA ========================
            ->when($selectedLogistics === 'PERSONAL',
                function ($query) {
                    $query->whereRaw("LOWER(u.logistic) LIKE '%personal%'");
                }
            )

            ->when($selectedLogistics === 'CC',
                function ($query) {
                    $query->whereRaw("LOWER(u.logistic) LIKE '%cc%'");
                }
            )

            ->when($selectedLogistics === 'UTILITARIOS',
                function ($query) {
                    $query->whereRaw("LOWER(u.logistic) LIKE '%utilitario%'");
                }
            )
            // ============ FILTRO CLIENTE SOLO PERSONAL ========================================
            ->when(
                $selectedLogistics === 'PERSONAL'
                && $selectedCustomer !== ''
                && $selectedCustomer !== 'Todos',
                function ($query) use ($selectedCustomer) {
                    $query->where('u.customer', $selectedCustomer);
                }
            )

            ->select(
                'o.id',
                DB::raw('MONTH(o.date) as mes'),
                'u.unit_id',
                'u.no_economic',
                'u.logistic',
                'u.type',
                'u.customer'
            )
            ->distinct()
            ->get();


        // ================  RETRABAJOS ==========================
        $retrabajosListQuery = DB::table('retrabajos as r')
            ->join('units_all as u', function ($join) {
                $join->on('u.unit_id', '=', 'r.unit')
                    ->on('u.type', '=', 'r.type');
            })
            ->select(
                'r.id',
                'r.type',
                'r.unit',
                'u.no_economic',
                'u.logistic',
                'u.customer',
                'r.mes',
                'r.year',
                'r.cantidad',
                'r.comment',
                'r.created_at'
            )
            ->where('r.year', $year)
            // ================== FILTRO LOGÍSTICA ======================
            ->when(
                $selectedLogistics === 'PERSONAL',
                function ($query) {
                    $query->whereRaw("LOWER(u.logistic) LIKE '%personal%'");
                }
            )
            ->when(
                $selectedLogistics === 'CC',
                function ($query) {
                    $query->whereRaw("LOWER(u.logistic) LIKE '%cc%'");
                }
            )
            ->when(
                $selectedLogistics === 'UTILITARIOS',
                function ($query) {
                    $query->whereRaw("LOWER(u.logistic) LIKE '%utilitario%'");
                }
            )
            // ==========================================
            // FILTRO CLIENTE SOLO PERSONAL
            // ==========================================
            ->when(
                $selectedLogistics === 'PERSONAL'
                && $selectedCustomer !== ''
                && $selectedCustomer !== 'Todos',
                function ($query) use ($selectedCustomer) {
                    $query->where('u.customer', $selectedCustomer);
                }
            );

        // ==========================================
        // LISTADO DE RETRABAJOS
        // ==========================================
        $retrabajosList = $retrabajosListQuery
            ->orderBy('r.year', 'desc')
            ->orderBy('r.mes', 'desc')
            ->orderBy('r.id', 'desc')
            ->get();
        // ==========================================
        // TOTAL DE RETRABAJOS POR MES
        // ==========================================
        $retrabajosPorMes = $retrabajosList
            ->groupBy('mes')
            ->map(function ($items) {
                return $items->sum('cantidad');
            });
        // ==========================================
        // AGRUPAR ORDENES POR LOGÍSTICA
        // ==========================================
        $logisticas = [
            'personal' => collect(),
            'cc' => collect(),
            'utilitarios' => collect(),
        ];

        foreach ($ordenes as $orden) {
            $logistica = strtolower($orden->logistic ?? '');
            if (str_contains($logistica, 'personal')) {
                $logisticas['personal']->push($orden);
            }
            if (str_contains($logistica, 'cc')) {
                $logisticas['cc']->push($orden);
            }
            if (str_contains($logistica, 'utilitario')) {
                $logisticas['utilitarios']->push($orden);
            }
        }

        // ================= RESULTADO KPI3 =======================
        $resultado = [];

        foreach ($logisticas as $nombre => $items) {
            // -------------- REALIZADAS -----------------
            $totalRealizadas = $items
                ->unique('id')
                ->count();

            // ---------------- RETRABAJOS ---------------------
            $retrabajosLogistica = $retrabajosList
                ->filter(function ($retrabajo) use ($nombre) {
                    $logistica = strtolower($retrabajo->logistic ?? '');

                    if ($nombre === 'personal') {
                        return str_contains($logistica, 'personal');
                    }

                    if ($nombre === 'cc') {
                        return str_contains($logistica, 'cc');
                    }

                    if ($nombre === 'utilitarios') {
                        return str_contains($logistica, 'utilitario');
                    }

                    return false;
                });

            $totalRetrabajos = $retrabajosLogistica->sum('cantidad');

            // --------------- CONFIABILIDAD GENERAL ------------------------
            $kpi3General = $totalRealizadas > 0 ? round((($totalRealizadas - $totalRetrabajos) / $totalRealizadas) * 100, 2) : 0;

            // --------------------- MESES --------------------------
            $meses = collect(range(1, 12))
                ->map(function ($mes) use ($items, $retrabajosLogistica) {
                    $itemsMes = $items->filter(
                        function ($item) use ($mes) {
                            return (int) $item->mes === $mes;
                        }
                    );

                    $realizadasMes = $itemsMes
                        ->unique('id')
                        ->count();

                    $retrabajosMes = $retrabajosLogistica
                        ->filter(function ($item) use ($mes) {
                            return (int) $item->mes === $mes;
                        })
                        ->sum('cantidad');

                    $kpi3 = $realizadasMes > 0 ? round((($realizadasMes - $retrabajosMes) / $realizadasMes) * 100, 2) : 0;

                    return [
                        'mes' => $mes,
                        'realizadas' => $realizadasMes,
                        'retrabajos' => $retrabajosMes,
                        'kpi3' => $kpi3
                    ];
                });

            // -------------------- POR UNIDAD ------------------------
            $unidades = $items
                ->groupBy(function ($item) {return $item->unit_id . '-' . $item->type;})
                ->map(function ($unidadItems) use ($retrabajosLogistica) {
                    $first = $unidadItems->first();

                    $realizadas = $unidadItems
                        ->unique('id')
                        ->count();

                    // Retrabajos de esta unidad
                    $retrabajosUnidad = $retrabajosLogistica
                        ->filter(function ($retrabajo) use ($first) {
                            return $retrabajo->unit == $first->unit_id && $retrabajo->type == $first->type;
                        });

                    $retrabajos = $retrabajosUnidad->sum('cantidad');

                    // ----------------------- KPI UNIDAD -----------------
                    $kpi3 = $realizadas > 0 ? round((($realizadas - $retrabajos) / $realizadas) * 100, 2) : 0;

                    // ------------------- MESES POR UNIDAD --------------------
                    $mesesUnidad = collect(range(1, 12))
                        ->map(function ($mes) use ($unidadItems, $retrabajosUnidad) {

                            $itemsMes = $unidadItems->filter(
                                function ($item) use ($mes) {
                                    return (int) $item->mes === $mes;
                                }
                            );

                            $realizadasMes = $itemsMes
                                ->unique('id')
                                ->count();


                            $retrabajosMes = $retrabajosUnidad
                                ->filter(function ($item) use ($mes) {
                                    return (int) $item->mes === $mes;
                                })
                                ->sum('cantidad');


                            $kpi3Mes = $realizadasMes > 0 ? round((($realizadasMes - $retrabajosMes) / $realizadasMes) * 100, 2) : 0;

                            return [
                                'mes' => $mes,
                                'realizadas' => $realizadasMes,
                                'retrabajos' => $retrabajosMes,
                                'kpi3' => $kpi3Mes
                            ];
                        });

                    return [
                        'unit_id' => $first->unit_id,
                        'no_economico' => $first->no_economic,
                        'type' => $first->type,
                        'customer' => $first->customer,
                        'realizadas' => $realizadas,
                        'retrabajos' => $retrabajos,
                        'kpi3' => $kpi3,
                        'meses' => $mesesUnidad
                    ];
                })
                ->values();

            // -------------------- GUARDAR RESULTADO --------------------
            $resultado[$nombre] = [
                'general' => [
                    'realizadas' => $totalRealizadas,
                    'retrabajos' => $totalRetrabajos,
                    'kpi3' => $kpi3General
                ],
                'meses' => $meses,
                'unidades' => $unidades
            ];
        }

        // ================== RESPUESTA ========================
        return response()->json(['kpi3' => $resultado, 'retrabajos_list' => $retrabajosList]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'unit' => 'required|integer',
            'type'    => 'required|integer',
            'mes'     => 'required|integer|min:1|max:12',
            'year'    => 'required|integer',
            'cantidad'=> 'required|integer|min:0',
            'comment'=> 'required',
        ]);

        $retrabajo = Retrabajo::where([
            'unit' => $request->unit,
            'type'    => $request->type,
            'mes'     => $request->mes,
            'year'    => $request->year,
        ])->first();

        if ($retrabajo) {

            // ✅ Si existe → solo actualiza cantidad y el comentario
            $retrabajo->update([
                'cantidad' => $request->cantidad,
                'comment' => $request->comment
            ]);

            return response()->json([
                'message' => 'Retrabajo actualizado correctamente',
                'data' => $retrabajo
            ], 200);

        } else {

            // ✅ Si no existe → crear registro completo
            $nuevo = Retrabajo::create([
                'unit' => $request->unit,
                'type'    => $request->type,
                'mes'     => $request->mes,
                'year'    => $request->year,
                'cantidad'=> $request->cantidad,
                'comment'=> $request->comment,
            ]);

            return response()->json([
                'message' => 'Retrabajo creado correctamente',
                'data' => $nuevo
            ], 201);
        }
    }

    public function ordersByUnit(Request $request)
    {
        $type     = $request->type;
        $unit_id  = $request->unit_id;
        $mes      = $request->mes;

        $year = now()->year; // ✅ año actual

        $orders = DB::table('orders as o')

            ->join('order_details as od', 'od.id_order', '=', 'o.id')
            ->join('earrings as e', 'e.id', '=', 'od.id_earring')

            ->where('e.unit', $unit_id)
            ->where('e.type', $type)

            ->whereMonth('o.date_in', $mes)
            ->whereYear('o.date_in', $year) // ✅ IMPORTANTE

            ->whereNotNull('o.date_attended')
            ->where('o.status', 4)

            ->select(
                'o.id',
                DB::raw('MAX(o.date_attended) as date_attended'),
                DB::raw("
                    GREATEST(
                        TIMESTAMPDIFF(HOUR,  MIN(o.date_in), MAX(o.date_attended)), 0
                    ) as horas_mtto
                ")
            )
            ->groupBy('o.id')
            ->orderByDesc('date_attended')
            ->get();

        return response()->json($orders);
    }

    public function waitingHour(Request $request)
    {
        $request->validate([
            'unit_id'      => 'required|integer',
            'type'         => 'required|integer',
            'order_id'     => 'required|integer',
            'cantidad'     => 'required|numeric|min:0',
            'justification'=> 'nullable|string|max:500'
        ]);

        $waitingHour = WaitingHour::create([
            'unit_id'      => $request->unit_id,
            'type'         => $request->type,
            'order_id'     => $request->order_id,
            'hours'        => $request->cantidad,
            'justification'=> $request->justification,
            'performed_by' => Auth::id() // usuario actual
        ]);

        return response()->json([
            'message' => 'Horas de espera registradas correctamente',
            'data' => $waitingHour
        ], 201);
    }

    public function getWaitingHours(Request $request)
    {
        $month = $request->query('month'); // número 1-12 o "anual"
        $year  = $request->query('year');

        // 👇 cambia aquí si tu fecha de cierre es otra columna
        $fecha = 'COALESCE(o.date_attended, o.date)';

        $waitingHours = DB::table('waiting_hours as wh')
            ->join('units_all as u', function ($join) {
                $join->on('u.unit_id', '=', 'wh.unit_id')
                    ->on('u.type', '=', 'wh.type');
            })
            ->leftJoin('users as us', 'us.id', '=', 'wh.performed_by')
            ->leftJoin('orders as o', 'o.id', '=', 'wh.order_id')
            ->select(
                'wh.id',
                'wh.order_id',
                'wh.hours',
                'wh.justification',
                'wh.performed_by',
                DB::raw("CONCAT(us.name, ' ', us.a_paterno) as performed_by_name"),
                'u.type',
                'u.no_economic',
                DB::raw("MONTH($fecha) as mes"),
                DB::raw("YEAR($fecha) as year")
            )
            ->when(is_numeric($month), fn ($q) => $q->whereRaw("MONTH($fecha) = ?", [$month]))
            ->when($year, fn ($q) => $q->whereRaw("YEAR($fecha) = ?", [$year]))
            ->orderByDesc('wh.id')
            ->get();

        return response()->json($waitingHours);
    }

    public function deleteWaitingHours($id)
    {
        WaitingHour::find($id)->delete();
        return response()->json(['message' => 'Horas de espera eliminadas exitosamente.'], 201);
    }

    public function generarPDFDisponibilidad(Request $request)
    {
        $units = $request->input('units');
        $month = $request->input('month');
        $logistic = $request->input('logistic');
        $months = $request->input('months');

        if (!$units || empty($units)) {
            return response()->json(['message' => 'No se proporcionaron unidades'], 400);
        }

        // 🔹 Ordenar por número económico
        $units = collect($units)
            ->sortBy('no_economico')
            ->values()
            ->all();

        // 🔹 Fecha actual
        $fechaActual = Carbon::now();
        $fecha = $fechaActual->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY');

        // 🔹 Logo en base64
        $logoImagePath = public_path('imgPDF/logo.png');
        $logoImage = $this->getImageBase64($logoImagePath);

        $data = [
            'logoImage' => $logoImage,
            'units'     => $units,
            'month'     => $month,
            'months'    => $months, // 👈 NUEVO
            'logistic'  => $logistic,
            'fecha'     => $fecha,
        ];

        // 🔹 Renderizar vista
        $html = view('KPI 2 DISPONIBILIDAD UNIDADES', $data)->render();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $pdfContent = $dompdf->output();

        return response($pdfContent, 200)
            ->header('Content-Type', 'application/pdf');
    }

    public function generarPDFKPI1(Request $request)
    {
        $units = $request->input('units');
        $months = $request->input('months');
        $month = $request->input('month');
        $logistic = $request->input('logistic');

        if (!$units || empty($units)) {
            return response()->json(['message' => 'Sin datos'], 400);
        }

        // 🔹 ORDENAR
        $units = collect($units)
            ->sortBy('no_economico')
            ->values()
            ->all();

        $fecha = Carbon::now()->locale('es')
            ->isoFormat('dddd, D [de] MMMM [de] YYYY');

        // 🔹 Logo en base64
        $logoImagePath = public_path('imgPDF/logo.png');
        $logoImage = $this->getImageBase64($logoImagePath);


        $html = view('KPI 1 CUMPLIMIENTO PROGRAMA MTTO PREV', [
            'units' => $units,
            'months' => $months, // 👈 CLAVE
            'month' => $month,
            'logistic' => $logistic,
            'fecha' => $fecha,
            'logoImage' => $logoImage
        ])->render();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf');
    }

    public function generarPDFKPI3(Request $request)
    {
        $units = $request->input('units');
        $months = $request->input('months');
        $month = $request->input('month');
        $logistic = $request->input('logistic');

        if (!$units || empty($units)) {
            return response()->json(['message' => 'Sin datos'], 400);
        }

        $units = collect($units)
            ->sortBy('no_economico')
            ->values()
            ->all();

        $fecha = Carbon::now()->locale('es')
            ->isoFormat('dddd, D [de] MMMM [de] YYYY');

        $logoImage = $this->getImageBase64(public_path('imgPDF/logo.png'));

        $html = view('KPI 3 CONFIABILIDAD MTTO', [
            'units' => $units,
            'months' => $months,
            'month' => $month,
            'logistic' => $logistic,
            'fecha' => $fecha,
            'logoImage' => $logoImage
        ])->render();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf');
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