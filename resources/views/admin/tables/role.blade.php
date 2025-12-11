@extends('admin.layouts.app')

@php
    $title = 'Roles Table';
    $header = 'Roles Management';
    $tableTitle = 'Roles List';
    $addButton = 'Add New Role';

    $columns = ['ID', 'Name'];

    $fields = [
        'id' => 'text',
        'name' => 'text',
    ];

    $data = $roles;

    $routes = [
        'index' => 'roles.index',
        'create' => 'roles.store',
        'edit' => 'roles.update',
        'view' => 'roles.show',
        'delete' => 'roles.destroy',
    ];

    $actions = [
        'add' => true,
        'view' => true,
        'edit' => true,
        'delete' => true
    ];

    $allowedActions = [];
    foreach ($actions as $action => $isAllowed) {
        if ($isAllowed) {
            $allowedActions[] = $action;
        }
    }
@endphp