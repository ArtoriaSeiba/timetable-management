<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard</title>

  <link rel="stylesheet" href="{{ asset('admin/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('admin/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('admin/dist/css/adminlte.min.css') }}">

  <style>
    /* Typography & Background */
    body {
      font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
      background-color: #fdf2f8; /* Soft pink background */
    }

    /* Modern Navbar */
    .main-header {
      border-bottom: none !important;
      box-shadow: 0 4px 12px rgba(236, 72, 153, 0.05);
      background: #ffffff;
    }
    .navbar-nav .nav-link {
      color: #701a75 !important; /* Deep plum/pink */
      font-weight: 500;
      transition: color 0.3s ease;
    }
    .navbar-nav .nav-link:hover {
      color: #ec4899 !important; /* Vibrant pink */
    }

    /* Elegant Sidebar (Deep Berry/Pink Gradient) */
    .main-sidebar {
      background: linear-gradient(180deg, #831843 0%, #4c0519 100%) !important;
      box-shadow: 4px 0 15px rgba(131, 24, 67, 0.15) !important;
    }
    .brand-link {
      border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
      padding: 1.25rem 0.5rem;
    }
    .brand-text {
      font-weight: 700;
      letter-spacing: 1px;
      color: #fbcfe8; /* Light pastel pink */
      text-transform: uppercase;
      font-size: 1.1rem;
    }

    /* Soft Menu Pills with Hover Effects */
    .nav-sidebar .nav-item {
      margin-bottom: 6px;
    }
    .nav-pills .nav-link {
      border-radius: 10px !important;
      color: #fce7f3 !important; /* Very light pink text */
      padding: 12px 15px;
      transition: all 0.3s ease;
    }
    .nav-pills .nav-link:hover:not(.active) {
      background-color: rgba(244, 114, 182, 0.15) !important; /* Soft translucent pink */
      color: #ffffff !important;
      transform: translateX(4px);
    }
    
    /* Vibrant Active State */
    .nav-pills .nav-link.active {
      background: linear-gradient(135deg, #f43f5e 0%, #ec4899 100%) !important; /* Rose to Pink gradient */
      color: #ffffff !important;
      box-shadow: 0 4px 12px rgba(236, 72, 153, 0.3);
      font-weight: 600;
      border: none;
    }

    /* Content Area Styling */
    .content-wrapper {
      background-color: #fdf2f8 !important; /* Matches body soft pink */
      border-top-left-radius: 24px;
      box-shadow: inset 0 4px 10px rgba(0, 0, 0, 0.02);
      padding: 2rem !important;
    }

    /* Minimalist Footer */
    .main-footer {
      background-color: #ffffff;
      border-top: 1px solid #fbcfe8;
      color: #db2777;
      font-size: 0.85rem;
      padding: 1rem;
      letter-spacing: 0.5px;
    }
    .main-footer strong {
      color: #be185d;
      font-weight: 600;
    }
  </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Home</a>
      </li>
    </ul>
  </nav>

  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link text-center">
      <span class="brand-text">Ipan's System</span>
    </a>

    <div class="sidebar">
      <nav class="mt-4">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

          <li class="nav-item">
            <a href="{{ url('/home') }}" class="nav-link active">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>


          <li class="nav-item menu-open">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                Forms
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('students.index') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>List of Students</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('subjects.index') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>List of Subjects</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('halls.index') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>List of Halls</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('timetables.index') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>List of Timetables</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link text-danger"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
              @csrf
            </form>
          </li>

        </ul>
      </nav>
    </div>
  </aside>


  <div class="content-wrapper p-3">
    <div class="container">@yield('content')</div>
  </div>

  <footer class="main-footer text-center">
    <strong>Copyright &copy; 2026</strong>
  </footer>

</div>

<script src="{{ asset('admin/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('admin/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('admin/dist/js/adminlte.min.js') }}"></script>

</body>
</html>