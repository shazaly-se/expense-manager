<?php

namespace Modules\Expenses\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Modules\Expenses\Models\Expense;
use Modules\Expenses\Repositories\ExpenseRepositoryInterface;
use Modules\Expenses\Events\ExpenseCreated;
use Modules\Expenses\Events\ExpenseUpdated;
class ExpenseService
{
    public function __construct(
        private ExpenseRepositoryInterface $expenseRepository
    ) {}

     public function getExpenses(?int $perPage = 15, ?string $category = null, ?string $startDate = null, ?string $endDate = null): LengthAwarePaginator
    {
        return $this->expenseRepository->get($perPage, $category, $startDate, $endDate);
    }

    public function getExpenseById(string $id): ?Expense
    {
        return $this->expenseRepository->find($id);
    }

    public function createExpense(array $data): Expense
    {
         $expense = $this->expenseRepository->create($data);
          event(new ExpenseCreated($expense));
          return $expense;
    }

    public function updateExpense(string $id, array $data): ?Expense
    {
        $expense = $this->expenseRepository->find($id);
        
        if (!$expense) {
            return null;
        }

        $this->expenseRepository->update($expense, $data);
        
        return $expense->fresh();
    }

    public function deleteExpense(string $id): bool
    {
        $expense = $this->expenseRepository->find($id);
        
        if (!$expense) {
            return false;
        }

        return $this->expenseRepository->delete($expense);
    }

   
}