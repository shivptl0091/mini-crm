@extends('header.master')
@section('title', 'CRM Follow-ups')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold text-dark">
            Follow-ups
        </h1>

        <p class="text-muted mb-0">
            Manage your follow-up tasks
        </p>

    </div>

    <div class="d-flex align-items-center gap-2">
        <div style="width: 250px;">
            <input type="text" id="search" class="form-control shadow-sm" placeholder="Search follow-ups...">
        </div>

        <button class="btn btn-primary px-4 py-2 shadow" onclick="openCreateModal()">

            <i class="bi bi-plus-circle"></i>
            Add Follow-up

        </button>
    </div>
</div>

<div class="card border-0 shadow-lg rounded-4">
    <div class="card-body p-0">
        <div id="table-data">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">

                        <tr>
                            <th class="p-3">Lead</th>
                            <th class="p-3">Note</th>
                            <th class="p-3">Date</th>
                            <th class="p-3">Status</th>
                            <th class="p-3 text-center">Action</th>
                        </tr>

                    </thead>

                    <tbody>
                        @forelse($followUps as $followUp)
                            <tr>

                                <td class="p-3 fw-semibold">
                                    {{ $followUp->lead->name ?? 'N/A' }}
                                </td>

                                <td class="p-3">
                                    {{ $followUp->note }}
                                </td>

                                <td class="p-3">

                                    {{ $followUp->followup_date
                                        ? \Carbon\Carbon::parse($followUp->followup_date)->format('d-m-Y')
                                        : '-' }}

                                </td>
                                <td>
                               @if($followUp->status == 'pending')
    <span class="badge bg-warning text-dark">Pending</span>

@elseif($followUp->status == 'contacted')

    <span class="badge bg-primary">Contacted</span>

@elseif($followUp->status == 'done')

    <span class="badge bg-success">Done</span>
    
@elseif($followUp->status == 'customer')

    <span class="badge bg-info">Customer</span>
    
@else
    <span class="badge bg-danger">Cancelled</span>
@endif

</td>
                                <td class="p-3 text-center">
                                    <button class="btn btn-success btn-sm me-1" onclick='openEditModal(
                                            "{{ $followUp->id }}",
                                            "{{ $followUp->lead_id }}",
                                            @json($followUp->note),
                                            "{{ $followUp->followup_date }}",
                                            "{{ $followUp->status }}"
                                        )'>
                                        Edit
                                    </button>

                                    <form action="{{ route('followups.delete', $followUp->id) }}" method="POST" class="d-inline deleteForm">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-danger btn-sm">
                                            Delete
                                        </button>
                                    </form>

   @if($followUp->status == 'pending')

    <form action="{{ route('followups.contact', $followUp->id) }}"
        method="POST"
        class="d-inline">

        @csrf

    </form>

@endif
                                </td>
                            </tr>
                                
                        @empty
                            <tr>

                                <td colspan="5"
                                    class="text-center p-5 text-muted">
                                    No Follow-ups Found
                                </td>

                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- PAGINATION --}}
                @if ($followUps->hasPages())
                    <div class="d-flex justify-content-center align-items-center p-4">
                        <nav>
                            <ul class="pagination pagination-lg mb-0">
                                @if ($followUps->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link px-4">
                                            Previous
                                        </span>
                                    </li>

                                @else

                                    <li class="page-item">
                                        <a class="page-link px-4"
                                            href="{{ $followUps->previousPageUrl() }}">
                                            Previous
                                        </a>
                                    </li>
                                @endif

                                @for ($i = 1; $i <= $followUps->lastPage(); $i++)
                                    <li class="page-item {{ $followUps->currentPage() == $i ? 'active' : '' }}">
                                        <a class="page-link"
                                            href="{{ $followUps->url($i) }}">
                                            {{ $i }}
                                        </a>
                                    </li>
                                @endfor

                                @if ($followUps->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link px-4"
                                            href="{{ $followUps->nextPageUrl() }}">
                                            Next
                                        </a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link px-4">
                                            Next
                                        </span>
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

{{-- MODAL --}}
<div class="modal fade" id="followupModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-0">
                <h4 class="modal-title fw-bold" id="modalTitle">
                    Add Follow-up
                </h4>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body px-4">
                <form id="followupForm"
                    method="POST">
                    @csrf
                    <div id="methodField"></div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Lead
                        </label>

                        <select name="lead_id"
                            id="lead_id"
                            class="form-select"
                            required>

                            @foreach($leads as $lead)

                                <option value="{{ $lead->id }}">
                                    {{ $lead->name }}
                                </option>

                            @endforeach

                        </select>
                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Note
                        </label>

                        <textarea name="note" id="note" class="form-control"></textarea>

                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Follow-up Date
                        </label>

                        <input type="date" name="follow_up_date" id="follow_up_date" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Status
                        </label>

                        <select name="status" id="status" class="form-select">

                            <option value="pending">Pending</option>
                            <option value="closed">Closed</option>
                              <option value="customer">Customer</option>
                            
                            </select>

                    </div>

                    <div class="text-end">

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="submit" class="btn btn-primary">
                            Save
                        </button>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
@section('scripts')
<script>
    
@if(session('success'))

Swal.fire({

    icon: 'success',
    title: 'Success',
    text: '{{ session('success') }}',
    timer: 2000,
    showConfirmButton: false

});

@endif

@if(session('error'))
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: '{{ session('error') }}',
    timer: 2000,
    showConfirmButton: false
});

@endif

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
        url: "{{ route('followups.index') }}",
        type: "GET",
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

const modal = new bootstrap.Modal(
    document.getElementById('followupModal')
);

const form = document.getElementById('followupForm');
function openCreateModal()
{
    document.getElementById('modalTitle').innerText =
        'Add Follow-up';
    form.action =
        "{{ route('followups.store') }}";
    document.getElementById('methodField').innerHTML =
        '';
    form.reset();
    modal.show();
}

function openEditModal(id, leadId, note, date, status)
{
    document.getElementById('modalTitle').innerText =
        'Edit Follow-up';
    form.action =
        `/followups/update/${id}`;

    document.getElementById('methodField').innerHTML =
        '@method("PUT")';

    $('#lead_id').val(leadId);
    $('#note').val(note);
    $('#follow_up_date').val(date);
    $('#status').val(status);

    modal.show();
}

$(document).on('submit', '.deleteForm', function(e){
    e.preventDefault();
    let form = this;
    Swal.fire({
        title: 'Are you sure?',
        text: 'This follow-up will be deleted.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Delete'

    }).then((result) => {

        if(result.isConfirmed)
        {
            form.submit();
        }

    });
});
</script>

@endsection