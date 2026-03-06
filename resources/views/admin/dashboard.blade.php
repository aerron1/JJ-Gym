<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="{{asset ('jjgym.png')}}" rel="icon">
  <link href="dashboarduser/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <title>
    JJ-Gym Admin
  </title>
  <!--     Fonts and icons     -->
  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
  <!-- Nucleo Icons -->
  <link href="{{asset ('admindash/assets/css/nucleo-icons.css')}}" rel="stylesheet" />
  <link href="{{asset ('admindash/assets/css/nucleo-svg.css')}}" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <!-- Material Icons -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
  <!-- CSS Files -->
  <link id="pagestyle" href="{{asset ('admindash/assets/css/material-dashboard.css?v=3.2.0')}}" rel="stylesheet" />
</head>

<body class="g-sidenav-show  bg-gray-100">
  <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-radius-lg fixed-start ms-2  bg-white my-2" id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
      <a class="navbar-brand px-4 py-3 m-0" href="{{ url('/admin/dashboard') }}" >
        <img src="{{asset ('jjgym.png')}}" class="navbar-brand-img" width="100" height="100" alt="main_logo">
        <span class="ms-1 text-sm text-dark">{{ Auth::user()->name }}</span>
      </a>
    </div>
    <hr class="horizontal dark mt-0 mb-2">
    <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active bg-gradient-dark text-white" href="{{ url('/admin/dashboard') }}">
            <i class="material-symbols-rounded opacity-5">dashboard</i>
            <span class="nav-link-text ms-1">Dashboard</span>
          </a>
        </li>
        <li class="nav-item">
  <a class="nav-link text-dark" href="{{ url('/admin/trainer') }}">
    <i class="material-symbols-rounded opacity-5">table_view</i>
    <span class="nav-link-text ms-1">Trainer</span>
</a>

</li>

  <li class="nav-item">
 <a class="nav-link text-dark" href="{{ route('admin.members.index') }}">
    <i class="material-symbols-rounded opacity-5">receipt_long</i>
    <span class="nav-link-text ms-1">Members List</span>
</a>

</li>




        <li class="nav-item">
          <a class="nav-link text-dark" href="{{ route('admin.attendance')}}">
            <i class="material-symbols-rounded opacity-5">view_in_ar</i>
            <span class="nav-link-text ms-1">Attendance</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-dark" href="{{ route('admin.announcement') }}">
            <i class="material-symbols-rounded opacity-5">notifications</i>
            <span class="nav-link-text ms-1">Announcement</span>
          </a>
        </li>

        <!-- ✅ Logout Button -->
<li class="nav-item mt-2">
  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="nav-link text-dark border-0 bg-transparent w-100 text-start">
      <i class="material-symbols-rounded opacity-5">logout</i>
      <span class="nav-link-text ms-1">Logout</span>
    </button>
  </form>
</li>
    </div>

  </aside>
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    <!-- Navbar -->
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-3 shadow-none border-radius-xl" id="navbarBlur" data-scroll="true">
      <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Pages</a></li>
            <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Dashboard</li>
          </ol>
        </nav>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
          <div class="ms-md-auto pe-md-3 d-flex align-items-center">

          </div>
          <ul class="navbar-nav d-flex align-items-center  justify-content-end">


            <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                <div class="sidenav-toggler-inner">
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                </div>
              </a>
            </li>
            <li class="nav-item px-3 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-body p-0">
                <i class="material-symbols-rounded fixed-plugin-button-nav">settings</i>
              </a>
          </ul>
        </div>
      </div>
    </nav>
    <!-- End Navbar -->
    <div class="container-fluid py-2">
      <div class="row">
        <div class="ms-3">
          <h3 class="mb-0 h4 font-weight-bolder">Dashboard</h3>
          <p class="mb-4">
            Check the sales, value and bounce rate by country.
          </p>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-header p-2 ps-3">
              <div class="d-flex justify-content-between">
                <div>
                  <p class="text-sm mb-0 text-capitalize">Today's Money</p>
<h4 class="mb-0">₱{{ number_format($todaysMoney, 2) }}</h4>
                </div>
                <div class="icon icon-md icon-shape bg-gradient-dark shadow-dark shadow text-center border-radius-lg">
                  <i class="material-symbols-rounded opacity-10">weekend</i>
                </div>
              </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-2 ps-3">

            </div>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-header p-2 ps-3">
              <div class="d-flex justify-content-between">
                <div>
                 <p class="text-sm mb-0 text-capitalize">Total Members</p>
<h4 class="mb-0">{{ $todaysUsers }}</h4>
                </div>
                <div class="icon icon-md icon-shape bg-gradient-dark shadow-dark shadow text-center border-radius-lg">
                  <i class="material-symbols-rounded opacity-10">person</i>
                </div>
              </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-2 ps-3">

            </div>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-header p-2 ps-3">
              <div class="d-flex justify-content-between">
                <div>
                 <p class="text-sm mb-0 text-capitalize">Total Staffs</p>
                  @php
            $totalStaffs = \App\Models\User::count();
          @endphp
<h4 class="mb-0">{{ number_format($totalStaffs) }}</h4>
                </div>
                <div class="icon icon-md icon-shape bg-gradient-dark shadow-dark shadow text-center border-radius-lg">
                  <i class="material-symbols-rounded opacity-10">leaderboard</i>
                </div>
              </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-2 ps-3">

            </div>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6">
          <div class="card">
            <div class="card-header p-2 ps-3">
              <div class="d-flex justify-content-between">
                <div>
                 <p class="text-sm mb-0 text-capitalize">Total Sales</p>
<h4 class="mb-0">₱{{ number_format($totalSales, 2) }}</h4>
                </div>
                <div class="icon icon-md icon-shape bg-gradient-dark shadow-dark shadow text-center border-radius-lg">
                  <i class="material-symbols-rounded opacity-10">weekend</i>
                </div>
              </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-2 ps-3">

            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="row">
  <!-- Monthly Earnings -->
  <div class="col-lg-6 col-md-6 mt-4 mb-4">
    <div class="card">
      <div class="card-body">
        <h6 class="mb-0">Monthly Earnings</h6>
        <p class="text-sm">(Dynamic total earnings by month)</p>
        <div class="pe-2">
          <canvas id="chart-line" class="chart-canvas" height="170"></canvas>
        </div>
        <hr class="dark horizontal">
        <div class="d-flex">
          <i class="material-symbols-rounded text-sm my-auto me-1">schedule</i>
          <p class="mb-0 text-sm">Updated automatically</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Member Completed Tasks -->
  <div class="col-lg-6 col-md-6 mt-4 mb-4">
    <div class="card">
      <div class="card-body">
        <h6 class="mb-0">Member Completed Tasks</h6>
        <p class="text-sm">(Based on attendance records)</p>
        <div class="pe-2">
          <canvas id="chart-line-tasks" class="chart-canvas" height="170"></canvas>
        </div>
        <hr class="dark horizontal">
        <div class="d-flex">
          <i class="material-symbols-rounded text-sm my-auto me-1">schedule</i>
          <p class="mb-0 text-sm">Just updated</p>
        </div>
      </div>
    </div>
  </div>
</div>



      <footer class="footer py-4  ">
        <div class="container-fluid">
          <div class="row align-items-center justify-content-lg-between">
            <div class="col-lg-6 mb-lg-0 mb-4">
              <div class="copyright text-center text-sm text-muted text-lg-start">
                © <script>
                  document.write(new Date().getFullYear())
                </script>,
               JJ-Gym<i class="fa fa-heart"></i>

              </ul>
            </div>
          </div>
        </div>
      </footer>
    </div>
  </main>
  <div class="fixed-plugin">
    <a class="fixed-plugin-button text-dark position-fixed px-3 py-2">
      <i class="material-symbols-rounded py-2">settings</i>
    </a>
    <div class="card shadow-lg">
      <div class="card-header pb-0 pt-3">
        <div class="float-start">
          <h5 class="mt-3 mb-0">Material UI Configurator</h5>
          <p>See our dashboard options.</p>
        </div>
        <div class="float-end mt-4">
          <button class="btn btn-link text-dark p-0 fixed-plugin-close-button">
            <i class="material-symbols-rounded">clear</i>
          </button>
        </div>
        <!-- End Toggle Button -->
      </div>
      <hr class="horizontal dark my-1">
      <div class="card-body pt-sm-3 pt-0">
        <!-- Sidebar Backgrounds -->
        <div>
          <h6 class="mb-0">Sidebar Colors</h6>
        </div>
        <a href="javascript:void(0)" class="switch-trigger background-color">
          <div class="badge-colors my-2 text-start">
            <span class="badge filter bg-gradient-primary" data-color="primary" onclick="sidebarColor(this)"></span>
            <span class="badge filter bg-gradient-dark active" data-color="dark" onclick="sidebarColor(this)"></span>
            <span class="badge filter bg-gradient-info" data-color="info" onclick="sidebarColor(this)"></span>
            <span class="badge filter bg-gradient-success" data-color="success" onclick="sidebarColor(this)"></span>
            <span class="badge filter bg-gradient-warning" data-color="warning" onclick="sidebarColor(this)"></span>
            <span class="badge filter bg-gradient-danger" data-color="danger" onclick="sidebarColor(this)"></span>
          </div>
        </a>
        <!-- Sidenav Type -->
        <div class="mt-3">
          <h6 class="mb-0">Sidenav Type</h6>
          <p class="text-sm">Choose between different sidenav types.</p>
        </div>
        <div class="d-flex">
          <button class="btn bg-gradient-dark px-3 mb-2" data-class="bg-gradient-dark" onclick="sidebarType(this)">Dark</button>
          <button class="btn bg-gradient-dark px-3 mb-2 ms-2" data-class="bg-transparent" onclick="sidebarType(this)">Transparent</button>
          <button class="btn bg-gradient-dark px-3 mb-2  active ms-2" data-class="bg-white" onclick="sidebarType(this)">White</button>
        </div>
        <p class="text-sm d-xl-none d-block mt-2">You can change the sidenav type just on desktop view.</p>
        <!-- Navbar Fixed -->
        <div class="mt-3 d-flex">
          <h6 class="mb-0">Navbar Fixed</h6>
          <div class="form-check form-switch ps-0 ms-auto my-auto">
            <input class="form-check-input mt-1 ms-auto" type="checkbox" id="navbarFixed" onclick="navbarFixed(this)">
          </div>
        </div>
        <hr class="horizontal dark my-3">
        <div class="mt-2 d-flex">
          <h6 class="mb-0">Light / Dark</h6>
          <div class="form-check form-switch ps-0 ms-auto my-auto">
            <input class="form-check-input mt-1 ms-auto" type="checkbox" id="dark-version" onclick="darkMode(this)">
          </div>
        </div>
        <hr class="horizontal dark my-sm-4">

        <div class="w-100 text-center">

        </div>
      </div>
    </div>
  </div>
  <!--   Core JS Files   -->
<!-- Core JS Files -->
<script src="{{asset ('admindash/assets/js/core/popper.min.js')}}"></script>
<script src="{{asset ('admindash/assets/js/core/bootstrap.min.js')}}"></script>
<script src="{{asset ('admindash/assets/js/plugins/perfect-scrollbar.min.js')}}"></script>
<script src="{{asset ('admindash/assets/js/plugins/smooth-scrollbar.min.js')}}"></script>
<script src="{{asset ('admindash/assets/js/plugins/chartjs.min.js')}}"></script>

<script>
  // Get dynamic data from Laravel
  const monthLabels = @json($labels);
  const monthlyEarnings = @json($monthlyEarnings);
  const memberTasks = @json($memberTasks);

  /* ===============================
     Monthly Earnings Chart
  ================================*/
  const ctxEarnings = document.getElementById("chart-line").getContext("2d");

  new Chart(ctxEarnings, {
    type: "line",
    data: {
      labels: monthLabels, // ✅ Dynamic from database
      datasets: [{
        label: "Monthly Earnings",
        tension: 0.3,
        borderWidth: 3,
        pointRadius: 4,
        pointBackgroundColor: "#43A047",
        pointBorderColor: "transparent",
        borderColor: "#43A047",
        backgroundColor: "rgba(67, 160, 71, 0.1)",
        fill: true,
        data: monthlyEarnings,
      }],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            title: function(context) {
              return monthLabels[context[0].dataIndex];
            }
          }
        }
      },
      interaction: {
        intersect: false,
        mode: 'index',
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: {
            drawBorder: false,
            color: '#e5e5e5',
            borderDash: [4, 4],
          },
          ticks: {
            color: '#737373',
            padding: 10,
            font: {
              size: 12,
              lineHeight: 2
            },
          }
        },
        x: {
          grid: {
            drawBorder: false,
            display: false
          },
          ticks: {
            color: '#737373',
            padding: 10,
            font: {
              size: 12,
              lineHeight: 2
            },
          }
        },
      },
    },
  });
</script>
<script>
  /* ===============================
     Member Completed Tasks Chart
  ================================*/
  const ctxTasks = document.getElementById("chart-line-tasks").getContext("2d");

  new Chart(ctxTasks, {
    type: "line",
    data: {
      labels: monthLabels, // ✅ dynamically matched to monthly earnings
      datasets: [{
        label: "Member Completed Tasks",
        tension: 0.3,
        borderWidth: 3,
        pointRadius: 4,
        pointBackgroundColor: "#1E88E5",
        pointBorderColor: "transparent",
        borderColor: "#1E88E5",
        backgroundColor: "rgba(30, 136, 229, 0.1)",
        fill: true,
        data: memberTasks, // ✅ dynamic data from controller
      }],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            title: function(context) {
              return monthLabels[context[0].dataIndex];
            }
          }
        }
      },
      interaction: {
        intersect: false,
        mode: 'index',
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: {
            drawBorder: false,
            color: '#e5e5e5',
            borderDash: [4, 4],
          },
          ticks: {
            color: '#737373',
            padding: 10,
            font: {
              size: 12,
              lineHeight: 2
            },
          }
        },
        x: {
          grid: {
            drawBorder: false,
            display: false
          },
          ticks: {
            color: '#737373',
            padding: 10,
            font: {
              size: 12,
              lineHeight: 2
            },
          }
        },
      },
    },
  });
</script>

<!-- Github buttons -->
<script async defer src="https://buttons.github.io/buttons.js"></script>

<!-- Control Center for Material Dashboard -->
<script src="{{asset ('admindash/assets/js/material-dashboard.min.js?v=3.2.0')}}"></script>

</body>

</html>
