<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>JJ-Gym</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="{{asset ('jjgym.png')}}" rel="icon">
  <link href="dashboarduser/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="dashboarduser/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="dashboarduser/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="dashboarduser/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="dashboarduser/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="dashboarduser/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="dashboarduser/assets/css/main.css" rel="stylesheet">


</head>

<body class="index-page">

  <header id="header" class="header dark-background d-flex flex-column justify-content-between">
    <i class="header-toggle d-xl-none bi bi-list"></i>

    <div class="header-top">
      <div class="profile-img">
        <img src="{{asset('jjgym.png')}}" alt="" class="img-fluid" style="background-color: white">
      </div>

      {{-- <a href="index.html" class="logo d-flex align-items-center justify-content-center"> --}}
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.webp" alt=""> -->
        <h3 class="sitename" style="text-align:center">{{ Auth::user()->name }}</h3>

      </a>

    </div>

    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="#dashboard" class="active"><i class="bi bi-house navicon"></i>Dashboard</a></li>
         <li class="dropdown"><a href="#"><i class="bi bi-person navicon"></i> <span>Manage Members</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
          <ul>
            <li><a href="#list-members">List All Members</a></li>

            <li><a href="#entry-form">Member Entry Form</a></li>
            <li><a href="#edit-members">Edit Member</a></li>

          </ul>
        </li>

        {{-- <li><a href="#gym-equipment"><i class="bi bi-menu-button navicon"></i> Gym Equipments</a></li> --}}
         <li><a href="#trainer"><i class="bi bi-menu-button navicon"></i> Trainers</a></li>
        <li><a href="#member-status"><i class="bi bi-file-earmark-text navicon"></i> Member Status</a></li>
        <li><a href="#payment"><i class="bi bi-cash-stack navicon"></i> Payment</a></li>

        <li><a href="#attendance"><i class="bi bi-hdd-stack navicon"></i> Manage Attendance</a></li>

    <li>
  <form method="POST" action="{{ route('logout') }}" class="d-inline w-100">
    @csrf
    <button type="submit"
            class="w-100 text-start d-flex align-items-center border-0 bg-transparent nav-link"
            style="text-decoration: none; color: inherit; padding: 10px 15px;">
      <i class="bi bi-box-arrow-right navicon me-2"></i>
      <span>Logout</span>
    </button>
  </form>
</li>



      </ul>
    </nav>


  </header>

  <main class="main">

    <!-- Dashboard Section -->
<section id="dashboard" class="hero section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row align-items-center mb-5">
      <div class="col-lg-6 order-2 order-lg-1">
        <div class="hero-content">
          <h1 data-aos="fade-up" data-aos-delay="200">
            Welcome, <span class="accent-text">{{ Auth::user()->name }}</span>!
          </h1>
          <p class="hero-description" data-aos="fade-up" data-aos-delay="300">
            Manage your gym activities, monitor member progress, and stay updated with announcements below.
          </p>
        </div>
      </div>

      <div class="col-lg-6 order-1 order-lg-2 text-center">
        <div class="hero-image" data-aos="fade-up" data-aos-delay="300">
          {{-- <img src="{{ asset('dashboarduser/assets/img/profile/profile-square-13.webp') }}" alt="Dashboard Image" class="img-fluid rounded-circle shadow"> --}}
        </div>
      </div>
    </div>

    <!-- Gym Summary Cards -->
    <div class="row text-center mb-5">
      <div class="col-md-4 mb-3">
        <div class="card shadow p-4">
          <i class="bi bi-people display-5 text-primary mb-3"></i>
          <h4 style="color:rgb(77, 72, 72)">Registered Members</h4>
          <h2 class="fw-bold" style="color:black">{{ $members->count() }}</h2>
        </div>
      </div>

      <div class="col-md-4 mb-3">
        <div class="card shadow p-4">
          <i class="bi bi-cash-coin display-5 text-success mb-3"></i>
          <h4 style="color:rgb(77, 72, 72)">Total Earnings</h4>
          @php
             $totalEarnings = $members->where('payment_status', 'Accepted')->sum('total_amount');
          @endphp
          <h2 class="fw-bold" style="color:black">₱{{ number_format($totalEarnings, 2) }}</h2>
        </div>
      </div>

      <div class="col-md-4 mb-3">
        <div class="card shadow p-4">
          <i class="bi bi-person-check display-5 text-warning mb-3"></i>
          <h4 style="color:rgb(77, 72, 72)">Total Staffs</h4>
          @php
            $totalStaffs = \App\Models\User::count();
          @endphp
          <h2 class="fw-bold" style="color:black">{{ $totalStaffs }}</h2>
        </div>
      </div>
    </div>

    <!-- Announcements Table -->
    <div class="card shadow p-4">
      <h2 class="text-center mb-4" style="color: black;">Latest Announcements</h2>
      <p class="text-center text-muted mb-3">Stay updated with the latest news and announcements from your gym admin.</p>

      <!-- Placeholder table (Admin control to be added later) -->
      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-center">
          <thead class="table-dark">
            <tr>
              <th>Title</th>
              <th>Description</th>
              <th>Date Posted</th>
            </tr>
          </thead>
          <tbody>
  @forelse(\App\Models\Announcement::latest()->get() as $announcement)
  <tr>
    <td>{{ $announcement->title }}</td>
    <td>{{ $announcement->description }}</td>
    <td>{{ $announcement->created_at->format('F d, Y') }}</td>
  </tr>
  @empty
  <tr>
    <td colspan="3" class="text-muted">No announcements available.</td>
  </tr>
  @endforelse
</tbody>

        </table>
      </div>
    </div>

  </div>
</section>
<!-- /Dashboard Section -->


   <!-- List all members Section -->
<section id="list-members" class="hero section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="card shadow p-4 mb-4" > <!-- Card wrapper -->
      <h2 class="mb-4" style="color: black; text-align: center">All Members</h2>

      @if($members->isEmpty())
          <p>No members found.</p>
      @else
      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead class="table-light">
            <tr>
              <th>Name</th>
              <th>Gender</th>
              <th>Registration Date</th>
              <th>Contact Number</th>
              <th>Address</th>
              <th>Plan (Months)</th>
              <th>Service</th>
              <th>Total Amount (Pesos)</th>
            </tr>
          </thead>
          <tbody>
            @foreach($members as $member)
            <tr>
              <td>{{ $member->name }}</td>
              <td>{{ $member->gender }}</td>
              <td>{{ \Carbon\Carbon::parse($member->registration_date)->format('F d, Y') }}</td>
              <td>{{ $member->contact_number }}</td>
              <td>{{ $member->address }}</td>
              <td>{{ $member->plan }}</td>
              <td>{{ $member->service }}</td>
              <td>{{ number_format($member->total_amount, 2) }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @endif
    </div>
  </div>
</section>

<!-- List all members Section -->

   <!-- Member Entry form Section -->
<section id="entry-form" class="hero section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="card shadow p-4 mb-4"> <!-- Card wrapper -->
      <h2 class="mb-4" style="color: black; text-align: center">Member Entry Form</h2>

      @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <form action="{{ route('members.store') }}" method="POST">
          @csrf
          <div class="mb-3">
              <label>Name</label>
              <input type="text" name="name" class="form-control" required>
          </div>

          <div class="mb-3">
              <label>Gender</label>
              <select name="gender" class="form-control" required>
                  <option value="">--Select--</option>
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
              </select>
          </div>

          <div class="mb-3">
              <label>Date of Registration</label>
              <input type="date" name="registration_date" class="form-control" required>
          </div>

          <div class="mb-3">
              <label>Contact Number</label>
              <input type="text" name="contact_number" class="form-control" required>
          </div>

          <div class="mb-3">
              <label>Address</label>
              <textarea name="address" class="form-control" required></textarea>
          </div>

          <div class="mb-3">
              <label>Plan</label>
              <select name="plan" id="plan" class="form-control" required>
                  <option value="">--Select--</option>
                  <option value="1" data-months="1">1 Month</option>
                  <option value="3" data-months="3">3 Months</option>
                  <option value="6" data-months="6">6 Months</option>
              </select>
          </div>

          <div class="mb-3">
              <label>Service</label>
              <select name="service" id="service" class="form-control" required>
                  <option value="">--Select--</option>
                  <option value="Fitness" data-price="200">Fitness - 200 Pesos Monthly</option>
                  <option value="Cardio" data-price="250">Cardio - 250 Pesos Monthly</option>
              </select>
          </div>

          <div class="mb-3">
              <label>Total Amount</label>
              <input type="text" name="total_amount" id="total_amount" class="form-control" readonly>
          </div>

          <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>
</section>

<!-- Member Entry form Section -->

   <!-- Edit Members Section -->
    <section id="edit-members" class="hero section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="card shadow p-4 mb-4">
          <h2 class="mb-4" style="color: black; text-align: center">Edit Members</h2>
          @if($members->isEmpty())
            <p>No members found.</p>
          @else
            <div class="table-responsive mb-4">
              <table class="table table-bordered table-striped">
                <thead class="table-light">
                  <tr>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Registration Date</th>
                    <th>Contact Number</th>
                    <th>Address</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($members as $member)
                    <tr>
                      <td>{{ $member->name }}</td>
                      <td>{{ $member->gender }}</td>
                      <td>{{ \Carbon\Carbon::parse($member->registration_date)->format('F d, Y') }}</td>
                      <td>{{ $member->contact_number }}</td>
                      <td>{{ $member->address }}</td>
                      <td>
                        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editMemberModal{{ $member->id }}">
                          Edit
                        </button>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>
    </section>

  </main>

  <!-- ================= MODALS OUTSIDE ALL SECTIONS ================= -->
@foreach($members as $member)
<div class="modal fade" id="editMemberModal{{ $member->id }}" tabindex="-1" aria-labelledby="editMemberLabel{{ $member->id }}" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editMemberLabel{{ $member->id }}">Edit Member: {{ $member->name }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="{{ route('members.update', $member->id) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $member->name }}" required>
          </div>

          <div class="mb-3">
            <label>Gender</label>
            <select name="gender" class="form-control" required>
              <option value="Male" {{ $member->gender == 'Male' ? 'selected' : '' }}>Male</option>
              <option value="Female" {{ $member->gender == 'Female' ? 'selected' : '' }}>Female</option>
            </select>
          </div>

          <div class="mb-3">
            <label>Registration Date</label>
            <input type="date" name="registration_date" class="form-control" value="{{ $member->registration_date }}" required>
          </div>

          <div class="mb-3">
            <label>Contact Number</label>
            <input type="text" name="contact_number" class="form-control" value="{{ $member->contact_number }}" required>
          </div>

          <div class="mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control" required>{{ $member->address }}</textarea>
          </div>

          <div class="mb-3">
            <label>Plan (Months)</label>
            <select name="plan" class="form-control edit-plan" data-member-id="{{ $member->id }}" required>
              <option value="1" {{ $member->plan == 1 ? 'selected' : '' }}>1 Month</option>
              <option value="3" {{ $member->plan == 3 ? 'selected' : '' }}>3 Months</option>
              <option value="6" {{ $member->plan == 6 ? 'selected' : '' }}>6 Months</option>
            </select>
          </div>

          <div class="mb-3">
            <label>Service</label>
            <select name="service" class="form-control edit-service" data-member-id="{{ $member->id }}" required>
              <option value="Fitness" {{ $member->service == 'Fitness' ? 'selected' : '' }}>Fitness - 200 Pesos Monthly</option>
              <option value="Cardio" {{ $member->service == 'Cardio' ? 'selected' : '' }}>Cardio - 250 Pesos Monthly</option>
            </select>
          </div>

          <div class="mb-3">
            <label>Total Amount</label>
            <input type="text" name="total_amount" class="form-control edit-total-amount" id="edit-total-amount-{{ $member->id }}" value="{{ $member->total_amount }}" readonly>
          </div>

          <button type="submit" class="btn btn-primary">Update Member</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endforeach

<!-- ===================== SCRIPT TO AUTO-CALCULATE TOTAL ===================== -->
<script>
@foreach($members as $member)
(function() {
  const planSelect = document.querySelector('#editMemberModal{{ $member->id }} select[name="plan"]');
  const serviceSelect = document.querySelector('#editMemberModal{{ $member->id }} select[name="service"]');
  const totalInput = document.querySelector('#edit-total-amount-{{ $member->id }}');

  function updateTotal() {
    const months = parseInt(planSelect.value) || 0;
    let price = 0;
    if(serviceSelect.value === 'Fitness') price = 200;
    if(serviceSelect.value === 'Cardio') price = 250;
    totalInput.value = months * price;
  }

  planSelect.addEventListener('change', updateTotal);
  serviceSelect.addEventListener('change', updateTotal);
})();
@endforeach
</script>

  <!-- =============================================================== -->
<!-- edit member Section -->

 {{-- <!-- Gym Equipment Section -->
<section id="gym-equipment" class="about section" style="margin-left: 270px; padding: 60px 20px;">
  <div class="container-fluid" data-aos="fade-up" data-aos-delay="100">
    <div class="card shadow p-4 mb-4" style="max-width: 95%; margin: auto;">
      <h2 class="mb-4 text-center" style="color: black">Gym Equipment</h2>
      <p class="text-center text-muted">
        Below is a list of gym equipment available for use. Equipment details will be dynamically managed by the admin soon.
      </p>

      <div class="table-responsive mt-4">
        <table class="table table-bordered table-striped align-middle text-center">
          <thead class="table-dark">
            <tr>
              <th>Equipment</th>
              <th>Description</th>
              <th>Quantity</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Treadmill</td>
              <td>Used for running and cardio exercises.</td>
              <td>5</td>
              <td><span class="badge bg-success">Available</span></td>
            </tr>
            <tr>
              <td>Dumbbells</td>
              <td>Variety of weights for strength training.</td>
              <td>20</td>
              <td><span class="badge bg-success">Available</span></td>
            </tr>
            <tr>
              <td>Stationary Bike</td>
              <td>Cardio equipment for endurance and leg workouts.</td>
              <td>3</td>
              <td><span class="badge bg-warning text-dark">Limited</span></td>
            </tr>
            <tr>
              <td>Bench Press</td>
              <td>Used for chest and upper body strength exercises.</td>
              <td>2</td>
              <td><span class="badge bg-danger">Not Available</span></td>
            </tr>
            <tr>
              <td>Rowing Machine</td>
              <td>Full-body workout equipment for cardio and strength.</td>
              <td>4</td>
              <td><span class="badge bg-success">Available</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
<!-- /Gym Equipment Section --> --}}

<!-- ===================== TRAINERS SECTION ===================== -->
<section id="trainer" class="section" style="padding: 60px 20px; display: flex; justify-content: center;">
  <div class="container" data-aos="fade-up" data-aos-delay="100" style="max-width: 95%; margin-left: 270px;">
    <div class="card shadow p-4 mb-4" style="width: 100%; background: #fff; border-radius: 15px;">
      <h2 class="text-center mb-4" style="color: black;">Trainers</h2>
      <p class="text-center text-muted mb-4">
        Meet our professional trainers and view their current availability.
      </p>

      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-center">
          <thead class="table-dark">
            <tr>
              <th>Photo</th>
              <th>Name</th>
              <th>Specialization</th>
              <th>Contact</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @forelse($trainers as $trainer)
              <tr>
                <td>
                  <!-- View Profile Button -->
                  <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#trainerModal{{ $trainer->id }}">
                    View Profile
                  </button>

                  <!-- Modal -->
                  <div class="modal fade" id="trainerModal{{ $trainer->id }}" tabindex="-1" aria-labelledby="trainerModalLabel{{ $trainer->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="trainerModalLabel{{ $trainer->id }}">{{ $trainer->name }}'s Profile</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center">
                          @if($trainer->image)
                            <img src="{{ asset('storage/trainers/' . $trainer->image) }}" alt="{{ $trainer->name }}" class="img-fluid rounded">
                          @else
                            <img src="{{ asset('default-trainer.png') }}" alt="Default" class="img-fluid rounded">
                          @endif
                          <p class="mt-3"><strong>Name:</strong> {{ $trainer->name }}</p>
                          <p><strong>Age:</strong> {{ $trainer->age }}</p>
                         <p><strong>Contact:</strong> {{ $trainer->contact_number ?? 'N/A' }}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </td>
                <td>{{ $trainer->name }}</td>
                <td>{{ $trainer->specialization }}</td>
                <td>{{ $trainer->contact_number ?? 'N/A' }}</td>
                <td>
                  @if($trainer->isCheckedIn)
                    <span class="badge bg-danger">Busy</span>
                  @else
                    <span class="badge bg-success">Available</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5">No trainers found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
<!-- =================== END TRAINERS SECTION =================== -->






  <!-- Member Status Section -->
<section id="member-status" class="hero section" style="padding: 60px 20px; display: flex; justify-content: center;">
  <div class="container" data-aos="fade-up" data-aos-delay="100" style="max-width: 95%; margin-left: 270px;">
    <div class="card shadow p-4 mb-4" style="width: 100%; background: #fff; border-radius: 15px;">
      <h2 class="mb-4 text-center" style="color: black;">Member Status Overview</h2>
      <p class="text-center text-muted mb-4">
        Below is an overview of all registered members, including their chosen service, plan, and membership status.
      </p>

      @if($members->isEmpty())
        <p class="text-center">No members found.</p>
      @else
      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-center">
          <thead class="table-dark">
            <tr>
              <th>Full Name</th>
              <th>Contact Number</th>
              <th>Service</th>
              <th>Plan (Months)</th>
              <th>Registration Date</th>
              <th>Expiration Date</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @foreach($members as $member)
              <tr>
                <td>{{ $member->name }}</td>
                <td>{{ $member->contact_number }}</td>
                <td>{{ $member->service }}</td>
                <td>{{ $member->plan }}</td>
                <td>{{ \Carbon\Carbon::parse($member->registration_date)->format('F d, Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($member->expiration_date)->format('F d, Y') }}</td>
                <td>
                  @if($member->status === 'Pending')
                    <span class="badge bg-warning text-dark">Pending</span>
                  @elseif($member->status === 'Active')
                    <span class="badge bg-success">Active</span>
                  @elseif($member->status === 'Expired')
                    <span class="badge bg-danger">Expired</span>
                  @else
                    <span class="badge bg-secondary">Unknown</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @endif
    </div>
  </div>
</section>
<!-- /Member Status Section -->



  <!-- Payment Section -->
<section id="payment" class="section" style="padding: 60px 20px; display: flex; justify-content: center;">
  <div class="container" data-aos="fade-up" data-aos-delay="100" style="max-width: 80%; margin-left: 270px;">
    <div class="card shadow p-4 mb-4" style="width: 100%; background: #fff; border-radius: 15px;">
      <h2 class="text-center mb-4" style="color: black;">Payment Section</h2>

      <div class="table-responsive text-center">
        <table class="table table-bordered table-striped align-middle" style="margin: auto; width: 95%;">
          <thead class="table-dark">
            <tr>
              <th>Name</th>
              <th>Service</th>
              <th>Plan (Months)</th>
              <th>Amount (₱)</th>
              <th>Payment Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($members as $member)
            <tr>
              <td>{{ $member->name }}</td>
              <td>{{ $member->service }}</td>
              <td>{{ $member->plan }}</td>
              <td>
                @if($member->service == 'Cardio')
                  ₱{{ 250 * $member->plan }}
                @elseif($member->service == 'Fitness')
                  ₱{{ 200 * $member->plan }}
                @else
                  ₱{{ $member->total_amount }}
                @endif
              </td>
              <td>
                <span class="badge
                  @if($member->payment_status == 'Pending') bg-warning text-dark
                  @else bg-success @endif">
                  {{ $member->payment_status }}
                </span>
              </td>
              <td>
                @if($member->payment_status == 'Pending')
                <form action="{{ route('accept.payment', $member->id) }}" method="POST">
                  @csrf
                  <button type="submit" class="btn btn-success btn-sm">Accept Payment</button>
                </form>
                @else
                  <button class="btn btn-secondary btn-sm" disabled>Accepted</button>
                @endif
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
<!-- /Payment Section -->

{{-- Manage attendance --}}
<section id="attendance" class="section" style="padding: 60px 20px; display: flex; justify-content: center;">
  <div class="container" data-aos="fade-up" data-aos-delay="100" style="max-width: 95%; margin-left: 270px;">
    <div class="card shadow p-4 mb-4" style="width: 100%; background: #fff; border-radius: 15px;">
      <h2 class="mb-4 text-center" style="color: black;">Manage Attendance</h2>

      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-center">
          <thead class="table-dark">
            <tr>
              <th>Member Name</th>
              <th>Contact Number</th>
              <th>Service</th>
              <th>Check-In Time</th>
              <th>Check-Out Time</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($members as $member)
              @php
                $attendance = \App\Models\Attendance::where('member_id', $member->id)
                    ->whereDate('created_at', \Carbon\Carbon::today())
                    ->latest()
                    ->first();
              @endphp
              <tr>
                <td>{{ $member->name }}</td>
                <td>{{ $member->contact_number }}</td>
                <td>{{ $member->service }}</td>
                <td>
                  {{ $attendance && $attendance->check_in_time ? \Carbon\Carbon::parse($attendance->check_in_time)->format('Y-m-d H:i:s') : '—' }}
                </td>
                <td>
                  {{ $attendance && $attendance->check_out_time ? \Carbon\Carbon::parse($attendance->check_out_time)->format('Y-m-d H:i:s') : '—' }}
                </td>
                <td>
                  @if(!$attendance)
                    <span class="badge bg-secondary">Not Checked In</span>
                  @elseif($attendance->status == 'Checked In')
                    <span class="badge bg-success">Checked In</span>
                  @elseif($attendance->status == 'Checked Out')
                    <span class="badge bg-info text-dark">Done Session</span>
                  @endif
                </td>
                <td>
                  @if(!$attendance)
                    <form action="{{ route('attendance.checkin', $member->id) }}" method="POST" class="d-flex align-items-center justify-content-center gap-2">
                      @csrf
                      <select name="trainer_id" class="form-select form-select-sm" style="width: 130px;">
                        <option value="">No Trainer</option>
                        @foreach($trainers as $trainer)
                          <option value="{{ $trainer->id }}">{{ $trainer->name }}</option>
                        @endforeach
                      </select>
                      <button type="submit" class="btn btn-primary btn-sm">Check In</button>
                    </form>
                  @elseif($attendance->status == 'Checked In')
                    <form action="{{ route('attendance.checkout', $member->id) }}" method="POST" class="d-flex align-items-center justify-content-center gap-2">
                      @csrf
                      <select name="trainer_id" class="form-select form-select-sm" style="width: 130px;">
                        <option value="">No Trainer</option>
                        @foreach($trainers as $trainer)
                          <option value="{{ $trainer->id }}">{{ $trainer->name }}</option>
                        @endforeach
                      </select>
                      <button type="submit" class="btn btn-warning btn-sm">Check Out</button>
                    </form>
                  @else
                    <button class="btn btn-secondary btn-sm" disabled>Done Session</button>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
<!-- /Manage Attendance Section -->








  </main>

  <footer id="footer" class="footer light-background">

          <span>Copyright</span> <strong class="px-1 sitename">JJ-Gym</strong> <span>All Rights Reserved</span>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="dashboarduser/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="dashboarduser/assets/vendor/php-email-form/validate.js"></script>
  <script src="dashboarduser/assets/vendor/aos/aos.js"></script>
  <script src="dashboarduser/assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="dashboarduser/assets/vendor/typed.js/typed.umd.js"></script>
  <script src="dashboarduser/assets/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="dashboarduser/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="dashboarduser/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="dashboarduser/assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="dashboarduser/assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="dashboarduser/assets/js/main.js"></script>
<!--Total AMount JS-->
    <script>
    const planSelect = document.getElementById('plan');
    const serviceSelect = document.getElementById('service');
    const totalInput = document.getElementById('total_amount');

    function calculateTotal() {
        const months = planSelect.selectedOptions[0]?.dataset.months ? parseInt(planSelect.selectedOptions[0].dataset.months) : 0;
        const servicePrice = serviceSelect.selectedOptions[0]?.dataset.price ? parseFloat(serviceSelect.selectedOptions[0].dataset.price) : 0;
        const total = months * servicePrice;
        totalInput.value = total;
    }

    planSelect.addEventListener('change', calculateTotal);
    serviceSelect.addEventListener('change', calculateTotal);
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    fetch("{{ route('attendance.autoReset') }}");
});
</script>

<!-- Bootstrap JS Bundle (includes Popper) -->
<script src="dashboarduser/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>
