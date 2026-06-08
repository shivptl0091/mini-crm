@extends('header.master')

@section('title','User Report')

@section('content')

<style>
.modern-table {
    border-collapse: separate;
    border-spacing: 0 10px;
}

.modern-table thead th {
    background: #111827;
    color: #fff;
    border: none;
    padding: 12px;
    font-weight: 600;
    font-size: 14px;
}

.modern-table tbody tr {
    background: #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    transition: 0.2s;
    border-radius: 10px;
}

.modern-table tbody tr:hover {
    transform: scale(1.01);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.modern-table td {
    padding: 14px;
    border: none;
    font-size: 14px;
}

.card h6 {
    font-weight: 600;
}
</style>

<div class="container-fluid">

    {{-- ================= FILTER BAR ================= --}}
    <form method="GET" class="d-flex justify-content-between align-items-center mb-4">

        <div class="d-flex gap-2">

            <select name="user_id" class="form-control" onchange="this.form.submit()">
                <option value="">All Users</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}"
                        {{ request('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>

          

        </div>

        <div class="d-flex gap-2">

            <input type="date" name="from_date" class="form-control"
                   value="{{ request('from_date') }}">

            <input type="date" name="to_date" class="form-control"
                   value="{{ request('to_date') }}">

            <button class="btn btn-primary">Filter</button>

        </div>

    </form>

    {{-- ================= SUMMARY CARDS ================= --}}
    <div class="row">

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Total Leads</h6>
                <h3>{{ $summary['total'] ?? 0 }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Pending Leads</h6>
                <h3>{{ $summary['pending'] ?? 0 }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Converted Leads</h6>
                <h3>{{ $summary['converted'] ?? 0 }}</h3>
            </div>
        </div>

    </div>

    {{-- ================= GRAPH ================= --}}
    <div class="card mt-4 shadow-sm p-3">

        <div class="d-flex justify-content-between mb-2">
            <h6>Daily Lead Trend</h6>
        </div>

        <div style="height:300px;">
            <canvas id="userChart"></canvas>
        </div>

    </div>

    {{-- ================= TABLE ================= --}}
    <div class="card mt-4 p-3 shadow-sm border-0">

        <h6 class="mb-3 fw-bold">Leads List</h6>

        <div class="table-responsive">

            <table class="table table-hover align-middle modern-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($leads as $lead)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold">
                                {{ $lead->name }}
                            </td>

                            <td>
                                @if($lead->status == 'converted')
                                    <span class="badge bg-success px-3 py-2">Converted</span>
                                @elseif($lead->status == 'pending')
                                    <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                                @else
                                    <span class="badge bg-dark px-3 py-2">
                                        {{ $lead->status }}
                                    </span>
                                @endif
                            </td>

                            <td class="text-muted">
                                {{ $lead->created_at->format('d M Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                No leads found
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection

{{-- ================= CHART ================= --}}
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const canvas = document.getElementById('userChart');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');

    const labels = @json($graphLabels ?? []);
    const data   = @json($graphData ?? []);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels.length ? labels : ['No Data'],
            datasets: [{
                label: 'Leads',
                data: data.length ? data : [0],
                borderColor: '#4e73df',
                backgroundColor: 'rgba(78,115,223,0.2)',
                fill: true,
                tension: 0.4,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

});
</script>
@endsection