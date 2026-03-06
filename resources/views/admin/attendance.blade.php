<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="{{asset ('jjgym.png')}}" rel="icon">
  <link href="dashboarduser/assets/img/apple-touch-icon.png" rel="apple-touch-icon">
  <title>JJ-Gym Attendance</title>

  <!-- Fonts & Icons -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
  <link rel="stylesheet" href="{{ asset('admindash/assets/css/nucleo-icons.css') }}" />
  <link rel="stylesheet" href="{{ asset('admindash/assets/css/nucleo-svg.css') }}" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
  <link id="pagestyle" href="{{ asset('admindash/assets/css/material-dashboard.css?v=3.2.0') }}" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />

  <style>
    #attendanceCalendar {
      max-width: 100%;
      background: #fff;
      border-radius: 10px;
      padding: 10px;
    }

    .fc-toolbar-title {
      font-weight: bold;
      color: #000;
    }

    .fc-event {
      font-size: 0.9rem;
      border-radius: 5px;
      padding: 6px;
      line-height: 1.3;
      white-space: normal;
      background-color: #0d6efd !important;
      color: #fff !important;
      border: none !important;
    }

    .table td,
    .table th {
      vertical-align: middle;
    }

    /* ===== SIDE MODAL FIX ===== */
    .side-modal {
      position: fixed;
      top: 0;
      right: 0;
      height: 100vh;
      width: calc(100% - 270px); /* Space beside sidebar */
      background: rgba(0, 0, 0, 0.45);
      display: none;
      justify-content: flex-end;
      z-index: 1055;
    }

    .side-modal.show {
      display: flex;
    }

    .side-modal-content {
      width: 85%;
      max-width: 1100px;
      height: 100%;
      background: #fff;
      border-left: 4px solid #000;
      border-radius: 10px 0 0 10px;
      overflow-y: auto;
      box-shadow: -3px 0 10px rgba(0, 0, 0, 0.2);
      animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
      from {
        transform: translateX(100%);
      }

      to {
        transform: translateX(0);
      }
    }

    .side-modal-header {
      background: #212529;
      color: white;
      padding: 15px;
      border-top-left-radius: 10px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    #sideModalTitle {
      color: white;
      font-weight: 600;
    }

    .side-modal-body {
      padding: 20px;
    }

    .close-btn {
      background: transparent;
      border: none;
      color: white;
      font-size: 22px;
      cursor: pointer;
    }

    .close-btn:hover {
      color: #dc3545;
    }
  </style>
</head>

<body class="g-sidenav-show bg-gray-100">
  <!-- Sidebar -->
  <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-radius-lg fixed-start ms-2  bg-white my-2" id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
      <a class="navbar-brand px-4 py-3 m-0" href="{{ url('/admin/dashboard') }}" >
        <img src="{{asset ('jjgym.png')}}" class="navbar-brand-img" width="100" height="100" alt="main_logo">
        <span class="ms-1 text-sm text-dark">{{ Auth::user()->name }}</span>
      </a>
    </div>
    <hr class="horizontal dark mt-0 mb-2">
    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link text-dark" href="{{ url('/admin/dashboard') }}"><i class="material-symbols-rounded opacity-5">dashboard</i><span class="nav-link-text ms-1">Dashboard</span></a></li>
        <li class="nav-item"><a class="nav-link text-dark" href="{{ url('/admin/trainer') }}"><i class="material-symbols-rounded opacity-5">table_view</i><span class="nav-link-text ms-1">Trainer</span></a></li>
        <li class="nav-item"><a class="nav-link text-dark" href="{{ route('admin.members.index') }}"><i class="material-symbols-rounded opacity-5">receipt_long</i><span class="nav-link-text ms-1">Members List</span></a></li>
        <li class="nav-item"><a class="nav-link active bg-gradient-dark text-white" href="{{ route('admin.attendance') }}"><i class="material-symbols-rounded opacity-5">view_in_ar</i><span class="nav-link-text ms-1">Attendance</span></a></li>
        <li class="nav-item"><a class="nav-link text-dark" href="{{ route('admin.announcement') }}"><i class="material-symbols-rounded opacity-5">notifications</i><span class="nav-link-text ms-1">Announcement</span></a></li>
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
    </ul>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-3 shadow-none border-radius-xl">
      <div class="container-fluid py-1 px-3">
        <h6 class="font-weight-bolder mb-0">Attendance</h6>
      </div>
    </nav>

    <div class="container-fluid py-4">
      <div class="row mb-4">
        <div class="col-lg-12 d-flex justify-content-between align-items-center">
          <h2 class="fw-bold">Member Attendance Records</h2>
        </div>
      </div>

      <div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped align-items-center mb-0">
        <thead>
          <tr>
            <th>Member Name</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @php
            // ✅ Group attendance by member to avoid duplicates
            $uniqueMembers = $attendances->groupBy('member_id');
          @endphp

          @forelse($uniqueMembers as $memberId => $records)
            @php
              $member = $records->first()->member;
              $events = $member->attendances->map(fn($a) => [
                'title' =>
                  '<div style="font-weight:600;">Check-In:</div> ' .
                  ($a->check_in_time ? \Carbon\Carbon::parse($a->check_in_time)->format('h:i A') : '-') . '<br>' .
                  '<div style="font-weight:600;">Check-Out:</div> ' .
                  ($a->check_out_time ? \Carbon\Carbon::parse($a->check_out_time)->format('h:i A') : '-') . '<br>' .
                  ($a->trainer ? '<div style="font-weight:600;">Trainer:</div> ' . e($a->trainer->name) : ''),
                'start' => $a->check_in_time ? \Carbon\Carbon::parse($a->check_in_time)->format('Y-m-d') : null,
                'color' => '#0d6efd'
              ]);
            @endphp

            <tr>
              <td>{{ $member->name ?? 'N/A' }}</td>
              <td>
                <button class="btn btn-sm btn-dark view-calendar-btn"
                  data-member="{{ $member->name }}"
                  data-events="{{ json_encode($events) }}">
                  <i class="fas fa-calendar"></i> View
                </button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="2" class="text-center text-muted py-3">No attendance records yet.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

  </main>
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
  <script src="{{asset ('admindash/assets/js/core/popper.min.js')}}"></script>
  <script src="{{asset ('admindash/assets/js/core/bootstrap.min.js')}}"></script>
  <script src="{{asset ('admindash/assets/js/plugins/perfect-scrollbar.min.js')}}"></script>
  <script src="{{asset ('admindash/assets/js/plugins/smooth-scrollbar.min.js')}}"></script>
  <script src="{{asset ('admindash/assets/js/plugins/chartjs.min.js')}}"></script>
  <script>
    var ctx = document.getElementById("chart-bars").getContext("2d");

    new Chart(ctx, {
      type: "bar",
      data: {
        labels: ["M", "T", "W", "T", "F", "S", "S"],
        datasets: [{
          label: "Views",
          tension: 0.4,
          borderWidth: 0,
          borderRadius: 4,
          borderSkipped: false,
          backgroundColor: "#43A047",
          data: [50, 45, 22, 28, 50, 60, 76],
          barThickness: 'flex'
        }, ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false,
          }
        },
        interaction: {
          intersect: false,
          mode: 'index',
        },
        scales: {
          y: {
            grid: {
              drawBorder: false,
              display: true,
              drawOnChartArea: true,
              drawTicks: false,
              borderDash: [5, 5],
              color: '#e5e5e5'
            },
            ticks: {
              suggestedMin: 0,
              suggestedMax: 500,
              beginAtZero: true,
              padding: 10,
              font: {
                size: 14,
                lineHeight: 2
              },
              color: "#737373"
            },
          },
          x: {
            grid: {
              drawBorder: false,
              display: false,
              drawOnChartArea: false,
              drawTicks: false,
              borderDash: [5, 5]
            },
            ticks: {
              display: true,
              color: '#737373',
              padding: 10,
              font: {
                size: 14,
                lineHeight: 2
              },
            }
          },
        },
      },
    });


    var ctx2 = document.getElementById("chart-line").getContext("2d");

    new Chart(ctx2, {
      type: "line",
      data: {
        labels: ["J", "F", "M", "A", "M", "J", "J", "A", "S", "O", "N", "D"],
        datasets: [{
          label: "Sales",
          tension: 0,
          borderWidth: 2,
          pointRadius: 3,
          pointBackgroundColor: "#43A047",
          pointBorderColor: "transparent",
          borderColor: "#43A047",
          backgroundColor: "transparent",
          fill: true,
          data: [120, 230, 130, 440, 250, 360, 270, 180, 90, 300, 310, 220],
          maxBarThickness: 6

        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false,
          },
          tooltip: {
            callbacks: {
              title: function(context) {
                const fullMonths = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
                return fullMonths[context[0].dataIndex];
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
            grid: {
              drawBorder: false,
              display: true,
              drawOnChartArea: true,
              drawTicks: false,
              borderDash: [4, 4],
              color: '#e5e5e5'
            },
            ticks: {
              display: true,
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
              display: false,
              drawOnChartArea: false,
              drawTicks: false,
              borderDash: [5, 5]
            },
            ticks: {
              display: true,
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

    var ctx3 = document.getElementById("chart-line-tasks").getContext("2d");

    new Chart(ctx3, {
      type: "line",
      data: {
        labels: ["Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
        datasets: [{
          label: "Tasks",
          tension: 0,
          borderWidth: 2,
          pointRadius: 3,
          pointBackgroundColor: "#43A047",
          pointBorderColor: "transparent",
          borderColor: "#43A047",
          backgroundColor: "transparent",
          fill: true,
          data: [50, 40, 300, 220, 500, 250, 400, 230, 500],
          maxBarThickness: 6

        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false,
          }
        },
        interaction: {
          intersect: false,
          mode: 'index',
        },
        scales: {
          y: {
            grid: {
              drawBorder: false,
              display: true,
              drawOnChartArea: true,
              drawTicks: false,
              borderDash: [4, 4],
              color: '#e5e5e5'
            },
            ticks: {
              display: true,
              padding: 10,
              color: '#737373',
              font: {
                size: 14,
                lineHeight: 2
              },
            }
          },
          x: {
            grid: {
              drawBorder: false,
              display: false,
              drawOnChartArea: false,
              drawTicks: false,
              borderDash: [4, 4]
            },
            ticks: {
              display: true,
              color: '#737373',
              padding: 10,
              font: {
                size: 14,
                lineHeight: 2
              },
            }
          },
        },
      },
    });
  </script>
  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      var options = {
        damping: '0.5'
      }
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
  </script>
  <!-- Github buttons -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="{{asset ('admindash/assets/js/material-dashboard.min.js?v=3.2.0')}}"></script>
</body>
  <!-- Side Modal -->
  <div class="side-modal" id="sideModal">
    <div class="side-modal-content">
      <div class="side-modal-header">
        <h5 id="sideModalTitle" class="m-0">Attendance Calendar</h5>
        <button class="close-btn" id="closeModal">&times;</button>
      </div>
      <div class="side-modal-body">
        <div id="attendanceCalendar"></div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="{{ asset('admindash/assets/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('admindash/assets/js/core/bootstrap.min.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

  <script>
    let calendar;
    document.addEventListener('DOMContentLoaded', () => {
      const sideModal = document.getElementById('sideModal');
      const calendarEl = document.getElementById('attendanceCalendar');
      const closeBtn = document.getElementById('closeModal');

      document.querySelectorAll('.view-calendar-btn').forEach(btn => {
        btn.addEventListener('click', () => {
          const memberName = btn.getAttribute('data-member');
          const events = JSON.parse(btn.getAttribute('data-events')) || [];
          const titleEl = document.getElementById('sideModalTitle');
          titleEl.textContent = 'Attendance Calendar - ' + memberName;
          titleEl.style.color = '#fff';

          if (calendar) calendar.destroy();

          setTimeout(() => {
            calendar = new FullCalendar.Calendar(calendarEl, {
              initialView: 'dayGridMonth',
              height: 750,
              headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: ''
              },
              eventContent: function(arg) {
                const div = document.createElement('div');
                div.innerHTML = arg.event.title;
                return { domNodes: [div] };
              },
              events: events.filter(e => e.start)
            });
            calendar.render();
          }, 150);

          sideModal.classList.add('show');
        });
      });

      closeBtn.addEventListener('click', () => {
        sideModal.classList.remove('show');
      });

      sideModal.addEventListener('click', e => {
        if (e.target === sideModal) {
          sideModal.classList.remove('show');
        }
      });
    });
  </script>
</body>

</html>
