<!doctype html>
<html lang="en">

<head>
    @include('components.backend.head')
</head>

    @include('components.backend.header')
    @include('components.backend.sidebar')

    <div class="page-body">
      <div class="container-fluid">
        <div class="page-title">
          <div class="row">
            <div class="col-6"><h3>Application Detail</h3></div>
            <div class="col-6">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('manage-job-applications.index') }}">Job Applications</a></li>
                <li class="breadcrumb-item active">Detail</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="container-fluid">
        <div class="row">
          <div class="col-sm-12">
            <div class="card">
              <div class="card-body">
                <a href="{{ route('manage-job-applications.index') }}" class="btn btn-secondary btn-sm mb-3">&larr; Back</a>
                <table class="table table-bordered">
                    <tr><th style="width:220px;">Name</th><td>{{ trim($application->first_name . ' ' . $application->last_name) }}</td></tr>
                    <tr><th>Email</th><td><a href="mailto:{{ $application->email }}">{{ $application->email }}</a></td></tr>
                    <tr><th>Phone</th><td>{{ $application->phone }}</td></tr>
                    <tr><th>Subject</th><td>{{ $application->subject }}</td></tr>
                    <tr><th>Position Applied</th><td>{{ $application->job_role }}</td></tr>
                    <tr><th>Message</th><td>{{ $application->message }}</td></tr>
                    <tr><th>Resume</th><td>
                        @if($application->resume_path)
                            <a href="{{ route('manage-job-applications.resume', $application->id) }}" class="btn btn-sm btn-success">Download {{ $application->resume_original_name }}</a>
                        @else
                            <span class="text-muted">Not provided</span>
                        @endif
                    </td></tr>
                    <tr><th>IP Address</th><td>{{ $application->ip_address }}</td></tr>
                    <tr><th>User Agent</th><td>{{ $application->user_agent }}</td></tr>
                    <tr><th>Received</th><td>{{ $application->created_at ? \Carbon\Carbon::parse($application->created_at)->format('d M Y, h:i A') : '-' }}</td></tr>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    @include('components.backend.footer')
    @include('components.backend.main-js')

</body>
</html>
