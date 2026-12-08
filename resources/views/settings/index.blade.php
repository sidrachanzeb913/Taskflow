@extends('layouts.app')

@section('title', 'Settings')
@section('page_title', 'Settings')
@section('page_subtitle', 'Manage your profile details and account preferences')

@section('content')
<div class="card border rounded-4 p-4" style="max-width: 640px;">
  <div class="d-flex align-items-center gap-3 pb-3 mb-4 border-bottom">
    <span class="tf-avatar-lg">{{ $user->initials() }}</span>
    <div>
      <h2 class="h6 fw-bold mb-0">{{ $user->name }}</h2>
      <div class="small text-muted">{{ $user->email }} · <span class="text-capitalize text-primary fw-medium">{{ $user->role }}</span></div>
    </div>
  </div>

  <form method="POST" action="{{ route('settings.update') }}" class="vstack gap-3">
    @csrf
    @method('PUT')
    <div>
      <label class="form-label small fw-medium">Display Name</label>
      <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-control">
    </div>
    <div>
      <label class="form-label small fw-medium">Job Title</label>
      <input type="text" name="title" value="{{ old('title', $user->title) }}" required class="form-control">
    </div>
    <div class="d-flex justify-content-end pt-2">
      <button type="submit" class="btn btn-primary">Save Profile</button>
    </div>
  </form>
</div>
@endsection
