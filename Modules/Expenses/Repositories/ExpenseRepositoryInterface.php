<?php

namespace Modules\Expenses\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Modules\Expenses\Models\Expense;

interface ExpenseRepositoryInterface
{
    public function get(?int $perPage = 15, ?string $category = null, ?string $startDate = null, ?string $endDate = null): LengthAwarePaginator;
    public function find(string $id): ?Expense;
    public function create(array $data): Expense;
    public function update(Expense $expense, array $data): bool;
    public function delete(Expense $expense): bool;
}