@extends('admin.template')

@section('content')

<div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6"><h1>Contact Enquiries</h1></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{url('/admin/dashboard')}}">Home</a></li>
              <li class="breadcrumb-item active">Contact Enquiries</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="card">
          <div class="card-header fab-leads-header">
            <h3 class="card-title mb-0"><i class="fas fa-address-card mr-2"></i>Contact Form Submissions
              <span class="badge badge-secondary ml-2">{{ count($contacts) }}</span>
            </h3>
            @include('admin.partials.export-leads')
          </div>
          <div class="card-body">
            @include('admin.partials.leads-table', ['rows' => $contacts])
          </div>
        </div>
      </div>
    </section>
</div>

@include('admin.partials.detail-modal')

@endsection
