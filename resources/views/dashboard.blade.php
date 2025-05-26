@extends('layouts.app')

@section('content')
<style>

/* Colores personalizados */
.icon.purple {
    background-color: #9b51e0;
}
.icon.success {
    background-color: #16c995;
}
.icon.primary {
    background-color: #2f80ed;
}
.icon.orange {
    background-color: #f2994a;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- ========== title-wrapper start ========== -->
<div class="title-wrapper pt-30">
  <div class="row align-items-center">
    <div class="col-md-6">
      <div class="title">
        <h2>Dashboard</h2>
      </div>
    </div>
  </div>
</div>
<!-- ========== title-wrapper end ========== -->

<div class="row">
  <div class="col-xl-3 col-lg-4 col-sm-6">
    <div class="icon-card mb-30">
      <div class="icon purple">💧</div>
      <div class="content">
        <h6 class="mb-10">Bautizos</h6>
        <h3 class="text-bold mb-10">104567</h3>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-lg-4 col-sm-6">
    <div class="icon-card mb-30">
      <div class="icon success">⭐</div>
      <div class="content">
        <h6 class="mb-10">Primera Comunión</h6>
        <h3 class="text-bold mb-10">34567</h3>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-lg-4 col-sm-6">
    <div class="icon-card mb-30">
      <div class="icon primary">✅</div>
      <div class="content">
        <h6 class="mb-10">Confirmaciones</h6>
        <h3 class="text-bold mb-10">44567</h3>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-lg-4 col-sm-6">
    <div class="icon-card mb-30">
      <div class="icon orange">❤️</div>
      <div class="content">
        <h6 class="mb-10">Matrimonios</h6>
        <h3 class="text-bold mb-10">74567</h3>
      </div>
    </div>
  </div>
</div>


<!-- Primer Diagrama -->
<div class="row">
  <div class="col-lg-13">
    <div class="card-style mb-30">
      <div class="title d-flex flex-wrap align-items-center justify-content-between">
        <div class="left">
          <h6 class="text-medium mb-2">Estadisticas de Sacramentos</h6>
        </div>
        <div class="right">
          <div class="select-style-1 mb-2">
            <div class="select-position select-sm">
              <select class="light-bg">
                <option value="">Last Month</option>
                <option value="">Last 3 Months</option>
                <option value="">Last Year</option>
              </select>
            </div>
          </div>
        </div>
      </div>

      <div class="chart">
        <div id="legend3">
          <ul class="legend3 d-flex flex-wrap align-items-center mb-30">
            <li>
              <div class="d-flex">
                <span class="bg-color primary-bg"> </span>
                <div class="text">
                  <p class="text-sm text-success">
                    <span class="text-dark">Bautizos</span>
                  </p>
                </div>
              </div>
            </li>
            <li>
              <div class="d-flex">
                <span class="bg-color orange-bg"></span>
                <div class="text">
                  <p class="text-sm text-danger">
                    <span class="text-dark">Matrimonios</span>
                  </p>
                </div>
              </div>
            </li>
          </ul>
        </div>
        <canvas id="Chart3" style="width: 100%; height: 450px; margin-left: -35px;"></canvas>
      </div>
    </div>
  </div>
</div>
<script>
  const ctx = document.getElementById('Chart3').getContext('2d');
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
      datasets: [
        {
          label: 'Revenue',
          data: [12000, 19000, 3000, 5000, 2000, 30000],
          borderColor: '#2F80ED',
          backgroundColor: 'rgba(47, 128, 237, 0.2)',
          fill: true,
          tension: 0.4
        },
        {
          label: 'Order',
          data: [2000, 1000, 500, 2000, 3000, 1000],
          borderColor: '#F2994A',
          backgroundColor: 'rgba(242, 153, 74, 0.2)',
          fill: true,
          tension: 0.4
        }
      ]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          display: false // Leyenda personalizada arriba
        }
      },
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
</script>
@endsection
