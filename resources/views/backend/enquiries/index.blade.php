<!doctype html>
<html lang="en">

<head>
    @include('components.backend.head')
</head>

    @include('components.backend.header')

    <!--start sidebar wrapper-->
    @include('components.backend.sidebar')
    <!--end sidebar wrapper-->

    <div class="page-body">
      <div class="container-fluid">
        <div class="page-title">
          <div class="row">
            <div class="col-6"><h3>{{ $type === 'contact' ? 'Contact Enquiries' : ($type === 'service' ? 'Service Enquiries' : 'All Enquiries') }}</h3></div>
            <div class="col-6">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">
                    <svg class="stroke-icon"><use href="../assets/svg/icon-sprite.svg#stroke-home"></use></svg></a></li>
                <li class="breadcrumb-item active">Enquiries</li>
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

                @if(session('message'))
                    <div class="alert alert-success">{{ session('message') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="table-responsive custom-scrollbar">
                @if($type === 'service')
                    {{-- Service enquiries: DataTable row-grouped by service name (last column, hidden) --}}
                    <table class="display" id="enquiryGroupTable" style="width:100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Received</th>
                                <th>Action</th>
                                <th>Service</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($enquiries as $index => $enquiry)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $enquiry->name }}</td>
                                    <td>{{ $enquiry->email }}</td>
                                    <td>{{ $enquiry->phone }}</td>
                                    <td>{{ $enquiry->created_at ? \Carbon\Carbon::parse($enquiry->created_at)->format('d M Y, h:i A') : '-' }}</td>
                                    <td>
                                        <a href="{{ route('manage-enquiries.show', $enquiry->id) }}" class="btn btn-sm btn-primary">View</a>
                                        <form action="{{ route('manage-enquiries.destroy', $enquiry->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this enquiry?')">Delete</button>
                                        </form>
                                    </td>
                                    <td>{{ $enquiry->service_name ?: 'Unspecified' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    {{-- Contact (or all) enquiries: plain DataTable --}}
                    <table class="display" id="basic-1">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Received</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($enquiries as $index => $enquiry)
                                @include('backend.enquiries._row', ['enquiry' => $enquiry, 'no' => $index + 1])
                            @endforeach
                        </tbody>
                    </table>
                @endif
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
      @include('components.backend.footer')
    </div>
  </div>

    @include('components.backend.main-js')

    @if($type === 'service')
        @include('components.backend.rowgroup-script', ['tableId' => 'enquiryGroupTable', 'groupCol' => 6, 'colspan' => 6])
    @endif

</body>
</html>
