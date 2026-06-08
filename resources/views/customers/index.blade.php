@extends('header.master')
@section('title', 'CRM Customers')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="fw-bold text-dark">Customers</h1>
        <p class="text-muted mb-0">Manage your converted customers</p>
    </div>

    <div style="width: 250px;">
        <input type="text" id="search" class="form-control shadow-sm" placeholder="Search customers...">
    </div>

</div>

<div class="card border-0 shadow-lg rounded-4">
    <div class="card-body p-0">

        <div id="table-data">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-dark">
                        <tr>
                            {{-- <th class="p-3">Lead ID</th> --}}
                            <th class="p-3">Name</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Phone</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($customers as $customer)

                            <tr>
                                 {{-- <td class="p-3">
                                    {{ $customer->lead_id ?? '-' }}
                                </td> --}}

                                <td class="p-3 fw-semibold">
                                    {{ $customer->name }}
                                </td>

                                <td class="p-3">
                                    {{ $customer->email }}
                                </td>

                                <td class="p-3">
                                    {{ $customer->phone }}
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="4" class="text-center p-5 text-muted">
                                    No Customers Found
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

                {{-- PAGINATION --}}
                @if($customers->hasPages())
                    <div class="d-flex justify-content-center p-4">

                        <nav>
                            <ul class="pagination pagination-lg mb-0">

                                @if($customers->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">Prev</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $customers->previousPageUrl() }}">
                                            Prev
                                        </a>
                                    </li>
                                @endif

                                @for($i = 1; $i <= $customers->lastPage(); $i++)
                                    <li class="page-item {{ $customers->currentPage() == $i ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $customers->url($i) }}">
                                            {{ $i }}
                                        </a>
                                    </li>
                                @endfor

                                @if($customers->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $customers->nextPageUrl() }}">
                                            Next
                                        </a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link">Next</span>
                                    </li>
                                @endif

                            </ul>
                        </nav>

                    </div>
                @endif

            </div>
        </div>

    </div>
</div>

@section('scripts')
<script>

$('#search').on('keyup', function () {
    let search = $(this).val();
    fetchData(search);
});

$(document).on('click', '.pagination a', function (e) {
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    let search = $('#search').val();
    fetchData(search, page);
});

function fetchData(search = '', page = 1)
{
    $.ajax({
        url: "{{ route('customers.index') }}",
        data: {
            search: search,
            page: page
        },
        success: function (data)
        {
            let html = $(data).find('#table-data').html();
            $('#table-data').html(html);
        }
    });
}

</script>
@endsection
@endsection