@extends('header.master')
@section('title', 'CRM Leads')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="fw-bold text-dark">
            CRM Leads
        </h1>

        <p class="text-muted mb-0">
            Manage your customer leads
        </p>

    </div>

    <div class="d-flex align-items-center gap-2">

        <div style="width: 250px;">

            <input type="text" id="search" class="form-control shadow-sm" placeholder="Search lead...">

        </div>

        <button class="btn btn-primary px-4 py-2 shadow" onclick="openCreateModal()">
                                                                                    
            <i class="bi bi-plus-circle"></i>
            Add Lead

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

                            <th class="p-3">Name</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Phone</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Assigned To</th>
                            <th class="p-3 text-center">Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($leads as $lead)

                            <tr>
                                <td class="p-3 fw-semibold">
                                    {{ $lead->name }}
                                </td>

                                <td class="p-3">
                                    {{ $lead->email }}
                                </td>

                                <td class="p-3">
                                    {{ $lead->phone }}
                                </td>

                            <td class="p-3">
@if($lead->status == 'pending')

    <span class="badge bg-warning text-dark">Pending</span>

@elseif($lead->status == 'contacted')

    <span class="badge bg-success">Contacted</span>

@elseif($lead->status == 'customer')

    <span class="badge bg-info">Customer</span>

@elseif($lead->status == 'closed')

    <span class="badge bg-danger">Closed</span>

@else

    <span class="badge bg-secondary">
        {{ ucfirst($lead->status) }}
    </span>

@endif

</td>
<td class="p-3">

    {{ $lead->assignedUser->name ?? 'Not Assigned' }}

</td>                  

<td class="p-3 text-center">

    <button class="btn btn-success btn-sm"
        onclick="openEditModal(
            '{{ $lead->id }}',
            '{{ $lead->name }}',
            '{{ $lead->email }}',
            '{{ $lead->phone }}',
            '{{ $lead->status }}',
              '{{ $lead->assigned_to }}'
        )">

        Edit

    </button>

    <form action="{{ route('leads.destroy', $lead->id) }}"
        method="POST"
        class="d-inline deleteForm">

        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn btn-danger btn-sm">

            Delete

        </button>

    </form>

   @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('manager'))
    @if($lead->status == 'new')

        <a href="{{ route('leads.convert', $lead->id) }}"
           class="btn btn-warning btn-sm">
            Convert
        </a>

    @endif
@endif

</td>

                            </tr>
                        @empty

                            <tr>
                                <td colspan="5"
                                    class="text-center p-5 text-muted">
                                    No Leads Found
                                </td>
                            </tr>

                        @endforelse
                    </tbody>
                </table>

                @if ($leads->hasPages())

                    <div class="d-flex justify-content-center align-items-center p-4">
                        <nav>
                            <ul class="pagination pagination-lg mb-0">

                                @if ($leads->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link px-4">
                                            Previous
                                        </span>
                                    </li>
                                @else

                                    <li class="page-item">
                                        <a class="page-link px-4"
                                            href="{{ $leads->previousPageUrl() }}">
                                            Previous
                                        </a>
                                    </li>

                                @endif

                                @for ($i = 1; $i <= $leads->lastPage(); $i++)
                                    <li class="page-item {{ $leads->currentPage() == $i ? 'active' : '' }}">
                                        <a class="page-link"
                                            href="{{ $leads->url($i) }}">
                                            {{ $i }}
                                        </a>
                                    </li>
                                @endfor

                                @if ($leads->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link px-4"
                                            href="{{ $leads->nextPageUrl() }}">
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

{{-- ______________________________ --}}
<div class="modal fade"
    id="leadModal"
    tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4 shadow-lg">

            <div class="modal-header border-0">

                <h4 class="modal-title fw-bold"
                    id="modalTitle">

                    Add Lead

                </h4>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">

                </button>

            </div>

            <div class="modal-body px-4">

                <form id="leadForm"
                    method="POST"
                    class="needs-validation"
                    novalidate>

                    @csrf

                    <input type="hidden"
                        name="_method"
                        id="methodField">

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Name
                        </label>

                        <input type="text"
                            name="name"
                            id="name"
                            class="form-control form-control-lg"
                            required>

                        <div class="invalid-feedback">
                            Please enter name
                        </div>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Email
                        </label>

                        <input type="email"
                            name="email"
                            id="email"
                            class="form-control form-control-lg"
                            required>

                        <div class="invalid-feedback">
                            Please enter valid email
                        </div>

                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Phone
                        </label>

                        <input type="tel" name="phone" id="phone" class="form-control form-control-lg" maxlength="10" pattern="[0-9]{10}" required>

                        <div class="invalid-feedback">
                            Enter valid 10 digit phone number
                        </div>
                    </div>

                    <div class="mb-3">
    <label class="form-label fw-semibold">
        Assign To
    </label>

    <select name="assigned_to" id="assigned_to" class="form-select form-select-lg">
        <option value="">Select Executive</option>

        @foreach($users as $user)
            <option value="{{ $user->id }}">
                {{ $user->name }}
            </option>
        @endforeach
    </select>
</div>

                 <div class="mb-4">
    <label class="form-label fw-semibold">Status</label>

    <select name="status" id="status" class="form-select form-select-lg" required>

        <option value="">
            Select Status
        </option>

        <option value="pending">
            Pending
        </option>

    </select>

    <div class="invalid-feedback">
        Please select status
    </div>
</div>

                    <div class="text-end">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="submit" class="btn btn-primary px-4">
                            Save Lead
                        </button>

                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
<div class="modal fade"
    id="assignModal"
    tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4 shadow-lg">

            <div class="modal-header border-0">

                <h4 class="modal-title fw-bold">

                    Assign Lead

                </h4>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">

                </button>

            </div>

            <div class="modal-body">

                <form id="assignForm" method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label fw-semibold">

                            Select Executive

                        </label>

                        <select name="user_id"
                                class="form-select"
                                required>

                            <option value="">
                                Select Executive
                            </option>

                            @foreach($users as $user)

                                <option value="{{ $user->id }}">

                                    {{ $user->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <button type="submit"
                            class="btn btn-primary w-100">

                        Assign Lead

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>
@endsection
@section('scripts')

<script>
    const assignModal = new bootstrap.Modal(document.getElementById('assignModal'));

function openAssignModal(id)
{
    document.getElementById('assignForm').action = `/leads/assign/${id}`;

    assignModal.show();
}

    const leadModal = new bootstrap.Modal(document.getElementById('leadModal'));
    const form = document.getElementById('leadForm');

    function openCreateModal()
    {
        document.getElementById('modalTitle').innerText = 'Add Lead';
        form.action = "{{ route('leads.store') }}";
        document.getElementById('methodField').value = '';
        form.reset();
        form.classList.remove('was-validated');
        leadModal.show();
    }

    function openEditModal(id, name, email, phone, status)
    {
        document.getElementById('modalTitle').innerText = 'Update Lead';
        form.action = `/leads/${id}`;
        document.getElementById('methodField').value = 'PUT';
        $('#name').val(name);
        $('#email').val(email);
        $('#phone').val(phone);
        $('#status').val(status);
        form.classList.remove('was-validated');
        leadModal.show();
    }

    $('#phone').on('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
    (() => {

        'use strict';
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(form => {

            form.addEventListener('submit', event => {

                if (!form.checkValidity())
                {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    })();

    $(document).on('submit', '.deleteForm', function (e) {
        e.preventDefault();
        let form = this;

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed)
            {
                form.submit();
            }
        });
    });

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
            url: "?search=" + search + "&page=" + page,
            success: function (data)
            {
                let html = $(data).find('#table-data').html();
                $('#table-data').html(html);
            }
        });
    }

</script>

@if(session('success'))

<script>

    Swal.fire({

        icon: 'success',
        title: 'Success',
        text: "{{ session('success') }}",
        showConfirmButton: false,
        timer: 2000
    });
function openEditModal(id, name, email, phone, status, assigned_to = null)
{
    document.getElementById('modalTitle').innerText = 'Update Lead';
    form.action = `/leads/${id}`;
    document.getElementById('methodField').value = 'PUT';

    $('#name').val(name);
    $('#email').val(email);
    $('#phone').val(phone);
    $('#status').val(status);
    $('#assigned_to').val(assigned_to);

    form.classList.remove('was-validated');
    leadModal.show();
}
</script>
@endif  
@endsection