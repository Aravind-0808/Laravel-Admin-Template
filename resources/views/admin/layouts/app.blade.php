@extends('adminlte::page')

@section('title', $title ?? 'Laravel Admin Template')

@section('content_header')
    <h1>{{ $header ?? 'Reusable Table' }}</h1>
@stop

@section('content')
    <div class="container-fluid">
        {{-- Alert for Delete Action --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <!-- Card Header - Only show for table views -->
                    @if(isset($columns) && isset($data) && isset($fields))
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <h3 class="card-title mb-0">{{ $tableTitle ?? 'Data List' }}</h3>
                            @if (!empty($addButton) && (!isset($actions['add']) || $actions['add'] === true))
                                <a href="{{ route($routes['create']) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> {{ $addButton }}
                                </a>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Table - Only show for table views -->
                    @if(isset($columns) && isset($data) && isset($fields))
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable" class="table table-bordered table-striped table-hover mb-0 text-center">
                                <thead class="table-dark">
                                    <tr>
                                        @foreach ($columns as $col)
                                            <th>{{ $col }}</th>
                                        @endforeach
                                        <th style="width:150px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $row)
                                        <tr>
                                            @foreach (array_keys($fields) as $field)
                                                    <td>
                                                        @if ($field === 'order_status')
                                                            <form method="POST" action="{{ route('orders.update', $row->id) }}" class="order-status-form" style="margin-bottom:0;">
                                                                @csrf
                                                                @method('PUT')
                                                                <select name="order_status" style="width: 120px;" class="form-control form-control-sm order-status-select" onchange="this.form.submit()">
                                                                    @foreach ($selectOptions['order_status'] as $value => $label)
                                                                        <option value="{{ $value }}" @if($row->order_status == $value) selected @endif>{{ $label }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </form>
                                                        @elseif ($field === 'secondary_img_url_json')
                                                            @php
                                                                $images = json_decode($row->$field, true) ?? [];
                                                            @endphp
                                                            @if (is_array($images) && count($images) > 0)
                                                                <div style="display: flex; gap: 5px;">
                                                                    @foreach (array_slice($images, 0, 5) as $img)
                                                                        <img src="{{ asset($img) }}" alt="Image"
                                                                            style="max-width:60px;max-height:40px;">
                                                                    @endforeach
                                                                </div>
                                                            @else
                                                                No Images
                                                            @endif
                                                        @elseif($field === 'is_active')
                                                            {{ $row->$field ? 'Yes' : 'No' }}
                                                        @elseif($fields[$field] === 'file')
                                                            @if (!empty($row->$field))
                                                                <img src="{{ asset($row->$field) }}"
                                                                    alt="{{ $row->name }}"
                                                                    style="max-width:60px;max-height:40px;">
                                                            @endif
                                                        @elseif($field !== 'secondary_img_url_json')
                                                            {{ $row->$field }}
                                                        @endif
                                                    </td>
                                            @endforeach
                                            <td>
                                                <div class="action-buttons">
                                                    @if(!isset($allowedActions) || in_array('view', $allowedActions))
                                                    <a href="{{ route($routes['view'], $row->id) }}" class="btn btn-info btn-sm">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    @endif
                                                    @if(!isset($allowedActions) || in_array('edit', $allowedActions))
                                                    <a href="{{ route($routes['edit'], $row->id) }}" class="btn btn-warning btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    @endif
                                                    @if(!isset($allowedActions) || in_array('delete', $allowedActions))
                                                    <form action="{{ route($routes['delete'], $row->id) }}" method="POST"
                                                        class="d-inline delete-form">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                    @endif

                                                    {{-- Custom action buttons can be added via $customActions array --}}
                                                    @if(isset($customActions) && is_array($customActions))
                                                        @foreach($customActions as $action)
                                                            @if(isset($action['url']) && isset($action['icon']) && isset($action['class']))
                                                                <a href="{{ str_replace(':id', $row->id, $action['url']) }}"
                                                                   class="btn {{ $action['class'] }} btn-sm"
                                                                   title="{{ $action['title'] ?? '' }}"
                                                                   @if(isset($action['target'])) target="{{ $action['target'] }}" @endif
                                                                   @if(isset($action['onclick'])) onclick="{{ str_replace(':id', $row->id, $action['onclick']) }}" @endif>
                                                                    <i class="{{ $action['icon'] }}"></i>
                                                                </a>
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @if(isset($columns) && isset($data) && isset($fields))
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css">
    @endif
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: linear-gradient(to right, #4b6cb7, #182848);
            color: white;
        }

        .btn-sm {
            border-radius: 6px;
        }

        @if(isset($columns) && isset($data) && isset($fields))
        .table-dark {
            background: linear-gradient(to right, #2c3e50, #4ca1af);
        }

        .dt-buttons .btn {
            border-radius: 5px;
            margin-right: 5px;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
            align-items: center;
            justify-content: center;
        }

        /* Set a max-height for all table cells and hide overflow */
        #datatable td {
            max-height: 100px !important;
            max-width: 150px !important;
            overflow: hidden !important;
            white-space: nowrap;
            text-overflow: ellipsis;
        }
        @endif
    </style>
@endpush

@push('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    @if(isset($columns) && isset($data) && isset($fields))
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
    @endif
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script>
        $(document).ready(function() {
            @if(isset($columns) && isset($data) && isset($fields))
            $('#datatable').DataTable({
                responsive: true,
                autoWidth: false,
                pageLength: 10,
                dom: 'Bfrtip',
                buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
            });
            @endif

            // Confirm before delete
            $('.delete-form').on('submit', function(e) {
                if (!confirm('Are you sure you want to delete this record?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
@endpush
