@extends('admin.index')
@section('content_title')
    <h1 class="alert alert-light" role="alert">{{ __('messages.Categories') }}</h1>
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('categories.create') }}" class="btn btn-outline-primary">{{ __('messages.Create') }}</a>
    </div>
    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>{{ __('#') }}</th>
                    <th>{{ __('messages.name') }}</th>
                    <th>{{ __('messages.slug') }}</th>
                    <th>{{ __('messages.is_showing') }}</th>
                    <th>{{ __('messages.popular') }}</th>
                    <th>{{ __('messages.Added at') }}</th>
                    <th>{{ __('messages.Updated at') }}</th>
                    <th>{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->slug }}</td>
                        <td>{{ $category->is_showing == 1 ? 'visible' : 'hidden' }}</td>
                        <td>{{ $category->is_popular == 1 ? 'popular' : 'not popular' }}</td>
                        <td>{{ $category->created_at->diffForHumans() }}</td>
                        <td>{{ $category->updated_at->diffForHumans() }}</td>
                        <td class="">
                            <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-primary"><i
                                    class="fi fi-sr-pen-square mx-3"></i></a>
                            <button type="submit" type="button" class="btn btn-danger" data-bs-toggle="modal"
                                data-bs-target="#deleteModal" data-id="{{ $category->id }}">
                                <i class="fi fi-rr-trash mx-3"></i>
                            </button>
                            <a href="{{ route('categories.show', $category->id) }}" class="btn btn-info"><i
                                    class="fi fi-sr-eye mx-3"></i></a>
                        </td>
                    </tr>
                @empty
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">{{__('messages.Delete confirmation')}}</h5>
            </div>

            <div class="modal-body">
                {{__('messages.Are you sure you want to delete?')}}
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{__('messages.cancel')}}</button>

                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">{{__('messages.delete')}}</button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
@section('scripts')
<script src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script>
    $(function() {
        $("#example1").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
        $('#example2').DataTable({
            // "paging": true,
            // "lengthChange": false,
            // "searching": false,
            // "ordering": true,
            // "info": true,
            // "autoWidth": false,
            // "responsive": true,
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function(event) {

            var button = event.relatedTarget;
            var id = button.getAttribute('data-id');

            var form = document.getElementById('deleteForm');
            form.action = "/admin/categories/" + id;
        });
    });
</script>
@endsection
