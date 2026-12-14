@extends('admin.layout')

@section('title', 'Account & Password')
@section('page_title', 'Administrator Profile & Password')

@section('content')
  <div class="card" style="max-width:600px;">
    <div class="card-header">
      <div>
        <div class="card-title">Update Administrator Account</div>
        <div class="card-sub">Ubah nama, email login CMS, atau perbarui password akun administrator</div>
      </div>
    </div>
    <form method="POST" action="{{ route('admin.profile.update') }}">
      @csrf
      <div class="form-group">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Login Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
      </div>

      <hr style="border:none;border-top:1px solid var(--border-color);margin:20px 0;">

      <div class="form-group">
        <label class="form-label">Current Password (Isi jika ingin mengganti password)</label>
        <input type="password" name="current_password" class="form-control" placeholder="••••••••">
      </div>
      <div class="grid-2">
        <div class="form-group">
          <label class="form-label">New Password</label>
          <input type="password" name="new_password" class="form-control" placeholder="Minimal 6 karakter">
        </div>
        <div class="form-group">
          <label class="form-label">Confirm New Password</label>
          <input type="password" name="new_password_confirmation" class="form-control" placeholder="Ulangi password baru">
        </div>
      </div>

      <button type="submit" class="btn btn-primary">Save Profile &amp; Security</button>
    </form>
  </div>
@endsection
