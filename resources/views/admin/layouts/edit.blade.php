@extends('admin.layouts.app')

@section('title', $title ?? 'Edit')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-1">{{ $header ?? 'Edit' }}</h1>
            <p class="text-muted mb-0">{{ $subheader ?? 'Update information and settings' }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route($routes['show'], $model) }}" class="btn btn-outline-info">
                View {{ $modelLabel ?? 'Item' }}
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
                            {{ $formTitle ?? 'Edit Information' }}
                        </h4>
                    </div>

                    <form action="{{ route($routes['update'], $model) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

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
                                        @include('admin.layouts.partials.form-field', ['fieldName' => $fieldName, 'fieldConfig' => $fieldConfig, 'oldValue' => old($fieldName, $model->$fieldName ?? null), 'model' => $model])
                                    @endforeach
                                </div>

                                <div class="col-lg-6">
                                    @foreach($rightFields as $fieldName => $fieldConfig)
                                        @include('admin.layouts.partials.form-field', ['fieldName' => $fieldName, 'fieldConfig' => $fieldConfig, 'oldValue' => old($fieldName, $model->$fieldName ?? null), 'model' => $model])
                                    @endforeach
                                </div>
                            </div>
                            @else
                            <div class="row">
                                <div class="col-12">
                                    @foreach($fields as $fieldName => $fieldConfig)
                                        @include('admin.layouts.partials.form-field', ['fieldName' => $fieldName, 'fieldConfig' => $fieldConfig, 'oldValue' => old($fieldName, $model->$fieldName ?? null), 'model' => $model])
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            <hr class="my-4">

                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group mb-4">
                                        <label class="form-label fw-semibold text-dark">{{ $createdLabel ?? 'Created At' }}</label>
                                        <input type="text" class="form-control bg-light"
                                               value="{{ $model->created_at->format('M d, Y \a\t h:i A') }}" readonly>
                                        <small class="text-muted">This field cannot be modified</small>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group mb-4">
                                        <label class="form-label fw-semibold text-dark">{{ $updatedLabel ?? 'Last Updated' }}</label>
                                        <input type="text" class="form-control bg-light"
                                               value="{{ $model->updated_at->format('M d, Y \a\t h:i A') }}" readonly>
                                        <small class="text-muted">This field cannot be modified</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-light border-top-0 py-4">
                            <div class="d-flex justify-content-end gap-3">
                                <a href="{{ route($routes['index']) }}" class="btn btn-outline-secondary px-4">
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    {{ $submitLabel ?? 'Update' }}
                                </button>
                            </div>
                        </div>
                    </form>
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
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #ffffff;
        }

        .form-control:focus {
            border-color: #007bff;
            border-width: 4px;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.15);
            background-color: #ffffff;
            outline: none;
        }

        .form-control.bg-light {
            background-color: #f8f9fa !important;
            border-color: #dee2e6;
            opacity: 0.8;
        }

        .form-control::placeholder {
            color: #adb5bd;
            font-style: italic;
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

        .btn-outline-info {
            border-color: #17a2b8;
            color: #17a2b8;
        }

        .btn-outline-info:hover {
            background-color: #17a2b8;
            border-color: #17a2b8;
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

        hr {
            border: 0;
            height: 1px;
            background: linear-gradient(to right, transparent, #dee2e6, transparent);
        }
    </style>
@endpush