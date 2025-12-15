@extends('admin.layouts.app')

@section('title', $title ?? 'View')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-1">{{ $header ?? 'Details' }}</h1>
        <p class="text-muted mb-0">{{ $subheader ?? 'View complete information and details' }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route($routes['edit'], $model) }}" class="btn btn-outline-primary">
            Edit {{ $modelLabel ?? 'Item' }}
        </a>
        <a href="{{ route($routes['index']) }}" class="btn btn-outline-secondary">
            Back to {{ $backLabel ?? 'List' }}
        </a>
    </div>
</div>
@stop

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom-0 py-4">
                        <h4 class="mb-0 text-white">
                            {{ $formTitle ?? 'Profile Information' }}
                        </h4>
                    </div>

                    <div class="card-body p-5">
                        @php
                            $fieldCount = count($fields);
                            $half = ceil($fieldCount / 2);
                            $leftFields = array_slice($fields, 0, $half);
                            $rightFields = array_slice($fields, $half);
                        @endphp

                        @if($fieldCount > 1)
                        <div class="row">
                            <div class="col-lg-6">
                                @foreach($leftFields as $fieldName => $fieldConfig)
                                    @include('admin.layouts.partials.show-field', ['fieldName' => $fieldName, 'fieldConfig' => $fieldConfig, 'value' => $values[$fieldName] ?? $model->$fieldName ?? ''])
                                @endforeach
                            </div>

                            <div class="col-lg-6">
                                @foreach($rightFields as $fieldName => $fieldConfig)
                                    @include('admin.layouts.partials.show-field', ['fieldName' => $fieldName, 'fieldConfig' => $fieldConfig, 'value' => $values[$fieldName] ?? $model->$fieldName ?? ''])
                                @endforeach
                            </div>
                        </div>
                        @else
                        <div class="row">
                            <div class="col-12">
                                @foreach($fields as $fieldName => $fieldConfig)
                                    @include('admin.layouts.partials.show-field', ['fieldName' => $fieldName, 'fieldConfig' => $fieldConfig, 'value' => $values[$fieldName] ?? $model->$fieldName ?? ''])
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group mb-4">
                                    <label class="form-label fw-semibold text-dark">{{ $createdLabel ?? 'Account Created' }}</label>
                                    <input type="text" class="form-control bg-light"
                                        value="{{ $model->created_at->format('M d, Y \a\t h:i A') }}" readonly>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group mb-4">
                                    <label class="form-label fw-semibold text-dark">{{ $updatedLabel ?? 'Last Updated' }}</label>
                                    <input type="text" class="form-control bg-light"
                                        value="{{ $model->updated_at->format('M d, Y \a\t h:i A') }}" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-light border-top-0 py-4">
                        <div class="d-flex justify-content-between gap-3">
                            <div class="d-flex gap-3">
                                <form action="{{ route($routes['destroy'], $model) }}" method="POST" class="mb-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger px-4"
                                        onclick="return confirm('Are you sure you want to delete this {{ strtolower($modelLabel ?? 'item') }}? This action cannot be undone.')">
                                        Delete {{ $modelLabel ?? 'Item' }}
                                    </button>
                                </form>
                            </div>
                            <div class="d-flex gap-3">
                                <a href="{{ route($routes['edit'], $model) }}" class="btn btn-primary px-4">
                                    Edit {{ $modelLabel ?? 'Item' }}
                                </a>
                                <a href="{{ route($routes['index']) }}" class="btn btn-outline-secondary px-4">
                                    Back to {{ $backLabel ?? 'List' }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <style>
        .card {
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid #e9ecef;
        }

        .card-header {
            border-radius: 16px 16px 0 0 !important;
            padding: 2rem;
        }

        .card-body {
            background: #ffffff;
        }

        .card-footer {
            border-radius: 0 0 16px 16px !important;
            border-top: 1px solid #e9ecef;
        }

        .form-label {
            font-size: 0.95rem;
            margin-bottom: 0.5rem;
            color: #495057;
        }

        .form-control {
            border: 4px solid #6c757d;
            border-radius: 10px;
            padding: 0.5rem 0.75rem;
            font-size: 0.95rem;
            background-color: #ffffff;
        }

        .form-control.bg-light {
            background-color: #f8f9fa !important;
            border-color: #dee2e6;
            opacity: 0.8;
        }

        .badge {
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 20px;
        }

        .btn {
            border-radius: 10px;
            padding: 0.5rem 1rem;
            font-weight: 600;
            border-width: 2px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
        }

        .btn-outline-secondary {
            border-color: #6c757d;
            color: #6c757d;
        }

        .btn-outline-secondary:hover {
            background-color: #6c757d;
            border-color: #6c757d;
            transform: translateY(-2px);
        }

        .btn-outline-primary {
            border-color: #007bff;
            color: #007bff;
        }

        .btn-outline-primary:hover {
            background-color: #007bff;
            border-color: #007bff;
            transform: translateY(-2px);
        }

        .btn-outline-danger {
            border-color: #dc3545;
            color: #dc3545;
        }

        .btn-outline-danger:hover {
            background-color: #dc3545;
            border-color: #dc3545;
            transform: translateY(-2px);
        }

        .gap-3 {
            gap: 1rem !important;
        }

        .gap-2 {
            gap: 0.5rem !important;
        }

        .text-primary {
            color: #007bff !important;
        }

        .font-weight-bold {
            font-weight: 700 !important;
        }

        .shadow-sm {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
        }

        .user-avatar {
            margin-bottom: 1rem;
        }

        .fa-6x {
            font-size: 6em;
        }

        .fs-6 {
            font-size: 0.875rem !important;
        }

        .me-2 {
            margin-right: 0.5rem !important;
        }

        .mr-2 {
            margin-right: 0.5rem !important;
        }

        .mr-3 {
            margin-right: 1rem !important;
        }

        .mb-5 {
            margin-bottom: 3rem !important;
        }

        .mb-4 {
            margin-bottom: 1.5rem !important;
        }
    </style>
@endpush