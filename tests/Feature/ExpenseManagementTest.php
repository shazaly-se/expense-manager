<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Modules\Expenses\Enums\ExpenseCategory;
use Modules\Expenses\Models\Expense;
use Tests\TestCase;

class ExpenseManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_get_all_expenses_filtered_by_category()
    {
        
        Expense::create([
            'id' => 'test-id-1',
            'title' => 'Lunch',
            'amount' => 25.50,
            'category' => ExpenseCategory::FOOD->value,
            'expense_date' => '2024-01-15'
        ]);
        
        Expense::create([
            'id' => 'test-id-2', 
            'title' => 'Bus Ticket',
            'amount' => 5.00,
            'category' => ExpenseCategory::TRANSPORTATION->value,
            'expense_date' => '2024-01-15'
        ]);
        
        Expense::create([
            'id' => 'test-id-3',
            'title' => 'Dinner',
            'amount' => 35.00,
            'category' => ExpenseCategory::FOOD->value,
            'expense_date' => '2024-01-15'
        ]);

   
        $response = $this->getJson('/api/expenses?category=' . ExpenseCategory::FOOD->value);

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment(['category' => ExpenseCategory::FOOD->value])
            ->assertJsonMissing(['category' => ExpenseCategory::TRANSPORTATION->value]);
    }

    public function test_it_can_create_an_expense()
    {
        $expenseData = [
            'title' => 'Test Expense',
            'amount' => 99.99,
            'category' => ExpenseCategory::FOOD->value,
            'expense_date' => '2024-01-15',
            'notes' => 'Test notes for expense'
        ];

        $response = $this->postJson('/api/expenses', $expenseData);

        $response->assertStatus(Response::HTTP_CREATED)
            ->assertJson([
                'title' => 'Test Expense',
                'amount' => 99.99,
                'category' => ExpenseCategory::FOOD->value,
                'expense_date' => '2024-01-15',
                'notes' => 'Test notes for expense'
            ]);

        
        $this->assertDatabaseHas('expenses', [
            'title' => 'Test Expense',
            'amount' => 99.99,
            'category' => ExpenseCategory::FOOD->value,
        ]);
    }
}