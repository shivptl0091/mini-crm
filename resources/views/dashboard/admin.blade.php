@extends('header.master')

@section('title', 'Dashboard')

@section('content')

<style>
.dashboard-title {
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 20px;
}

.card-box {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    transition: 0.3s;
    height: 100%;
}

.card-box:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.12);
}

.card-title {
    color: #6c757d;
    font-size: 14px;
    margin-bottom: 10px;
}

.card-number {
    font-size: 28px;
    font-weight: bold;
}

.quick-box {
    margin-top: 25px;
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.quick-box ul {
    margin: 0;
    padding-left: 20px;
}

.quick-box li {
    padding: 5px 0;
    color: #555;
}
</style>

<div>

    <!-- TITLE -->
    <h1 class="dashboard-title">
        Welcome, {{ auth()->user()->name }}
    </h1>

    <!-- STATS CARDS -->
    <div class="row g-4">

        <div class="col-md-4">
            <a href="{{ route('leads.index') }}" class="text-decoration-none text-dark">
                <div class="card-box">
                    <div class="card-title">Assigned Leads</div>
                    <div class="card-number">{{ $assignedLeads ?? 0 }}</div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('followups.index') }}" class="text-decoration-none text-dark">
                <div class="card-box">
                    <div class="card-title">Pending Follow-ups</div>
                    <div class="card-number">{{ $pendingFollowups ?? 0 }}</div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('customers.index') }}" class="text-decoration-none text-dark">
                <div class="card-box">
                    <div class="card-title">Converted</div>
                    <div class="card-number">{{ $converted ?? 0 }}</div>
                </div>
            </a>
        </div>


    </div>


    <div class="quick-box">
        <h5 class="mb-3">📌 Your Work</h5>
        <ul>
            <li><a href="{{ route('leads.index') }}" class="text-decoration-none">Check assigned leads</a></li>
            <li><a href="{{ route('followups.index') }}" class="text-decoration-none">Update follow-ups</a></li>
            <li><a href="{{ route('customers.index') }}" class="text-decoration-none">Contact customers</a></li>
        </ul>
    </div>
</div>

@endsection