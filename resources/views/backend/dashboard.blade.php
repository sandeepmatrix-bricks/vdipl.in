<!doctype html>
<html lang="en">

<head>
    @include('components.backend.head')
    <style>
        .stat-card { transition: transform .15s ease, box-shadow .15s ease; display:block; }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0,0,0,.08); }
        .stat-badge { font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 10px; }
        .dash-table td, .dash-table th { vertical-align: middle; }
    </style>
</head>

    @include('components.backend.header')

    <!--start sidebar wrapper-->
    @include('components.backend.sidebar')
    <!--end sidebar wrapper-->

    <div class="page-body">
      <div class="container-fluid">
        <div class="page-title">
          <div class="row">
            <div class="col-6"><h3>Dashboard</h3></div>
            <div class="col-6">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">
                    <svg class="stroke-icon"><use href="../assets/svg/icon-sprite.svg#stroke-home"></use></svg></a></li>
                <li class="breadcrumb-item active">Overview</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Container-fluid starts -->
      <div class="container-fluid">

        <!-- ===== Stat cards ===== -->
        <div class="row">
          @php
            $cards = [
              ['label' => 'Contact Enquiries', 'data' => $stats['contact'],  'url' => route('manage-enquiries.index', ['type' => 'contact']), 'border' => 'border-b-primary',   'bg' => 'bg-primary-light',   'icon' => 'fill-email'],
              ['label' => 'Service Enquiries', 'data' => $stats['service'],  'url' => route('manage-enquiries.index', ['type' => 'service']), 'border' => 'border-b-secondary', 'bg' => 'bg-secondary-light', 'icon' => 'fill-chat'],
              ['label' => 'Job Applications',  'data' => $stats['jobs'],     'url' => route('manage-job-applications.index'),                 'border' => 'border-b-success',   'bg' => 'bg-success-light',   'icon' => 'expense'],
              ['label' => 'Total Services',    'data' => $stats['services'], 'url' => route('manage-services.index'),                         'border' => 'border-b-warning',   'bg' => 'bg-warning-light',   'icon' => 'color-swatch'],
              ['label' => 'Total Projects',    'data' => $stats['projects'], 'url' => route('projects-details.index'),                        'border' => 'border-b-info',      'bg' => 'bg-info-light',      'icon' => 'tick-circle'],
            ];
          @endphp

          @foreach($cards as $card)
            <div class="col-xl-3 col-md-4 col-sm-6 mb-3">
              <a href="{{ $card['url'] }}" class="stat-card">
                <div class="card o-hidden small-widget h-100 mb-0">
                  <div class="card-body {{ $card['border'] }} border-2">
                    <span class="f-light f-w-500 f-14">{{ $card['label'] }}</span>
                    <div class="project-details">
                      <div class="project-counter">
                        <h2 class="f-w-600">{{ number_format($card['data']['total']) }}</h2>
                        @if(isset($card['data']['new']))
                          <span class="stat-badge {{ $card['data']['new'] > 0 ? 'bg-success text-white' : 'bg-light text-muted' }}">
                            +{{ $card['data']['new'] }} this week
                          </span>
                        @endif
                      </div>
                      <div class="product-sub {{ $card['bg'] }}">
                        <svg class="invoice-icon">
                          <use href="{{ asset('admin/assets/svg/icon-sprite.svg#' . $card['icon']) }}"></use>
                        </svg>
                      </div>
                    </div>
                  </div>
                </div>
              </a>
            </div>
          @endforeach
        </div>

        <!-- ===== Chart ===== -->
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h5>Submissions — last 7 days</h5>
              </div>
              <div class="card-body">
                <div id="dashboardChart"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- ===== Recent submissions ===== -->
        <div class="row">
          <div class="col-xl-6">
            <div class="card">
              <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h5>Recent Enquiries</h5>
                <a href="{{ route('manage-enquiries.index') }}" class="btn btn-sm btn-primary">View all</a>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table dash-table">
                    <thead>
                      <tr><th>Type</th><th>Name</th><th>Email</th><th>Received</th><th></th></tr>
                    </thead>
                    <tbody>
                      @forelse($recentEnquiries as $e)
                        <tr>
                          <td><span class="badge {{ $e->type === 'service' ? 'bg-info' : 'bg-secondary' }}">{{ ucfirst($e->type) }}</span></td>
                          <td>{{ $e->name }}</td>
                          <td>{{ $e->email }}</td>
                          <td>{{ $e->created_at ? \Carbon\Carbon::parse($e->created_at)->diffForHumans() : '-' }}</td>
                          <td><a href="{{ route('manage-enquiries.show', $e->id) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                        </tr>
                      @empty
                        <tr><td colspan="5" class="text-center text-muted">No enquiries yet.</td></tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <div class="col-xl-6">
            <div class="card">
              <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h5>Recent Job Applications</h5>
                <a href="{{ route('manage-job-applications.index') }}" class="btn btn-sm btn-primary">View all</a>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table dash-table">
                    <thead>
                      <tr><th>Name</th><th>Role</th><th>Received</th><th></th></tr>
                    </thead>
                    <tbody>
                      @forelse($recentApplications as $a)
                        <tr>
                          <td>{{ trim($a->first_name . ' ' . $a->last_name) }}</td>
                          <td>{{ $a->job_role }}</td>
                          <td>{{ $a->created_at ? \Carbon\Carbon::parse($a->created_at)->diffForHumans() : '-' }}</td>
                          <td>
                            <a href="{{ route('manage-job-applications.show', $a->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                            @if($a->resume_path)
                              <a href="{{ route('manage-job-applications.resume', $a->id) }}" class="btn btn-sm btn-outline-success">Resume</a>
                            @endif
                          </td>
                        </tr>
                      @empty
                        <tr><td colspan="4" class="text-center text-muted">No applications yet.</td></tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
      <!-- Container-fluid Ends -->

      <!-- footer start-->
      @include('components.backend.footer')
    </div>
    </div>

    @include('components.backend.main-js')

    <!-- ApexCharts (bundled with the theme) -->
    <script src="{{ asset('admin/assets/plugins/apexcharts-bundle/js/apexcharts.min.js') }}"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        if (typeof ApexCharts === 'undefined') return;
        var el = document.querySelector('#dashboardChart');
        if (!el) return;

        var options = {
          chart: { type: 'area', height: 320, toolbar: { show: false }, fontFamily: 'inherit' },
          series: [
            { name: 'Enquiries',        data: @json($enquirySeries) },
            { name: 'Job Applications', data: @json($jobSeries) }
          ],
          xaxis: { categories: @json($labels) },
          colors: ['#7366ff', '#54ba4a'],
          dataLabels: { enabled: false },
          stroke: { curve: 'smooth', width: 2 },
          fill: { type: 'gradient', gradient: { opacityFrom: 0.35, opacityTo: 0.05 } },
          legend: { position: 'top', horizontalAlign: 'right' },
          grid: { borderColor: 'rgba(0,0,0,.06)' },
          tooltip: { shared: true },
          yaxis: { labels: { formatter: function (v) { return Math.round(v); } } }
        };
        new ApexCharts(el, options).render();
      });
    </script>

</body>

</html>
