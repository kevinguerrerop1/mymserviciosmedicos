<?php

namespace App\Http\Controllers;

use App\Models\Examen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $baseQuery = Examen::query();

        // Aislamiento automático según el rol del usuario
        if ($user->hasRole('patologo')) {
            $baseQuery->where('patologo_id', $user->id);
        } elseif ($user->hasRole('laboratorio')) {
            $baseQuery->where('laboratorio_id', $user->laboratorio_id);
        }

        // 1. Métricas KPI principales
        $totalMes = (clone $baseQuery)
            ->whereMonth('fecha_recepcion', Carbon::now()->month)
            ->whereYear('fecha_recepcion', Carbon::now()->year)
            ->count();

        $pendientes = (clone $baseQuery)
            ->where('estado', 'PENDIENTE')
            ->count();

        $enEspera = (clone $baseQuery)
            ->where('estado', 'EN ESPERA INFORME COMPLEMENTARIO')
            ->count();

        $criticos = (clone $baseQuery)
            ->where('estado', 'INFORMADO RESULTADO CRÍTICO')
            ->count();

        $informadosMes = (clone $baseQuery)
            ->whereIn('estado', ['INFORMADO', 'INFORMADO RESULTADO CRÍTICO'])
            ->whereMonth('fecha_recepcion', Carbon::now()->month)
            ->whereYear('fecha_recepcion', Carbon::now()->year)
            ->count();

        // 2. Gráfico Dona: Distribución por Tipo de Estudio
        $porTipo = (clone $baseQuery)
            ->join('tipo_examenes', 'examenes.tipo_examen_id', '=', 'tipo_examenes.id')
            ->select('tipo_examenes.nombre', DB::raw('count(examenes.id) as total'))
            ->groupBy('tipo_examenes.nombre')
            ->get();

        // 3. Gráfico Barras: Flujo de los últimos 6 meses
        $ultimosMeses = [];
        for ($i = 5; $i >= 0; $i--) {
            $fecha = Carbon::now()->subMonths($i);
            $conteo = (clone $baseQuery)
                ->whereMonth('fecha_recepcion', $fecha->month)
                ->whereYear('fecha_recepcion', $fecha->year)
                ->count();

            $ultimosMeses[] = [
                'mes'   => ucfirst($fecha->translatedFormat('M Y')),
                'total' => $conteo,
            ];
        }

        // 4. Bandeja Prioritaria: Críticos y Pendientes más antiguos
        $requierenAtencion = (clone $baseQuery)
            ->with(['laboratorio', 'patologo', 'tipoExamen'])
            ->whereIn('estado', ['PENDIENTE', 'EN ESPERA INFORME COMPLEMENTARIO', 'INFORMADO RESULTADO CRÍTICO'])
            ->orderByRaw("FIELD(estado, 'INFORMADO RESULTADO CRÍTICO', 'PENDIENTE', 'EN ESPERA INFORME COMPLEMENTARIO')")
            ->orderBy('fecha_recepcion', 'asc')
            ->take(8)
            ->get();

        // 5. Ranking de Centros Derivadores (Solo Admin)
        $topLaboratorios = [];
        if ($user->hasRole('admin')) {
            $topLaboratorios = Examen::join('laboratorios', 'examenes.laboratorio_id', '=', 'laboratorios.id')
                ->select('laboratorios.nombre', DB::raw('count(examenes.id) as total'))
                ->whereMonth('examenes.fecha_recepcion', Carbon::now()->month)
                ->whereYear('examenes.fecha_recepcion', Carbon::now()->year)
                ->groupBy('laboratorios.nombre')
                ->orderByDesc('total')
                ->take(5)
                ->get();
        }

        return view('dashboard', compact(
            'totalMes',
            'pendientes',
            'enEspera',
            'criticos',
            'informadosMes',
            'porTipo',
            'ultimosMeses',
            'requierenAtencion',
            'topLaboratorios'
        ));
    }
}