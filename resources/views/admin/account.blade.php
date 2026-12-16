@extends('admin.template')

@section('content')
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1>My account</h1></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ url('/admin/dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">My account</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-6">
          @if(session('msg'))<div class="alert alert-success">{{ session('msg') }}</div>@endif
          <div class="card">
            <div class="card-header"><h3 class="card-title mb-0"><i class="fas fa-key mr-2"></i>Change password</h3></div>
            <form method="post" action="{{ url('/admin/account') }}" autocomplete="off">
              @csrf
              <div class="card-body">
                <p class="text-muted mb-3">Logged in as <strong>{{ $username }}</strong>.</p>
                <div class="form-group">
                  <label for="current_password">Current password</label>
                  <input type="password" id="current_password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" autocomplete="current-password" required>
                  @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                  <label for="password">New password</label>
                  <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" minlength="10" required>
                  @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  <small class="form-text-help">At least 10 characters. A short sentence is easier to remember than random characters.</small>
                </div>
                <div class="form-group mb-0">
                  <label for="password_confirmation">New password again</label>
                  <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password" minlength="10" required>
                </div>
              </div>
              <div class="card-footer text-right">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i>Change password</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
