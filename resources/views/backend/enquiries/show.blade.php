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
            <div class="col-6"><h3>Enquiry Detail</h3></div>
            <div class="col-6">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('manage-enquiries.index') }}">Enquiries</a></li>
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
                <a href="{{ route('manage-enquiries.index') }}" class="btn btn-secondary btn-sm mb-3">&larr; Back</a>
                <table class="table table-bordered">
                    <tr><th style="width:220px;">Type</th><td>{{ ucfirst($enquiry->type) }}</td></tr>
                    <tr><th>Name</th><td>{{ $enquiry->name }}</td></tr>
                    <tr><th>Email</th><td><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></td></tr>
                    <tr><th>Phone</th><td>{{ $enquiry->phone }}</td></tr>
                    @if($enquiry->service_name)
                    <tr><th>Service</th><td>{{ $enquiry->service_name }}</td></tr>
                    @endif
                    <tr><th>Message</th><td>{{ $enquiry->message }}</td></tr>
                    <tr><th>IP Address</th><td>{{ $enquiry->ip_address }}</td></tr>
                    <tr><th>User Agent</th><td>{{ $enquiry->user_agent }}</td></tr>
                    <tr><th>Received</th><td>{{ $enquiry->created_at ? \Carbon\Carbon::parse($enquiry->created_at)->format('d M Y, h:i A') : '-' }}</td></tr>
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
