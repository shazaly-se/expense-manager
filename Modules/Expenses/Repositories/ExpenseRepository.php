<?php

namespace Modules\Expenses\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Modules\Expenses\Models\Expense;

class ExpenseRepository implements ExpenseRepositoryInterface
{
      public function get(?int $perPage = 15, ?string $category = null, ?string $startDate = null, ?string $endDate = null): LengthAwarePaginator
    {
        $query = Expense::query();
        
        
       if ($category) {
        $validCategories = \Modules\Expenses\Enums\ExpenseCategory::values();
        if (in_array($category, $validCategories)) {
            $query->where('category', $category);
        }
    }
        
        if ($startDate) {
            $query->where('expense_date', '>=', $startDate);
        }
        
        if ($endDate) {
            $query->where('expense_date', '<=', $endDate);
        }
        
        return $perPage 
            ? $query->latest()->paginate($perPage)
            : $query->latest()->paginate(Expense::count()); 
    }
    public function find(string $id): ?Expense
    {
        return Expense::find($id);
    }

    public function create(array $data): Expense
    {
        return Expense::create($data);
    }

    public function update(Expense $expense, array $data): bool
    {
        return $expense->update($data);
    }

    public function delete(Expense $expense): bool
    {
        return $expense->delete();
    }


}