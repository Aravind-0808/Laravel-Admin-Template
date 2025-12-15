@extends('admin.layouts.show')

@php
    $title = 'View User';
    $header = 'User Details';
    $subheader = 'View complete user information and account details';
    $backLabel = 'Users';
    $formTitle = 'User Profile Information';
    $modelLabel = 'User';
    $createdLabel = 'Account Created';
    $updatedLabel = 'Last Updated';

    $model = $user;

    $routes = [
        'edit' => 'admin.users.edit',
        'destroy' => 'admin.users.destroy',
        'index' => 'admin.users.index',
    ];

    $fields = [
        'id' => [
            'type' => 'text',
            'label' => 'User ID'
        ],
        'name' => [
            'type' => 'text',
            'label' => 'Full Name'
        ],
        'email' => [
            'type' => 'email',
            'label' => 'Email Address'
        ],
        'role' => [
            'type' => 'text',
            'label' => 'User Role'
        ],
        'status' => [
            'type' => 'select',
            'label' => 'Account Status',
            'options' => [1 => 'Active', 0 => 'Inactive']
        ],
        'email_verified_at' => [
            'type' => 'text',
            'label' => 'Email Verification'
        ],
    ];

    $values = [
        'role' => $user->role->name ?? 'No Role Assigned',
        'email_verified_at' => $user->email_verified_at ? 'Verified' : 'Not Verified',
    ];

    $selectOptions = [
        'status' => [
            1 => 'Active',
            0 => 'Inactive',
        ],
    ];
@endphp