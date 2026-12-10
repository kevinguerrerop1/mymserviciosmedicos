@extends('layouts.app')

@section('content')
    <div class="container-fluid py-2 px-md-3">

        <!-- ENCABEZADO -->
        <div
            class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2 border-bottom pb-3">
            <div>
                <h4 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <i class="bi bi-speedometer2 text-primary"></i> Panel Operativo de Trazabilidad
                </h4>
                <p class="text-muted small mb-0">
                    Resumen clínico en tiempo real • {{ \Carbon\Carbon::now()->translatedFormat('l d \d\e F, Y') }}
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('examenes.index') }}"
                    class="btn btn-primary btn-sm fw-bold d-flex align-items-center gap-2 px-3 py-2">
                    <i class="bi bi-list-ul"></i> Ir a Búsqueda de Exámenes
                </a>
            </div>
        </div>

        <!-- TARJETAS KPI -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-xl">
                <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #0f4c81 !important;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small fw-bold text-uppercase">Ingresos del Mes</span>
                            <i class="bi bi-clipboard2-pulse text-primary fs-4"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-0">{{ $totalMes }}</h3>
                        <small class="text-muted" style="font-size: 0.75rem;">Muestras recepcionadas</small>
                    </div>
                </div>
            </div>

            <div class="col-6 col-xl">
                <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #dc2626 !important;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small fw-bold text-uppercase">Pendientes</span>
                            <i class="bi bi-hourglass-split text-danger fs-4"></i>
                        </div>
                        <h3 class="fw-bold text-danger mb-0">{{ $pendientes }}</h3>
                        <small class="text-muted" style="font-size: 0.75rem;">En proceso o lectura</small>
                    </div>
                </div>
            </div>

            <div class="col-6 col-xl">
                <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #0284c7 !important;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small fw-bold text-uppercase">Complementarios</span>
                            <i class="bi bi-layers text-info fs-4"></i>
                        </div>
                        <h3 class="fw-bold text-info mb-0">{{ $enEspera }}</h3>
                        <small class="text-muted" style="font-size: 0.75rem;">En espera IHQ / ampliación</small>
                    </div>
                </div>
            </div>

            <div class="col-6 col-xl">
                <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #be123c !important;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small fw-bold text-uppercase">Resultados Críticos</span>
                            <i class="bi bi-exclamation-octagon-fill text-danger fs-4"></i>
                        </div>
                        <h3 class="fw-bold mb-0" style="color: #be123c;">{{ $criticos }}</h3>
                        <small class="text-muted" style="font-size: 0.75rem;">Notificación prioritaria</small>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl">
                <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #16a34a !important;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small fw-bold text-uppercase">Informados (Mes)</span>
                            <i class="bi bi-check-circle-fill text-success fs-4"></i>
                        </div>
                        <h3 class="fw-bold text-success mb-0">{{ $informadosMes }}</h3>
                        <small class="text-muted" style="font-size: 0.75rem;">Finalizados con PDF</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- GRÁFICOS ANALÍTICOS -->
        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 h-100">
                    <div
                        class="card-header bg-primary text-white py-2 px-3 d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-graph-up me-1"></i> Flujo Mensual de Muestras (Últimos 6 Meses)</span>
                    </div>
                    <div class="card-body bg-white p-3">
                        <canvas id="chartFlujoMensual" height="105"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-secondary text-white py-2 px-3">
                        <i class="bi bi-pie-chart me-1"></i> Distribución por Tipo de Estudio
                    </div>
                    <div class="card-body bg-white p-3 d-flex align-items-center justify-content-center">
                        <canvas id="chartTiposExamen" height="210"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- FILA INFERIOR: BANDEJA PRIORITARIA + RANKING CENTROS -->
        <div class="row g-4">
            <div class="{{ auth()->user()->hasRole('admin') ? 'col-lg-8' : 'col-12' }}">
                <div class="card shadow-sm border-0">
                    <div
                        class="card-header bg-secondary text-white py-2 px-3 d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-clock-history me-1"></i> Expedientes Prioritarios y Pendientes Antiguos</span>
                        <span class="badge bg-light text-dark">Top {{ $requierenAtencion->count() }}</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Correlativo</th>
                                    <th>Recepción</th>
                                    <th>Paciente</th>
                                    <th>Tipo</th>
                                    <th>Estado</th>
                                    <th class="text-end">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requierenAtencion as $item)
                                    <tr>
                                        <td class="fw-bold text-primary">{{ $item->numero_correlativo }}</td>
                                        <td>
                                            {{ \Carbon\Carbon::parse($item->fecha_recepcion)->format('d/m/Y') }}
                                            <small class="d-block text-muted" style="font-size: 0.72rem;">
                                                Hace {{ \Carbon\Carbon::parse($item->fecha_recepcion)->diffInDays(now()) }}
                                                días
                                            </small>
                                        </td>
                                        <td>
                                            <span class="fw-semibold text-dark d-block">{{ $item->paciente_nombre }}</span>
                                            <small class="text-muted">{{ $item->paciente_rut }}</small>
                                        </td>
                                        <td><span
                                                class="badge bg-light text-dark border">{{ $item->tipoExamen->nombre ?? '-' }}</span>
                                        </td>
                                        <td>
                                            @if ($item->estado === 'INFORMADO RESULTADO CRÍTICO')
                                                <span class="badge-estado estado-critico">CRÍTICO</span>
                                            @elseif($item->estado === 'PENDIENTE')
                                                <span class="badge-estado estado-pendiente">PENDIENTE</span>
                                            @else
                                                <span class="badge-estado estado-espera">EN ESPERA</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('examenes.show', $item->id) }}"
                                                class="btn btn-outline-dark btn-sm">
                                                <i class="bi bi-eye"></i> Ver
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            No hay expedientes pendientes ni críticos en este momento.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @hasrole('admin')
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-primary text-white py-2 px-3">
                            <i class="bi bi-building me-1"></i> Centros Derivadores (Mes Actual)
                        </div>
                        <div class="card-body bg-white p-3">
                            @forelse($topLaboratorios as $lab)
                                @php
                                    $porcentaje = $totalMes > 0 ? round(($lab->total / $totalMes) * 100) : 0;
                                @endphp
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between small fw-bold mb-1">
                                        <span class="text-dark">{{ $lab->nombre }}</span>
                                        <span class="text-primary">{{ $lab->total }} muestras ({{ $porcentaje }}%)</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar" role="progressbar"
                                            style="width: {{ $porcentaje }}%; background-color: #3d7a99;"></div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted small text-center my-4">Sin registros en el mes actual.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endhasrole
        </div>

    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Gráfico de Barras: Flujo Mensual
            const datosMeses = @json($ultimosMeses);
            new Chart(document.getElementById('chartFlujoMensual'), {
                type: 'bar',
                data: {
                    labels: datosMeses.map(d => d.mes),
                    datasets: [{
                        label: 'Exámenes Recepcionados',
                        data: datosMeses.map(d => d.total),
                        backgroundColor: 'rgba(61, 122, 153, 0.85)',
                        borderColor: '#0f4c81',
                        borderWidth: 1,
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });

            // 2. Gráfico Dona: Tipos de Examen
            const datosTipos = @json($porTipo);
            new Chart(document.getElementById('chartTiposExamen'), {
                type: 'doughnut',
                data: {
                    labels: datosTipos.map(t => t.nombre),
                    datasets: [{
                        data: datosTipos.map(t => t.total),
                        backgroundColor: ['#3d7a99', '#0d9488', '#0a2540', '#f59e0b', '#64748b'],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        });
    </script>
@endsection
