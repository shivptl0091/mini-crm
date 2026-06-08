<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            overflow-x: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #212529;
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            color: #ddd;
            padding: 12px 20px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #343a40;
            color: #fff;
        }

        .sidebar .brand {
            font-size: 18px;
            font-weight: bold;
            color: white;
            padding: 10px 20px;
            margin-bottom: 10px;
        }

        /* CONTENT */
        .main-content {
            margin-left: 240px;
            padding: 20px;
        }

        /* TOP NAV */
        .topbar {
            background: #fff;
            padding: 10px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
    </style>
</head>

<body class="bg-light">

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="brand text-center text-white mb-3">
        <a href="{{ route('dashboard') }}">
            CRM <i class="bi bi-people-fill"></i>
        </a>
    </div>

    <a href="{{ route('dashboard') }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    @if(auth()->user()->name == 'admin' || auth()->user()->name == 'manager')

        <a href="{{ route('leads.index') }}">
            <i class="bi bi-person-lines-fill"></i> Leads
        </a>

        <a href="{{ route('followups.index') }}">
            <i class="bi bi-calendar-check"></i> Follow-ups
        </a>

        <a href="{{ route('customers.index') }}">
            <i class="bi bi-people-fill"></i> Customers
        </a>

    @else

        {{-- <a href="{{ route('leads.index') }}">
            <i class="bi bi-cursor"></i> My Leads
        </a> --}}

        <a href="{{ route('followups.index') }}">
            <i class="bi bi-calendar-check"></i> Follow-ups
        </a>

    @endif

  @if(auth()->user()->role == 'admin')
    <a href="{{ url('users') }}">
        <i class="bi bi-person-plus"></i> Add User
    </a>
@endif

@if(!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('manager'))
    <li class="nav-item">
        <a href="{{ route('leads.my') }}" class="nav-link d-flex justify-content-between align-items-center">

            <span>
                <i class="bi bi-person-lines-fill"></i>
                My Leads
            </span>

            <span class="badge bg-danger ms-2" id="pendingLeadCount">
    0
</span>

        </a>
    </li>
@endif
@if(auth()->user()->role == 'admin')
<li class="nav-item">
    <a href="{{ route('reports.users') }}" class="nav-link">
        <i class="bi bi-bar-chart"></i>
        User Report
    </a>
</li>
@endif
    {{-- LOGOUT --}}
    {{-- <form method="POST"
          action="{{ route('logout') }}"
          class="mt-3 px-3"> 

         @csrf

         <button class="btn btn-danger w-100 btn-sm">

            Logout

        </button> 

    </form> --}}

</div>
    {{-- add --}}

<!-- MAIN -->
<div class="main-content">

    <!-- TOP BAR -->
    {{-- <div class="topbar d-flex justify-content-between align-items-center">
        <h5 class="mb-0">@yield('title')</h5>
    </div> --}}
    <div class="topbar d-flex justify-content-between align-items-center">

    <!-- PAGE TITLE -->
    <h5 class="mb-0">@yield('title')</h5>

    <!-- USER DROPDOWN -->
    <div class="dropdown">

        <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2"
                type="button"
                data-bs-toggle="dropdown">

            <!-- ICON -->
            <i class="bi bi-person-circle fs-5"></i>

            <!-- NAME -->
            <span>{{ auth()->user()->name }}</span>

        </button>

        <ul class="dropdown-menu dropdown-menu-end">

            <!-- PROFILE -->
            <li>
                <a class="dropdown-item" href="{{ route('profile') }}">
                    <i class="bi bi-person"></i> My Profile
                </a>
            </li>

            <li><hr class="dropdown-divider"></li>

            <!-- LOGOUT -->
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="dropdown-item text-danger">
                        Logout
                    </button>
                </form>
            </li>

        </ul>

    </div>

</div>

    <!-- PAGE CONTENT -->
    @yield('content')

</div>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function loadPendingLeadCount() {

    fetch("{{ route('leads.pending.count') }}")
        .then(res => res.json())
        .then(data => {

            let badge = document.getElementById('pendingLeadCount');

            if (data.count > 0) {
                badge.style.display = 'inline-block';
                badge.innerText = data.count;
            } else {
                badge.style.display = 'none';
            }
        });
}

// Initial Load
loadPendingLeadCount();

// Refresh every 10 sec
setInterval(loadPendingLeadCount, 10000);

</script>
@yield('scripts')


</body>
</html>