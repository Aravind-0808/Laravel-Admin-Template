@extends('admin.layouts.create')

@php
    $title = 'Create User';
    $header = 'Create New User';
    $subheader = 'Add a new user to the system';
    $backLabel = 'Users';
    $formTitle = 'User Information';
    $submitLabel = 'Create User';

    $routes = [
        'store' => 'admin.users.store',
        'index' => 'admin.users.index',
    ];

    $fields = [
        'name' => [
            'type' => 'text',
            'label' => 'Full Name',
            'required' => true,
            'placeholder' => 'Enter full name'
        ],
        'email' => [
            'type' => 'email',
            'label' => 'Email Address',
            'required' => true,
            'placeholder' => 'Enter email address'
        ],
        'password' => [
            'type' => 'password',
            'label' => 'Password',
            'required' => true,
            'placeholder' => 'Enter password'
        ],
        'password_confirmation' => [
            'type' => 'password',
            'label' => 'Confirm Password',
            'required' => true,
            'placeholder' => 'Confirm password'
        ],
        'role_id' => [
            'type' => 'select',
            'label' => 'User Role',
            'required' => true,
            'empty_option' => 'Select a role'
        ],
        'status' => [
            'type' => 'select',
            'label' => 'Account Status',
            'required' => true,
            'empty_option' => 'Select status'
        ],
    ];

    $selectOptions = [
        'role_id' => $roles->pluck('name', 'id')->toArray(),
        'status' => [
            1 => 'Active',
            0 => 'Inactive',
        ],
    ];
@endphp