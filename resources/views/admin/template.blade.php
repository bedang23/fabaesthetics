<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="x-ua-compatible" content="ie=edge">

  <title>Admin | Dashboard</title>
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
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <!-- <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Contact</a>
      </li> -->
    </ul>
    <div>
      <img src="{{ asset('assets/images/logo.png') }}" alt="Fab Aesthetics" class="fab-navbar-logo">
    </div>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">

      <!-- Notifications Dropdown Menu -->
      <li class="nav-item dropdown">
        <form action="{{ url('/admin/logout') }}" method="post">
          @csrf
          <button type="submit" class="nav-link btn btn-link"><b>Logout</b></button>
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
  <aside class="main-sidebar sidebar-dark-primary elevation-5">
    <!-- Brand Logo -->
    <a href="{{url('admin/dashboard')}}" class="brand-link">
      <img src="{{asset('admin_assets/dist/img/AdminLTELogo.png')}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
           style="opacity: .8">
      <span class="brand-text font-weight-light">Admin Panel</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <!-- <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{asset('admin_assets/dist/img/user2-160x160.jpg')}}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="{{url('admin/dashboard')}}" class="d-block">Chahal Academy</a>
        </div>
      </div> -->

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="{{url('/admin/dashboard')}}" class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}">
              <i class="nav-icon fas fa-home"></i>
              <p>Home</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{url('/admin/contact')}}" class="nav-link {{ Request::is('admin/contact') ? 'active' : '' }}">
              <i class="nav-icon fas fa-address-card "></i>
              <p>
               Contact Enquiries
              </p>
            </a>
            <a href="{{url('/admin/enquiryform')}}" class="nav-link {{ Request::is('admin/enquiryform') ? 'active' : '' }}">
              <i class="nav-icon fas fa-address-card "></i>
              <p>
               Landing Page Enquiries
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{url('/admin/service/list')}}" class="nav-link {{ Request::is('admin/service/list') ? 'active' : '' }}">
              <i class="nav-icon fas fa-th-list"></i>
              <p>
               Services
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{url('/admin/blog/list')}}" class="nav-link {{ Request::is('admin/blog/list') ? 'active' : '' }}">
              <i class="nav-icon fas fa-th-list"></i>
              <p>
               Blogs
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{url('/admin/seo')}}" class="nav-link {{ Request::is('admin/seo') || Request::is('admin/seo/pages*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-search"></i>
              <p>SEO: Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{url('/admin/seo/redirects')}}" class="nav-link {{ Request::is('admin/seo/redirects') ? 'active' : '' }}">
              <i class="nav-icon fas fa-random"></i>
              <p>SEO: Redirects</p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>


@yield('content')


  <!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
  <!-- Control sidebar content goes here -->
</aside>
<!-- /.control-sidebar -->

<!-- Main Footer -->
<footer class="main-footer">
  <strong>Copyright &copy; <a href="{{url('/')}}">Fab Aesthetics</a>.</strong>
  All rights reserved.
  <div class="float-right d-none d-sm-inline-block">
    <b>Version</b> 2.0
  </div>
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
