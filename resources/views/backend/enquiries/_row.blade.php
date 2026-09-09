<tr>
    <td>{{ $no }}</td>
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
</tr>
