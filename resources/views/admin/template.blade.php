<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta http-equiv="x-ua-compatible" content="ie=edge">

  <title>Admin | Fab Aesthetics</title>
  @include('partials.favicons')

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="{{asset('admin_assets/plugins/fontawesome-free/css/all.min.css')}}">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="{{asset('admin_assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('admin_assets/dist/css/adminlte.min.css')}}">
  <!-- Custom style -->
  <link rel="stylesheet" href="{{asset('admin_assets/dist/css/custom-style.css')}}">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">

  <!-- DataTables -->
  <link rel="stylesheet" href="{{asset('admin_assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
  <link rel="stylesheet" href="{{asset('admin_assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
  <link rel="stylesheet" href="{{asset('admin_assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css')}}">

  <!-- FAB Aesthetics admin brand theme -->
  <style>
    :root{ --fab:#671b32; --fab-dark:#4c1425; --fab-soft:#faf4f5; }
    .sidebar-dark-primary{ background:#3a0f1c; }
    .brand-link{ background:var(--fab-dark); }
    .brand-link .brand-text{ font-weight:600; letter-spacing:.02em; }
    .nav-sidebar .nav-link.active,
    .nav-sidebar>.nav-item>.nav-link.active{
      background:var(--fab)!important; color:#fff!important;
      box-shadow:0 3px 10px rgba(0,0,0,.25);
    }
    .nav-sidebar .nav-link:hover{ background:rgba(255,255,255,.08); }
    .btn-primary{ background:var(--fab); border-color:var(--fab); }
    .btn-primary:hover,.btn-primary:focus{ background:var(--fab-dark); border-color:var(--fab-dark); }
    a{ color:var(--fab); }
    .card-primary:not(.card-outline)>.card-header{ background:var(--fab); }
    .content-header h1{ color:var(--fab); font-weight:600; }
    .table thead th{ background:var(--fab-soft); color:var(--fab-dark); border-bottom:2px solid #ecdfe2; white-space:nowrap; }
    .table td{ vertical-align:middle; }
    .fab-thumb{ width:70px; height:52px; object-fit:cover; border-radius:8px; border:1px solid #eee; }
    .fab-cell-title{ font-weight:600; color:#33262b; max-width:260px; }
    .fab-cell-muted{ color:#8a7b80; font-size:.86rem; }
    .fab-badge{ display:inline-block; background:var(--fab-soft); color:var(--fab-dark);
      border:1px solid #ecdfe2; border-radius:999px; padding:2px 10px; font-size:.76rem; font-weight:600; white-space:nowrap; }
    .fab-excerpt{ max-width:320px; color:#6b5b60; font-size:.85rem;
      display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
    .fab-msg-preview{ color:#5a4c50; font-size:.88rem; overflow-wrap:anywhere;
      display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; }
    /* navbar logo sized to AdminLTE's 57px fixed header (a taller bar hides page titles underneath it) */
    .fab-navbar-logo{ height:40px; width:auto; display:block; }
    /* dashboard stat tiles */
    .fab-stat{ display:flex; flex-direction:row; align-items:center; gap:14px; padding:18px; color:#33262b; border-radius:10px; transition:box-shadow .2s; }
    .fab-stat:hover{ color:#33262b; text-decoration:none; box-shadow:0 6px 18px rgba(103,27,50,.15); }
    .fab-stat-ico{ flex:none; width:48px; height:48px; border-radius:12px; background:var(--fab-soft); color:var(--fab); display:grid; place-items:center; font-size:1.25rem; }
    .fab-stat-body{ display:flex; flex-direction:column; line-height:1.25; }
    .fab-stat-value{ font-size:1.6rem; font-weight:700; color:var(--fab); }
    .fab-stat-label{ font-weight:600; font-size:.9rem; }
    .fab-stat-sub{ font-size:.8rem; color:#8a7b80; }
    /* enquiry tables */
    .fab-leads td{ vertical-align:top; }
    .fab-leads .fab-date{ font-weight:600; color:#33262b; white-space:nowrap; }
    .fab-leads .fab-lead-name{ font-weight:600; color:#33262b; overflow-wrap:anywhere; min-width:130px; }
    .fab-wrap{ overflow-wrap:anywhere; }
    .fab-leads .fab-badge{ white-space:normal; }
    .fab-leads-header{ display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; }
    .fab-leads-header::after{ display:none; }
    .fab-leads-header .card-title{ float:none; }
    .fab-export-form{ display:flex; align-items:center; gap:8px; margin:0; }
    .fab-export-form select{ width:auto; min-width:150px; }
    .fab-export-label{ font-size:.85rem; color:#6b5b60; font-weight:600; }
    @media (max-width:575px){ .fab-export-form{ width:100%; } .fab-export-form select{ flex:1; min-width:0; } }
    .fab-leads .fab-contact{ min-width:250px; }
    @media (max-width:575px){
      .content-wrapper .card-body{ padding:.6rem; }
      .fab-leads th, .fab-leads td{ padding:.5rem .45rem; }
      .fab-leads .fab-lead-name{ min-width:0; }
      .fab-leads .fab-date{ white-space:normal; }
      .fab-leads .fab-view-btn{ padding:.25rem .45rem; }
    }
    .fab-stat.is-hot{ border:1px solid var(--fab); }
    .fab-stat.is-hot .fab-stat-ico{ background:var(--fab); color:#fff; }
    .fab-nodate{ color:#8a6d3b; font-weight:600; font-size:.85rem; }
    .fab-range{ font-size:.78rem; line-height:1.3; margin-top:2px; }
    .fab-lead-line{ font-size:.85rem; margin-top:2px; }
    .fab-leads tr.is-new .fab-lead-name{ font-weight:700; }
    /* landing pages */
    .fab-lp-list{ display:grid; grid-template-columns:repeat(auto-fill,minmax(420px,1fr)); gap:16px; }
    @media (max-width:575px){ .fab-lp-list{ grid-template-columns:1fr; } }
    .fab-lp-card{ margin:0; border-left:4px solid #d6cbcd; }
    .fab-lp-card.is-live{ border-left-color:#28a745; }
    .fab-lp-top{ display:flex; justify-content:space-between; gap:12px; align-items:flex-start; }
    .fab-lp-title{ font-size:1.05rem; font-weight:700; margin:.5rem 0 .2rem; color:#33262b; }
    .fab-lp-url{ font-size:.82rem; color:#7a6461; word-break:break-all; }
    .fab-lp-switch{ flex:none; }
    .fab-lp-meta{ display:grid; grid-template-columns:1fr 1fr; gap:8px 16px; margin:14px 0 12px; font-size:.86rem; }
    .fab-lp-meta dt{ font-weight:600; color:#7a6461; font-size:.74rem; text-transform:uppercase; letter-spacing:.04em; }
    .fab-lp-meta dd{ margin:0; }
    .fab-lp-actions{ display:flex; gap:6px; flex-wrap:wrap; }
    /* celebrities */
    .fab-celeb-grid{ display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:16px; }
    .fab-celeb-card{ border:1px solid #ecdfe2; border-radius:10px; overflow:hidden; background:#fff; display:flex; flex-direction:column; }
    .fab-celeb-card.is-hidden .fab-celeb-photo img{ opacity:.4; }
    .fab-celeb-photo{ background:var(--fab-soft); height:220px; display:flex; align-items:center; justify-content:center; padding:8px; }
    .fab-celeb-photo img{ max-width:100%; max-height:100%; object-fit:contain; border-radius:6px; }
    .fab-celeb-body{ padding:10px 12px 12px; }
    .fab-celeb-actions{ margin-top:8px; display:flex; gap:6px; flex-wrap:wrap; }
    .fab-celeb-preview{ max-width:260px; max-height:260px; border-radius:8px; border:1px solid #eee; display:block; }
    /* sidebar */
    .fab-brand-mark{ width:30px; height:auto; max-height:40px; margin-left:.6rem; margin-right:.6rem; opacity:1; box-shadow:none!important; }
    .nav-sidebar .nav-header{ color:rgba(255,255,255,.45); font-size:.72rem; letter-spacing:.08em; padding:.9rem 1rem .35rem; }
    .fab-new-badge{ background:#e8a2af; color:#3a0f1c; font-weight:700; }
    /* status tabs */
    .fab-tabs{ display:flex; flex-wrap:wrap; gap:6px; padding:12px 20px 0; border-bottom:1px solid #eee; }
    .fab-tab{ padding:7px 12px; border-radius:8px 8px 0 0; color:#6b5b60; font-weight:600; font-size:.88rem; border-bottom:2px solid transparent; }
    .fab-tab:hover{ color:var(--fab); text-decoration:none; background:var(--fab-soft); }
    .fab-tab.active{ color:var(--fab); border-bottom-color:var(--fab); background:var(--fab-soft); }
    .fab-tab-count{ display:inline-block; min-width:22px; padding:0 6px; margin-left:4px; border-radius:999px; background:#eee; color:#555; font-size:.75rem; text-align:center; }
    .fab-tab.has-new .fab-tab-count{ background:var(--fab); color:#fff; }
    /* status pills */
    .fab-status{ display:inline-block; padding:2px 10px; border-radius:999px; font-size:.76rem; font-weight:700; white-space:nowrap; }
    .st-new{ background:#671b32; color:#fff; }
    .st-contacted{ background:#fff3cd; color:#7a5a00; }
    .st-booked{ background:#d4edda; color:#155724; }
    .st-closed{ background:#e9ecef; color:#555; }
    .st-spam{ background:#f8d7da; color:#842029; }
    .st-none{ background:transparent; color:#9a8a8f; border:1px dashed #d8cdd0; font-weight:600; }
    .fab-note-ico{ color:#c9a227; margin-left:4px; }
    .fab-leads tr.is-new .fab-lead-name::before{ content:''; display:inline-block; width:8px; height:8px; border-radius:50%; background:var(--fab); margin-right:6px; vertical-align:middle; }
    .fab-check-col{ width:34px; text-align:center; }
    .fab-check-col input{ width:16px; height:16px; cursor:pointer; vertical-align:middle; }
    .fab-note{ background:#fbf6ec; border:1px solid #f0e2c4; color:#6b5520; border-radius:8px; padding:8px 12px; font-size:.86rem; margin-bottom:12px; }
    .fab-bulk{ display:flex; flex-wrap:wrap; align-items:center; gap:8px; background:var(--fab-soft); border:1px solid #ecdfe2; border-radius:8px; padding:8px 12px; margin-bottom:12px; }
    .fab-bulk[hidden]{ display:none; }
    .fab-bulk select{ width:auto; }
    /* enquiry popup */
    .fab-quick .btn{ margin-right:6px; margin-bottom:4px; }
    .fab-manage{ margin-top:14px; padding-top:14px; border-top:1px solid #eee; }
    .fab-manage label{ font-weight:600; font-size:.86rem; }
    .fab-save-msg{ margin:0; font-size:.85rem; color:#155724; min-height:1.2em; }
    .fab-save-msg.is-error{ color:#b3123a; }
    @media (max-width:767px){
      .card .fab-tabs{ flex-wrap:nowrap; overflow-x:auto; padding:10px 12px 0; -webkit-overflow-scrolling:touch; scrollbar-width:thin; }
      .card .fab-tabs .fab-tab{ white-space:nowrap; flex:none; }
    }
    @media (max-width:575px){
      .table.fab-leads thead th{ white-space:normal; width:auto!important; }
      .table.fab-leads td{ word-break:break-word; }
    }
    /* DataTables "+" control sits in the first (Received) column */
    table.dataTable.dtr-inline.collapsed>tbody>tr>td.dtr-control{ padding-left:34px; }
    #detailModal dt{ font-weight:600; } #detailModal dd{ margin-bottom:.5rem; }
    .fab-actions .btn{ margin:2px; }
    .form-text-help{ font-size:.82rem; color:#9a8a8f; }
    .required-star{ color:#b3123a; }
    .site-hidden-bar{ position:fixed; z-index:1040; top:57px; left:0; right:0; padding:6px 16px; background:#c0392b; color:#fff; text-align:center; font-size:.9rem; }
    .site-hidden-bar a{ color:#fff; text-decoration:underline; margin-left:6px; }
    body:has(.site-hidden-bar) .content-wrapper{ padding-top:34px; }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
<div class="wrapper">
  @php
    $newContacts = \App\Support\Leads::newCount('contacts');
    $newLanding = \App\Support\Leads::newCount('forms');
  @endphp
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button" aria-label="Show or hide the menu"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
    <a href="{{ url(\App\Support\AdminRole::home()) }}" aria-label="Home">
      <img src="{{ asset('assets/images/logo.png') }}" alt="Fab Aesthetics" class="fab-navbar-logo">
    </a>

    <ul class="navbar-nav ml-auto align-items-center">
      <li class="nav-item d-none d-sm-block">
        <a href="{{ url('/') }}" class="nav-link" target="_blank" rel="noopener"><i class="fas fa-external-link-alt mr-1"></i>View website</a>
      </li>
      <li class="nav-item">
        <a href="{{ url('admin/account') }}" class="nav-link" title="My account"><i class="fas fa-user-circle mr-1"></i><span class="d-none d-md-inline">{{ session('user') }}</span></a>
      </li>
      <li class="nav-item">
        <form action="{{ url('/admin/logout') }}" method="post" class="m-0">
          @csrf
          <button type="submit" class="nav-link btn btn-link"><i class="fas fa-sign-out-alt mr-1"></i><b>Logout</b></button>
        </form>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->
  @if(\App\Support\SiteSettings::siteNoindex())
    <div class="site-hidden-bar">
      <i class="fas fa-exclamation-triangle"></i> The whole website is hidden from Google.
      <a href="{{ url('admin/seo') }}">Change in SEO Dashboard</a>
    </div>
  @endif

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ url(\App\Support\AdminRole::home()) }}" class="brand-link">
      <img src="{{ asset('d5/img/brand/monogram-pink.png') }}" alt="" class="brand-image fab-brand-mark">
      <span class="brand-text">Fab Aesthetics</span>
    </a>

    <div class="sidebar">
      <nav class="mt-2" aria-label="Admin menu">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          @if(\App\Support\AdminRole::allows('admin/dashboard'))
          <li class="nav-item">
            <a href="{{ url('/admin/dashboard') }}" class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}">
              <i class="nav-icon fas fa-home"></i><p>Dashboard</p>
            </a>
          </li>

          <li class="nav-header">ENQUIRIES</li>
          <li class="nav-item">
            <a href="{{ url('/admin/contact') }}" class="nav-link {{ Request::is('admin/contact') ? 'active' : '' }}">
              <i class="nav-icon fas fa-address-card"></i>
              <p>Contact Enquiries @if($newContacts)<span class="badge fab-new-badge right" title="{{ $newContacts }} new">{{ $newContacts }}</span>@endif</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('/admin/enquiryform') }}" class="nav-link {{ Request::is('admin/enquiryform') ? 'active' : '' }}">
              <i class="nav-icon fas fa-bullhorn"></i>
              <p>Landing Page Enquiries @if($newLanding)<span class="badge fab-new-badge right" title="{{ $newLanding }} new">{{ $newLanding }}</span>@endif</p>
            </a>
          </li>
          @endif

          <li class="nav-header">MARKETING</li>
          <li class="nav-item">
            <a href="{{ url('/admin/landing-pages') }}" class="nav-link {{ Request::is('admin/landing-pages*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-rocket"></i><p>Landing pages</p>
            </a>
          </li>

          <li class="nav-header">CONTENT</li>
          <li class="nav-item">
            <a href="{{ url('/admin/service/list') }}" class="nav-link {{ Request::is('admin/service*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-spa"></i><p>Treatments</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('/admin/blog/list') }}" class="nav-link {{ Request::is('admin/blog*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-newspaper"></i><p>Blogs</p>
            </a>
          </li>
          @if(\App\Support\AdminRole::allows('admin/celebrities'))
          <li class="nav-item">
            <a href="{{ url('/admin/celebrities') }}" class="nav-link {{ Request::is('admin/celebrities*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-star"></i><p>Celebrities</p>
            </a>
          </li>
          @endif

          <li class="nav-header">SEO</li>
          <li class="nav-item">
            <a href="{{ url('/admin/seo') }}" class="nav-link {{ Request::is('admin/seo') || Request::is('admin/seo/pages*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-search"></i><p>SEO Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('/admin/seo/redirects') }}" class="nav-link {{ Request::is('admin/seo/redirects') ? 'active' : '' }}">
              <i class="nav-icon fas fa-random"></i><p>Redirects</p>
            </a>
          </li>

          <li class="nav-header">ACCOUNT</li>
          <li class="nav-item">
            <a href="{{ url('/admin/account') }}" class="nav-link {{ Request::is('admin/account') ? 'active' : '' }}">
              <i class="nav-icon fas fa-key"></i><p>Change password</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>


@yield('content')


<footer class="main-footer">
  <strong>&copy; {{ date('Y') }} <a href="{{ url('/') }}" target="_blank" rel="noopener">Fab Aesthetics</a></strong>
  <span class="text-muted"> · Admin panel</span>
</footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="{{asset('admin_assets/plugins/jquery/jquery.min.js')}}"></script>
<!-- Bootstrap -->
<script src="{{asset('admin_assets/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>



<!-- DataTables  & Plugins -->
<script src="{{asset('admin_assets/plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('admin_assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset('admin_assets/plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{asset('admin_assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
<script src="{{asset('admin_assets/plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
<script src="{{asset('admin_assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script>
<script src="{{asset('admin_assets/plugins/jszip/jszip.min.js')}}"></script>
<script src="{{asset('admin_assets/plugins/pdfmake/pdfmake.min.js')}}"></script>
<script src="{{asset('admin_assets/plugins/pdfmake/vfs_fonts.js')}}"></script>
<script src="{{asset('admin_assets/plugins/datatables-buttons/js/buttons.html5.min.js')}}"></script>
<script src="{{asset('admin_assets/plugins/datatables-buttons/js/buttons.print.min.js')}}"></script>
<script src="{{asset('admin_assets/plugins/datatables-buttons/js/buttons.colVis.min.js')}}"></script>
<script src="{{asset('admin_assets/dist/js/adminlte.js')}}"></script>
<script src="{{asset('admin_assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>


<script src="{{asset('ckeditor/ckeditor.js')}}"></script>
<script src="{{asset('ckfinder/ckfinder.js')}}"></script>

<script type="text/javascript">
    $(document).ready(function () {
        // Rich text editor: ckeditor.js already turns every <textarea class="ckeditor"> into an editor by itself.
        // (The old $('.ckeditor').ckeditor() call needed the jQuery adapter, which isn't loaded; it threw
        // "ckeditor is not a function" on every admin page and stopped DataTables below from starting.)

        // Initialise DataTables on admin list tables (search / sort / paginate)
        if ($.fn.DataTable && $('#example1').length) {
            $('#example1').DataTable({
                "responsive": true,
                "lengthChange": true,
                "autoWidth": false,
                "order": [],            // keep server order (newest first)
                "pageLength": 25,
                "columnDefs": [{ "orderable": false, "targets": 'no-sort' }],
                "language": { "emptyTable": "Nothing here yet." }
            });
        }
    });
</script>

</body>
</html>
