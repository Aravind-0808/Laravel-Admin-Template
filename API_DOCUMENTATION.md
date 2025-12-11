# API Documentation - Laravel Admin Template

## Base URL
```
http://localhost:8000/api/v1
```

## Response Format
All API responses follow this JSON structure:

### Success Response
```json
{
    "success": true,
    "message": "Success message",
    "data": {
        // Response data
        "request": {
            // Original request parameters
        }
    }
}
```

### Error Response
```json
{
    "success": false,
    "message": "Error message",
    "errors": {
        // Error details
    }
}
```

---

## Dashboard Endpoints

### Get Dashboard Statistics
**Endpoint:** `GET /api/v1/dashboard/stats`

**Response:**
```json
{
    "success": true,
    "message": "Dashboard statistics retrieved successfully",
    "data": {
        "stats": {
            "totalUsers": 150,
            "totalRoles": 5,
            "activeUsers": 145,
            "inactiveUsers": 5
        },
        "request": {
            "timestamp": "2025-12-11 14:30:00"
        }
    }
}
```

### Get Users by Role
**Endpoint:** `GET /api/v1/dashboard/users-by-role`

**Response:**
```json
{
    "success": true,
    "message": "Users by role retrieved successfully",
    "data": {
        "data": [
            {
                "role": "admin",
                "count": 5
            },
            {
                "role": "manager",
                "count": 12
            },
            {
                "role": "customer",
                "count": 145
            }
        ],
        "request": {
            "timestamp": "2025-12-11 14:30:00"
        }
    }
}
```

### Get Monthly Registrations
**Endpoint:** `GET /api/v1/dashboard/monthly-registrations?months=12`

**Request Parameters:**
- `months` (optional): Number of months to retrieve (default: 12)

**Response:**
```json
{
    "success": true,
    "message": "Monthly registrations retrieved successfully",
    "data": {
        "data": [
            {
                "month": "Jan",
                "count": 12
            },
            {
                "month": "Feb",
                "count": 19
            },
            {
                "month": "Mar",
                "count": 15
            }
        ],
        "request": {
            "months": 12,
            "timestamp": "2025-12-11 14:30:00"
        }
    }
}
```

### Clear Dashboard Cache
**Endpoint:** `POST /api/v1/dashboard/clear-cache`

**Response:**
```json
{
    "success": true,
    "message": "Dashboard cache cleared successfully",
    "data": {
        "request": {
            "timestamp": "2025-12-11 14:30:00"
        }
    }
}
```

---

## User Endpoints

### List All Users
**Endpoint:** `GET /api/v1/users?per_page=15`

**Request Parameters:**
- `per_page` (optional): Items per page (default: 15)

**Response:**
```json
{
    "success": true,
    "message": "Users retrieved successfully",
    "data": {
        "users": [
            {
                "id": 1,
                "name": "John Doe",
                "email": "john@example.com",
                "role_id": 1,
                "status": 1,
                "created_at": "2025-01-15T10:30:00.000000Z",
                "updated_at": "2025-01-15T10:30:00.000000Z",
                "role": {
                    "id": 1,
                    "name": "admin"
                }
            },
            {
                "id": 2,
                "name": "Jane Smith",
                "email": "jane@example.com",
                "role_id": 3,
                "status": 1,
                "created_at": "2025-02-20T14:20:00.000000Z",
                "updated_at": "2025-02-20T14:20:00.000000Z",
                "role": {
                    "id": 3,
                    "name": "customer"
                }
            }
        ],
        "pagination": {
            "current_page": 1,
            "per_page": 15,
            "total": 150,
            "last_page": 10
        },
        "request": {
            "per_page": 15
        }
    }
}
```

### Create User
**Endpoint:** `POST /api/v1/users`

**Request Body:**
```json
{
    "name": "Alice Johnson",
    "email": "alice@example.com",
    "password": "SecurePass123",
    "password_confirmation": "SecurePass123",
    "role_id": 3,
    "status": 1
}
```

**Response:**
```json
{
    "success": true,
    "message": "User created successfully",
    "data": {
        "user": {
            "id": 151,
            "name": "Alice Johnson",
            "email": "alice@example.com",
            "role_id": 3,
            "status": 1,
            "created_at": "2025-12-11T14:30:00.000000Z",
            "updated_at": "2025-12-11T14:30:00.000000Z",
            "role": {
                "id": 3,
                "name": "customer"
            }
        },
        "request": {
            "name": "Alice Johnson",
            "email": "alice@example.com",
            "role_id": 3,
            "status": 1
        }
    }
}
```

**Error Response (Validation Failed):**
```json
{
    "success": false,
    "message": "The given data was invalid.",
    "errors": {
        "email": [
            "This email is already registered."
        ],
        "password": [
            "The password confirmation does not match."
        ]
    }
}
```

### Get Single User
**Endpoint:** `GET /api/v1/users/1`

**Response:**
```json
{
    "success": true,
    "message": "User retrieved successfully",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "role_id": 1,
            "status": 1,
            "created_at": "2025-01-15T10:30:00.000000Z",
            "updated_at": "2025-01-15T10:30:00.000000Z",
            "role": {
                "id": 1,
                "name": "admin"
            }
        },
        "request": {
            "id": 1
        }
    }
}
```

**Error Response (Not Found):**
```json
{
    "success": false,
    "message": "User not found",
    "errors": null
}
```

### Update User
**Endpoint:** `PUT /api/v1/users/1` or `PATCH /api/v1/users/1`

**Request Body:**
```json
{
    "name": "John Updated",
    "email": "john.updated@example.com",
    "password": "NewPass123",
    "password_confirmation": "NewPass123",
    "role_id": 1,
    "status": 1
}
```

**Response:**
```json
{
    "success": true,
    "message": "User updated successfully",
    "data": {
        "user": {
            "id": 1,
            "name": "John Updated",
            "email": "john.updated@example.com",
            "role_id": 1,
            "status": 1,
            "created_at": "2025-01-15T10:30:00.000000Z",
            "updated_at": "2025-12-11T14:45:00.000000Z",
            "role": {
                "id": 1,
                "name": "admin"
            }
        },
        "request": {
            "name": "John Updated",
            "email": "john.updated@example.com",
            "role_id": 1,
            "status": 1
        }
    }
}
```

### Delete User
**Endpoint:** `DELETE /api/v1/users/1`

**Response:**
```json
{
    "success": true,
    "message": "User deleted successfully",
    "data": {
        "deleted_user_id": 1,
        "request": {
            "id": 1
        }
    }
}
```

### Search Users
**Endpoint:** `GET /api/v1/users/search?q=john`

**Request Parameters:**
- `q` (required): Search query

**Response:**
```json
{
    "success": true,
    "message": "Search completed successfully",
    "data": {
        "users": [
            {
                "id": 1,
                "name": "John Doe",
                "email": "john@example.com",
                "role_id": 1,
                "status": 1,
                "role": {
                    "id": 1,
                    "name": "admin"
                }
            },
            {
                "id": 45,
                "name": "Johnny Smith",
                "email": "johnny@example.com",
                "role_id": 3,
                "status": 1,
                "role": {
                    "id": 3,
                    "name": "customer"
                }
            }
        ],
        "count": 2,
        "request": {
            "query": "john"
        }
    }
}
```

**Error Response (Missing Query):**
```json
{
    "success": false,
    "message": "Search query is required",
    "errors": null
}
```

### Get Active Users
**Endpoint:** `GET /api/v1/users/active`

**Response:**
```json
{
    "success": true,
    "message": "Active users retrieved successfully",
    "data": {
        "users": [
            {
                "id": 1,
                "name": "John Doe",
                "email": "john@example.com",
                "status": 1
            },
            {
                "id": 2,
                "name": "Jane Smith",
                "email": "jane@example.com",
                "status": 1
            }
        ],
        "count": 145
    }
}
```

### Toggle User Status
**Endpoint:** `PATCH /api/v1/users/1/toggle-status`

**Response:**
```json
{
    "success": true,
    "message": "User status toggled successfully",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "role_id": 1,
            "status": 0,
            "created_at": "2025-01-15T10:30:00.000000Z",
            "updated_at": "2025-12-11T15:00:00.000000Z",
            "role": {
                "id": 1,
                "name": "admin"
            }
        },
        "request": {
            "id": 1
        }
    }
}
```

---

## Role Endpoints

### List All Roles
**Endpoint:** `GET /api/v1/roles`

**Response:**
```json
{
    "success": true,
    "message": "Roles retrieved successfully",
    "data": {
        "roles": [
            {
                "id": 1,
                "name": "admin",
                "description": "Administrator role",
                "created_at": "2025-01-01T00:00:00.000000Z",
                "updated_at": "2025-01-01T00:00:00.000000Z"
            },
            {
                "id": 2,
                "name": "manager",
                "description": "Manager role",
                "created_at": "2025-01-01T00:00:00.000000Z",
                "updated_at": "2025-01-01T00:00:00.000000Z"
            },
            {
                "id": 3,
                "name": "customer",
                "description": "Customer role",
                "created_at": "2025-01-01T00:00:00.000000Z",
                "updated_at": "2025-01-01T00:00:00.000000Z"
            }
        ],
        "count": 5,
        "request": {
            "timestamp": "2025-12-11 14:30:00"
        }
    }
}
```

### Create Role
**Endpoint:** `POST /api/v1/roles`

**Request Body:**
```json
{
    "name": "supervisor",
    "description": "Supervisor role with elevated permissions"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Role created successfully",
    "data": {
        "role": {
            "id": 6,
            "name": "supervisor",
            "description": "Supervisor role with elevated permissions",
            "created_at": "2025-12-11T14:30:00.000000Z",
            "updated_at": "2025-12-11T14:30:00.000000Z"
        },
        "request": {
            "name": "supervisor",
            "description": "Supervisor role with elevated permissions"
        }
    }
}
```

**Error Response (Duplicate Name):**
```json
{
    "success": false,
    "message": "The given data was invalid.",
    "errors": {
        "name": [
            "This role name already exists."
        ]
    }
}
```

### Get Single Role
**Endpoint:** `GET /api/v1/roles/1`

**Response:**
```json
{
    "success": true,
    "message": "Role retrieved successfully",
    "data": {
        "role": {
            "id": 1,
            "name": "admin",
            "description": "Administrator role",
            "created_at": "2025-01-01T00:00:00.000000Z",
            "updated_at": "2025-01-01T00:00:00.000000Z"
        },
        "request": {
            "id": 1
        }
    }
}
```

### Update Role
**Endpoint:** `PUT /api/v1/roles/1` or `PATCH /api/v1/roles/1`

**Request Body:**
```json
{
    "name": "administrator",
    "description": "Updated administrator role"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Role updated successfully",
    "data": {
        "role": {
            "id": 1,
            "name": "administrator",
            "description": "Updated administrator role",
            "created_at": "2025-01-01T00:00:00.000000Z",
            "updated_at": "2025-12-11T14:35:00.000000Z"
        },
        "request": {
            "name": "administrator",
            "description": "Updated administrator role"
        }
    }
}
```

### Delete Role
**Endpoint:** `DELETE /api/v1/roles/1`

**Response (Success):**
```json
{
    "success": true,
    "message": "Role deleted successfully",
    "data": {
        "deleted_role_id": 1,
        "request": {
            "id": 1
        }
    }
}
```

**Error Response (Has Users):**
```json
{
    "success": false,
    "message": "Failed to delete role",
    "errors": {
        "message": "Cannot delete role with associated users"
    }
}
```

### Get Role with Users
**Endpoint:** `GET /api/v1/roles/1/users`

**Response:**
```json
{
    "success": true,
    "message": "Role with users retrieved successfully",
    "data": {
        "role": {
            "id": 1,
            "name": "admin",
            "description": "Administrator role",
            "created_at": "2025-01-01T00:00:00.000000Z",
            "updated_at": "2025-01-01T00:00:00.000000Z",
            "users": [
                {
                    "id": 1,
                    "name": "John Doe",
                    "email": "john@example.com",
                    "status": 1
                },
                {
                    "id": 5,
                    "name": "Admin User",
                    "email": "admin@example.com",
                    "status": 1
                }
            ]
        },
        "users_count": 2,
        "request": {
            "id": 1
        }
    }
}
```

---

## Health Check

### API Health Status
**Endpoint:** `GET /api/health`

**Response:**
```json
{
    "status": "healthy",
    "timestamp": "2025-12-11 14:30:00",
    "app": "Laravel Admin Template",
    "version": "v1.0.0"
}
```

---

## HTTP Status Codes

- `200 OK` - Request successful
- `201 Created` - Resource created successfully
- `400 Bad Request` - Invalid request
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - Resource not found
- `422 Unprocessable Entity` - Validation failed
- `500 Internal Server Error` - Server error

---

## Testing with cURL

### Create User Example
```bash
curl -X POST http://localhost:8000/api/v1/users \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "password": "SecurePass123",
    "password_confirmation": "SecurePass123",
    "role_id": 3,
    "status": 1
  }'
```

### Get Users Example
```bash
curl -X GET http://localhost:8000/api/v1/users?per_page=10
```

### Search Users Example
```bash
curl -X GET "http://localhost:8000/api/v1/users/search?q=john"
```

### Delete User Example
```bash
curl -X DELETE http://localhost:8000/api/v1/users/1
```
