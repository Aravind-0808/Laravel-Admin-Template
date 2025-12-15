@extends('admin.layouts.edit')

@php
    $title = 'Edit User';
    $header = 'Edit User';
    $subheader = 'Update user information and settings';
    $backLabel = 'Users';
    $formTitle = 'Edit User Information';
    $submitLabel = 'Update User';
    $modelLabel = 'User';
    $createdLabel = 'Account Created';
    $updatedLabel = 'Last Updated';

    $model = $user;

    $routes = [
        'update' => 'admin.users.update',
        'show' => 'admin.users.show',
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
            'label' => 'New Password',
            'required' => false,
            'placeholder' => 'Enter new password',
            'help' => '(leave blank to keep current password)'
        ],
        'password_confirmation' => [
            'type' => 'password',
            'label' => 'Confirm New Password',
            'required' => false,
            'placeholder' => 'Confirm new password'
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