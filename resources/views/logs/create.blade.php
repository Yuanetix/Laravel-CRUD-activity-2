@extends('layouts.app')

@section('content')

<div class="container">

<h2 class="mb-4">Add Borrow Log</h2>

<form action="{{ route('logs.store') }}" method="POST">
@csrf

<div class="mb-3">
<label class="form-label">Book Title</label>
<input type="text" name="book_title" class="form-control">
</div>

<div class="mb-3">
<label class="form-label">Borrower Name</label>
<input type="text" name="borrower_name" class="form-control">
</div>

<div class="mb-3">
<label class="form-label">Return Status</label>
<select name="return_status" class="form-select">
<option value="borrowed">Borrowed</option>
<option value="returned">Returned</option>
</select>
</div>

<button class="btn btn-primary">Save</button>
<a href="{{ route('logs.index') }}" class="btn btn-secondary">Cancel</a>

</form>

</div>

@endsection