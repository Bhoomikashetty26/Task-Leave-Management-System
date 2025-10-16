@extends('layout')

@section('title', 'Edit User')

@section('content')
<h2 class="text-center">Edit Submit Lead</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('update.submit-user', $user->id) }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Name:</label>
        <input type="text" name="name" class="form-control" value="{{ json_decode($user->form_data, true)['name'] ?? '' }}" required>
    </div>

    <div class="mb-3">
        <label>Email:</label>
        <input type="email" name="email" class="form-control" value="{{ json_decode($user->form_data, true)['email'] ?? '' }}" required>
    </div>

    <div class="mb-3">
        <label>Phone No.:</label>
        <input type="text" name="phone" class="form-control" value="{{ json_decode($user->form_data, true)['phone'] ?? '' }}" required>
    </div>

    <div class="mb-3">
        <label>Comments:</label>
        <textarea name="comments" class="form-control">{{ $user->comments }}</textarea>
    </div>

    <div class="mb-3">
        <label>Status:</label>
        <select name="status" class="form-control">
            <option value="" disabled {{ $user->status == 'Pending' ? 'selected' : '' }}>Select Status</option>
            <option value="RNR" {{ $user->status == 'RNR' ? 'selected' : '' }}>RNR</option>
            <option value="Sales Qualified" {{ $user->status == 'Sales Qualified' ? 'selected' : '' }}>Sales Qualified</option>
            <option value="Quotation" {{ $user->status == 'Quotation' ? 'selected' : '' }}>Quotation</option>
            <option value="Tech Qualified" {{ $user->status == 'Tech Qualified' ? 'selected' : '' }}>Tech Qualified</option>
            <option value="Nego" {{ $user->status == 'Nego' ? 'selected' : '' }}>Nego</option>
            <option value="Won" {{ $user->status == 'Won' ? 'selected' : '' }}>Won</option>
            <option value="Lost" {{ $user->status == 'Lost' ? 'selected' : '' }}>Lost</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('submitted.users') }}" class="btn btn-secondary">Cancel</a>
</form>

@endsection
