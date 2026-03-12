@extends('layouts.app')

@section('content')

<div class="container">

<h2 class="mb-4">Edit Borrow Log</h2>

<form action="{{ route('logs.update', $log) }}" method="POST">
@csrf
@method('PUT')

<div class="mb-3">
<label class="form-label">Book Title</label>
<input type="text" name="book_title"
class="form-control"
value="{{ $log->book_title }}">
</div>

<div class="mb-3">
<label class="form-label">Borrower Name</label>
<input type="text" name="borrower_name"
class="form-control"
value="{{ $log->borrower_name }}">
</div>

<div class="mb-3">
<label class="form-label">Return Status</label>

<select name="return_status" class="form-select">

<option value="borrowed"
{{ $log->return_status == 'borrowed' ? 'selected' : '' }}>
Borrowed
</option>

<option value="returned"
{{ $log->return_status == 'returned' ? 'selected' : '' }}>
Returned
</option>

</select>

</div>

<button class="btn btn-primary">Update</button>
<a href="{{ route('logs.index') }}" class="btn btn-secondary">Cancel</a>

</form>

</div>

@endsection