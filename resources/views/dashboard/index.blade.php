@extends('layouts.template')

@push('page-css')
  {{-- CSS específico del dashboard (gráficos) --}}
  <link rel="stylesheet" href="{{ asset('template/assets/vendor/libs/apex-charts/apex-charts.css') }}">
@endpush

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="row g-4">

    {{-- Tarjetas de KPIs --}}
    <div class="col-12 col-md-4">
      <div class="card h-100">
        <div class="card-body d-flex align-items-center">
          <div class="avatar me-3">
            <span class="avatar-initial rounded bg-label-primary"><i class="ti ti-users"></i></span>
          </div>
          <div>
            <h6 class="mb-1">Usuarios</h6>
            <h4 class="mb-0">{{ $usersCount }}</h4>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-4">
      <div class="card h-100">
        <div class="card-body d-flex align-items-center">
          <div class="avatar me-3">
            <span class="avatar-initial rounded bg-label-success"><i class="ti ti-package"></i></span>
          </div>
          <div>
            <h6 class="mb-1">Productos</h6>
            <h4 class="mb-0">{{ $productsCount }}</h4>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-4">
      <div class="card h-100">
        <div class="card-body d-flex align-items-center">
          <div class="avatar me-3">
            <span class="avatar-initial rounded bg-label-info"><i class="ti ti-building-store"></i></span>
          </div>
          <div>
            <h6 class="mb-1">Clientes</h6>
            <h4 class="mb-0">{{ $clientsCount }}</h4>
          </div>
        </div>
      </div>
    </div>

    {{-- Gráfico --}}
    <div class="col-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between">
          <h5 class="card-title mb-0">Resumen actual</h5>
        </div>
        <div class="card-body">
          <div id="chart-resumen"></div>
        </div>
      </div>
    </div>

    {{-- Últimos productos --}}
    <div class="col-12 col-lg-6">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between">
          <h5 class="card-title mb-0">Últimos productos</h5>
          <a href="{{ route('productos.index') }}" class="text-primary">Ver todos</a>
        </div>
        <div class="card-body">
          @if($latestProducts->count())
            <ul class="list-group list-group-flush">
              @foreach($latestProducts as $p)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  <div>
                    <div class="fw-semibold">{{ $p->nombre }}</div>
                    <small class="text-muted">SKU: {{ $p->sku }}</small>
                  </div>
                  <div class="text-end">
                    <div class="fw-semibold">${{ number_format($p->precio_venta ?? $p->precio_neto,0,',','.') }}</div>
                    <small class="text-muted">Stock: {{ $p->stock_actual }}</small>
                  </div>
                </li>
              @endforeach
            </ul>
          @else
            <p class="text-muted mb-0">No hay productos recientes.</p>
          @endif
        </div>
      </div>
    </div>

    {{-- Últimos clientes --}}
    <div class="col-12 col-lg-6">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between">
          <h5 class="card-title mb-0">Últimos clientes</h5>
          <a href="{{ route('clientes.index') }}" class="text-primary">Ver todos</a>
        </div>
        <div class="card-body">
          @if($latestClients->count())
            <ul class="list-group list-group-flush">
              @foreach($latestClients as $c)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  <div>
                    <div class="fw-semibold">{{ $c->razon_social }}</div>
                    <small class="text-muted">RUT: {{ $c->rut_empresa }}</small>
                  </div>
                  <div class="text-end">
                    <small class="text-muted">{{ $c->contacto_nombre }} · {{ $c->contacto_email }}</small>
                  </div>
                </li>
              @endforeach
            </ul>
          @else
            <p class="text-muted mb-0">No hay clientes recientes.</p>
          @endif
        </div>
      </div>
    </div>

    {{-- Últimos usuarios (opcional) --}}
    <div class="col-12">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between">
          <h5 class="card-title mb-0">Últimos usuarios</h5>
          <a href="{{ route('usuarios.index') }}" class="text-primary">Ver todos</a>
        </div>
        <div class="card-body">
          @if($latestUsers->count())
            <div class="table-responsive">
              <table class="table table-borderless">
                <thead>
                  <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Creado</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($latestUsers as $u)
                    <tr>
                      <td>{{ $u->name }}</td>
                      <td>{{ $u->email }}</td>
                      <td><small class="text-muted">{{ $u->created_at?->format('d-m-Y H:i') }}</small></td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @else
            <p class="text-muted mb-0">No hay usuarios recientes.</p>
          @endif
        </div>
      </div>
    </div>

  </div>
</div>
@endsection

@push('page-js')
  <script src="{{ asset('template/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const el = document.querySelector('#chart-resumen');
      if (!el) return;

      const labels = @json(array_keys($chartSeries));
      const data   = @json(array_values($chartSeries));

      const options = {
        chart: { type: 'bar', height: 320, toolbar: { show: false } },
        series: [{ name: 'Cantidad', data }],
        xaxis: { categories: labels },
        plotOptions: { bar: { borderRadius: 6, columnWidth: '40%' } },
        dataLabels: { enabled: false },
        grid: { strokeDashArray: 4 },
      };

      const chart = new ApexCharts(el, options);
      chart.render();
    });
  </script>
@endpush