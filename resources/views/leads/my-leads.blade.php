@extends('header.master')

@section('title', 'My Leads')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-dark mb-1">My Assigned Leads</h2>
        <p class="text-muted mb-0">Manage leads assigned to you</p>
    </div>
</div>

<div class="card border-0 shadow-lg rounded-4">
    <div class="card-body p-0">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-dark">
                    <tr>
                        <th class="p-3">Name</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">Phone</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Note</th>
                        <th class="p-3 text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($leads as $lead)
                    <tr>
                        <td class="p-3 fw-semibold">{{ $lead->name }}</td>
                        <td class="p-3">{{ $lead->email }}</td>
                        <td class="p-3">{{ $lead->phone }}</td>

                       <td class="p-3">
    @if($lead->status == 'new')
        <span class="badge bg-primary">New</span>

    @elseif($lead->status == 'pending')
        <span class="badge bg-secondary">Pending</span>

    @elseif($lead->status == 'closed')
        <span class="badge bg-success">Closed</span>

    @elseif($lead->status == 'customer')
        <span class="badge bg-info">Customer</span>

    @else
        <span class="badge bg-warning text-dark">Contacted</span>
    @endif
</td>

    <td class="p-3">
     {{ $lead->followUps->first()->note ?? 'No Note' }}
</td>

                        <td class="p-3 text-center">
                            <button class="btn btn-warning btn-sm"
                                onclick="openStatusModal('{{ $lead->id }}','{{ $lead->status }}')">
                                Status
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center p-5 text-muted">
                            No Assigned Leads
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="p-3">

            @if ($leads->hasPages())
<div class="d-flex justify-content-center align-items-center p-4">
    <nav>
        <ul class="pagination pagination-lg mb-0">

            {{-- Previous --}}
            @if ($leads->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link px-4">Previous</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link px-4" href="{{ $leads->previousPageUrl() }}">
                        Previous
                    </a>
                </li>
            @endif

            {{-- Page Numbers --}}
            @for ($i = 1; $i <= $leads->lastPage(); $i++)
                <li class="page-item {{ $leads->currentPage() == $i ? 'active' : '' }}">
                    <a class="page-link" href="{{ $leads->url($i) }}">
                        {{ $i }}
                    </a>
                </li>
            @endfor

            {{-- Next --}}
            @if ($leads->hasMorePages())
                <li class="page-item">
                    <a class="page-link px-4" href="{{ $leads->nextPageUrl() }}">
                        Next
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link px-4">Next</span>
                </li>
            @endif

        </ul>
    </nav>
</div>
@endif
        </div>

    </div>
</div>

{{-- ================= STATUS MODAL ================= --}}
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="statusForm">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Update Lead Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" id="leadId">

   <div class="mb-3">
    <label>
        Note <span class="text-danger">*</span>
    </label>

    <textarea class="form-control"
              id="note"></textarea>

    <div class="invalid-feedback">
        Note is required
    </div>
</div>

<div class="mb-3">
    <label>
        Follow-up Date <span class="text-danger">*</span>
    </label>

    <input type="date"
           class="form-control"
           id="followup_date">

    <div class="invalid-feedback">
        Follow-up Date is required
    </div>
</div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select id="leadStatus" class="form-select">
                            <option value="new">New</option>
                            <option value="pending">Pending</option>
                            <option value="contacted">Contacted</option>
                            <option value="closed">Closed</option>
                            <option value="customer">Customer</option>
                        </select>
                    </div>

                </div>
    
    <div class="modal-footer">

    <button type="button"
            class="btn btn-primary"
            id="followupBtn">
        Save
    </button>

</div>

            </form>

        </div>
    </div>
</div>

@endsection
{{-- ================= JS ================= --}}
@section('scripts')

<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$('#followupBtn').click(function () {

    let id = $('#leadId').val();

    $.ajax({
        url: '/my-leads/update-status/' + id,
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            _method: 'PUT',
            status: $('#leadStatus').val(),
            note: $('#note').val(),
            followup_date: $('#followup_date').val()
        },

        success: function(res) {
            Swal.fire('Success', res.message, 'success');
            location.reload();
        },

        error: function(xhr) {
            console.log(xhr);
        }
    });
});

// OPEN MODAL
function openStatusModal(id, status)
{
    $('#leadId').val(id);
    $('#leadStatus').val(status);

    $('#note').val('');
    $('#followup_date').val('');

    $('#note').removeClass('is-invalid');
    $('#followup_date').removeClass('is-invalid');

    let modal = new bootstrap.Modal(
        document.getElementById('statusModal')
    );

    modal.show();
}

// REMOVE VALIDATION ON INPUT
$('#note').on('input', function () {
    $(this).removeClass('is-invalid');
});

$('#followup_date').on('change', function () {
    $(this).removeClass('is-invalid');
});

// VALIDATION FUNCTION
function validateForm()
{
    let valid = true;

    let note = $('#note');
    let date = $('#followup_date');

    if (note.val().trim() === '') {
        note.addClass('is-invalid');
        valid = false;
    } else {
        note.removeClass('is-invalid');
    }

    if (date.val() === '') {
        date.addClass('is-invalid');
        valid = false;
    } else {
        date.removeClass('is-invalid');
    }

    return valid;
}

// SAVE STATUS
$('#followupBtn').click(function () {

    if (!validateForm()) {
        return;
    }

    let id = $('#leadId').val();

    $.ajax({
        url: '/my-leads/update-status/' + id,
        type: 'POST',
        data: {
            _method: 'PUT',
            status: $('#leadStatus').val(),
            note: $('#note').val(),
            followup_date: $('#followup_date').val()
        },

        success: function(res) {

            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: res.message
            });

            location.reload();
        },

        error: function(xhr) {

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: xhr.responseJSON?.message ?? 'Error'
            });
        }
    });
});

</script>

@endsection