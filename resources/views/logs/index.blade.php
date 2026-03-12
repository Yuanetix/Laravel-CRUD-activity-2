@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Borrow Logs</h2>
        <a href="{{ route('logs.create') }}" class="btn btn-primary">Add Log</a>
    </div>

@if ($logs->isEmpty())

<p>No logs yet. Add one to get started.</p>

@else

<table class="table table-bordered">

<thead class="table-light">
<tr>
<th>Book Title</th>
<th>Borrower Name</th>
<th>Borrow Time</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

@foreach ($logs as $log)

<tr>

<td>{{ $log->book_title }}</td>

<td>{{ $log->borrower_name }}</td>

<td>{{ $log->created_at->format('M j, Y g:i A') }}</td>

<td>
@if ($log->return_status == 'borrowed')
<span class="badge bg-warning text-dark">Borrowed</span>
@else
<span class="badge bg-success">Returned</span>
@endif
</td>

<td>

<a href="{{ route('logs.edit', $log) }}" class="btn btn-sm btn-primary">
Edit
</a>

<form action="{{ route('logs.destroy', $log) }}" method="POST" style="display:inline;">
@csrf
@method('DELETE')

<button class="btn btn-sm btn-danger"
onclick="return confirm('Delete this log?')">
Delete
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

@endif

</div>

@endsection