@extends('header.master')
@section('title', 'User Management')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="fw-bold text-dark">User Management</h1>
        <p class="text-muted mb-0">Manage system users</p>
    </div>

    <div class="d-flex align-items-center gap-2">
        <div style="width:250px;">
            <input type="text"
                   id="search"
                   class="form-control"
                   placeholder="Search user...">
        </div>

        <button class="btn btn-primary px-4 py-2 shadow"
                data-bs-toggle="modal"
                data-bs-target="#userModal">
            <i class="bi bi-plus-circle"></i>
            Add User
        </button>
    </div>

</div>

    <div id="table-data">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">

                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th width="180">Action</th>
                    </tr>

                </thead>

                <tbody>
        
                @forelse($users as $user)

                    <tr>

                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>

                        <td>
                            <span class="badge bg-primary">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>

                        <td>

                            <button
                                class="btn btn-success btn-sm editBtn"
                                data-id="{{ $user->id }}"
                                data-name="{{ $user->name }}"
                                data-email="{{ $user->email }}"
                                data-role="{{ $user->role }}">
                                Edit
                            </button>

                            <form action="{{ route('users.destroy',$user->id) }}"
                                  method="POST"
                                  class="d-inline deleteForm">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">
                                    Delete
                                </button>

                            </form>

                        </td>
                    </tr>
                @empty

                    <tr>
                        <td colspan="5" class="text-center">
                            No Users Found
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

    @if ($users->hasPages())
<div class="d-flex justify-content-center align-items-center p-4">
    <nav>

        <ul class="pagination pagination-lg mb-0">
            @if ($users->onFirstPage())

                <li class="page-item disabled">
                    <span class="page-link px-4">
                        Previous
                    </span>
                </li>

            @else

                <li class="page-item">
                    <a class="page-link px-4"
                       href="{{ $users->previousPageUrl() }}">
                        Previous
                    </a>
                </li>

            @endif


            @for ($i = 1; $i <= $users->lastPage(); $i++)
                <li class="page-item {{ $users->currentPage() == $i ? 'active' : '' }}">
                    <a class="page-link"
                       href="{{ $users->url($i) }}">
                        {{ $i }}
                    </a>
                </li>

            @endfor

                <li class="page-item">
                    <a class="page-link px-4"
                       href="{{ $users->nextPageUrl() }}">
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

{{-- @endif --}}
{{-- </div> --}}

</div>
</div>

<!-- User Modal -->

<div class="modal fade"
     id="userModal"
     tabindex="-1">

<div class="modal-dialog modal-dialog-centered">

    <div class="modal-content border-0 shadow">

        <div class="modal-header">

            <h5 class="modal-title" id="modalTitle">
                Add User
            </h5>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
            </button>

        </div>

        <form id="userForm"
              method="POST"
              action="{{ route('users.store') }}">

            @csrf

            <input type="hidden"
                   name="_method"
                   id="methodField">

            <div class="modal-body">

                <div class="mb-3">

                    <label>Name</label>

                    <input type="text"
                           name="name"
                           id="name"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label>Email</label>

                    <input type="email"
                           name="email"
                           id="email"
                           class="form-control"
                           required>

                </div>
<div class="mb-3">

    <label>Password</label>

    <input type="password"
           name="password"
           id="password"
           class="form-control">


</div>

                <div class="mb-3">

                    <label>Role</label>

                    <select name="role" id="role" class="form-select" required>

                        <option value="">Select Role</option>

                        <option value="admin">Admin</option>

                        <option value="manager">Manager</option>

                        <option value="executive">Executive</option>

                    </select>
                </div>
            </div>

            <div class="modal-footer">

                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

                <button type="submit" class="btn btn-primary">Save User</button>

            </div>
        </form>
    </div>
</div>
</div>

@endsection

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
        url: "?search=" + search + "&page=" + page,
        success: function (data)
        {
            let html = $(data).find('#table-data').html();
            $('#table-data').html(html);
        }
    });
}

const userModal = new bootstrap.Modal(document.getElementById('userModal'));

$('.editBtn').click(function(){

    let id = $(this).data('id');
    let name = $(this).data('name');
    let email = $(this).data('email');
    let role = $(this).data('role');

    $('#modalTitle').text('Update User');
    $('#name').val(name);
    $('#email').val(email);
    $('#role').val(role);
    $('#password').val('');
    $('#userForm').attr('action', '/users/' + id);
    $('#methodField').val('PUT');
    userModal.show();

});


$('#search').on('keyup', function(){
    let search = $(this).val();
    $.ajax({
        url: '?search=' + search,
        success: function(data){
            let html =
            $(data).find('#table-data').html();
            $('#table-data').html(html);
        }
    });
});


$(document).on('submit', '.deleteForm', function(e){
    e.preventDefault();
    let form = this;

    Swal.fire({
        title: 'Are you sure?',
        text: "Delete this user?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',

    }).then((result)=>{

        if(result.isConfirmed){
            form.submit();
        }
    });
});

</script>
@if(session('success'))
<script>
Swal.fire({

    icon:'success',
    title:'Success',
    text:"{{ session('success') }}",
    timer:2000,
    showConfirmButton:false

});

</script>
@endif
@endsection
