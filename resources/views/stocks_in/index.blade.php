@extends('layouts.master')
@section('title', 'Stocks')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>List Of Stocks In ({{ $stocks->count() }})</h4>
            <div class="box_right d-flex lms_block">
                <div class="add_button ml-10">
                    <a href="{{ url('stocks/create') }}" class="btn_1">Add New</a>
                </div>
            </div> 
        </div>


        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>  
        @endif

        <div class="QA_table mb-5">
            <table class="table stocks_table">
                <thead>
                    <tr>
                        <th scope="col">Product</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stocks as $stock)
                    <tr>
                        <th scope="row">{{ $stock->name }}</th>
                        <td>{{ ucwords($stock->type) }}</td>
                        <td>{{ $stock->unit_cost }}</td>
                        <td>{{ $stock->price }}</td>
                        <td>
                            <div class="btn-group dropup">
                                <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Action
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ url('stocks/view', $stock->id) }}">View</a>
                                    <a class="dropdown-item" href="{{ url('stocks/edit', $stock->id) }}">Edit</a>
                                    <a class="dropdown-item btnResetPassword" data-id="{{ $stock->id }}" data-name="{{ $stock->name }}" data-token="{{ csrf_token() }}" href="#">Reset Password</a>
                                    <a class="dropdown-item btnDelete" data-id="{{ $stock->id }}" data-name="{{ $stock->name }}" data-token="{{ csrf_token() }}" href="#">Delete</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        if ($('.stocks_table').length) {
            $('.stocks_table').DataTable({
                bLengthChange: false,
                "bDestroy": true,
                language: {
                    search: "<i class='ti-search'></i>",
                    searchPlaceholder: 'Quick Search',
                    paginate: {
                        next: "<i class='ti-arrow-right'></i>",
                        previous: "<i class='ti-arrow-left'></i>"
                    }
                },
                columnDefs: [{
                    visible: false
                }],
                responsive: true,
                searching: true,
            });
        }

        $('.stocks_table').on('click','.btnDelete',function(){

            var id      = $(this).data('id');
            var token   = $(this).data("token");
            var name    = $(this).data("name");

            swal({
                text: "Are you sure you want to delete " + name + " from stocks?",
                icon: "warning",
                buttons: ["Cancel", "Yes"],
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete){

                    $.ajax({
                        url: '/stocks/destroy/'+id,
                        type: 'POST',
                        data:{_method: 'post', _token:token, id: id},
                        success: function(){
                            swal("stock " + name + " deleted successfully.",{
                            icon: "success",
                            timer: 2000
                            }).then(() => {

                                setTimeout(function(){ location.reload(1); }, 500); 
                            });
                        },
                    });

                }
            });
        });

    });
</script>
@endsection