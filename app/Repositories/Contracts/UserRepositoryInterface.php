<?php

namespace App\Repositories\Contracts;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface extends RepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator;
    
    public function findByEmail(string $email): ?User;
    
    public function getActiveUsers(): Collection;
    
    public function getInactiveUsers(): Collection;
    
    public function search(string $query): Collection;
}
