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
            <div class="col-6"><h3>Job Applications</h3></div>
            <div class="col-6">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">
                    <svg class="stroke-icon"><use href="../assets/svg/icon-sprite.svg#stroke-home"></use></svg></a></li>
                <li class="breadcrumb-item active">Job Applications</li>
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
                {{-- DataTable row-grouped by the role applied for (last column, hidden) --}}
                <table class="display" id="jobGroupTable" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Received</th>
                            <th>Action</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($applications as $index => $app)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ trim($app->first_name . ' ' . $app->last_name) }}</td>
                                <td>{{ $app->email }}</td>
                                <td>{{ $app->phone }}</td>
                                <td>{{ $app->created_at ? \Carbon\Carbon::parse($app->created_at)->format('d M Y, h:i A') : '-' }}</td>
                                <td>
                                    <a href="{{ route('manage-job-applications.show', $app->id) }}" class="btn btn-sm btn-primary">View</a>
                                    @if($app->resume_path)
                                        <a href="{{ route('manage-job-applications.resume', $app->id) }}" class="btn btn-sm btn-success">Resume</a>
                                    @endif
                                    <form action="{{ route('manage-job-applications.destroy', $app->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this application?')">Delete</button>
                                    </form>
                                </td>
                                <td>{{ $app->job_role ?: 'Unspecified' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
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

    @include('components.backend.rowgroup-script', ['tableId' => 'jobGroupTable', 'groupCol' => 6, 'colspan' => 6])

</body>
</html>
