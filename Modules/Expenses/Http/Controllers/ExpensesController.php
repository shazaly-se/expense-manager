<?php

namespace Modules\Expenses\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Modules\Expenses\Http\Requests\CreateExpenseRequest;
use Modules\Expenses\Http\Requests\UpdateExpenseRequest;
use Modules\Expenses\Http\Resources\ExpenseResource;
use Modules\Expenses\Services\ExpenseService;

/**
 * @OA\Info(
 *     title="Expenses Module API",
 *     version="1.0.0"
 * )
 */
class ExpensesController extends Controller
{
    public function __construct(private ExpenseService $expenseService) {}

    /**
     * @OA\Get(
     *     path="/api/expenses",
     *     summary="List all expenses",
     *     tags={"Expenses"},
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Number of items per page",
     *         required=false,
     *         @OA\Schema(type="integer", example=15)
     *     ),
     *     @OA\Parameter(
     *         name="category",
     *         in="query",
     *         description="Filter by category",
     *         required=false,
     *         @OA\Schema(type="string", example="Office Supplies")
     *     ),
     *     @OA\Parameter(
     *         name="start_date",
     *         in="query",
     *         description="Filter start date (YYYY-MM-DD)",
     *         required=false,
     *         @OA\Schema(type="string", format="date", example="2025-01-01")
     *     ),
     *     @OA\Parameter(
     *         name="end_date",
     *         in="query",
     *         description="Filter end date (YYYY-MM-DD)",
     *         required=false,
     *         @OA\Schema(type="string", format="date", example="2025-12-31")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of expenses",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="amount", type="number", example=99.99),
     *                 @OA\Property(property="description", type="string", example="Office supplies"),
     *                 @OA\Property(property="category", type="string", example="Office"),
     *                 @OA\Property(property="date", type="string", format="date", example="2025-01-15")
     *             )),
     *             @OA\Property(property="meta", type="object")
     *         )
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $category = $request->get('category');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        $expenses = $this->expenseService->getExpenses($perPage, $category, $startDate, $endDate);
        
        return response()->json([
            'data' => ExpenseResource::collection($expenses->items()),
            'meta' => [
                'total' => $expenses->total(),
                'per_page' => $expenses->perPage(),
                'current_page' => $expenses->currentPage(),
                'last_page' => $expenses->lastPage(),
                'filters' => [
                    'category' => $category,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ]
            ]
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/expenses",
     *     summary="Create a new expense",
     *     tags={"Expenses"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"amount", "description", "category", "date"},
     *             @OA\Property(property="amount", type="number", example=99.99),
     *             @OA\Property(property="description", type="string", example="Office supplies"),
     *             @OA\Property(property="category", type="string", example="Office"),
     *             @OA\Property(property="date", type="string", format="date", example="2025-01-15")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Expense created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="amount", type="number", example=99.99),
     *             @OA\Property(property="description", type="string", example="Office supplies"),
     *             @OA\Property(property="category", type="string", example="Office"),
     *             @OA\Property(property="date", type="string", format="date", example="2025-01-15")
     *         )
     *     )
     * )
     */
    public function store(CreateExpenseRequest $request): JsonResponse
    {
        $expense = $this->expenseService->createExpense($request->validated());
   
        return response()->json(new ExpenseResource($expense), 201);
    }

    /**
     * @OA\Get(
     *     path="/api/expenses/{id}",
     *     summary="Get a single expense",
     *     tags={"Expenses"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Expense ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Expense details",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="amount", type="number", example=99.99),
     *             @OA\Property(property="description", type="string", example="Office supplies"),
     *             @OA\Property(property="category", type="string", example="Office"),
     *             @OA\Property(property="date", type="string", format="date", example="2025-01-15")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Expense not found"
     *     )
     * )
     */
    public function show(string $id): JsonResponse
    {
        $expense = $this->expenseService->getExpenseById($id);
        
        if (!$expense) {
            return response()->json(['message' => 'Expense not found'], 404);
        }
        
        return response()->json(new ExpenseResource($expense));
    }

    /**
     * @OA\Put(
     *     path="/api/expenses/{id}",
     *     summary="Update an expense",
     *     tags={"Expenses"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Expense ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="amount", type="number", example=150.75),
     *             @OA\Property(property="description", type="string", example="Updated office supplies"),
     *             @OA\Property(property="category", type="string", example="Office"),
     *             @OA\Property(property="date", type="string", format="date", example="2025-01-20")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Expense updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="amount", type="number", example=150.75),
     *             @OA\Property(property="description", type="string", example="Updated office supplies"),
     *             @OA\Property(property="category", type="string", example="Office"),
     *             @OA\Property(property="date", type="string", format="date", example="2025-01-20")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Expense not found"
     *     )
     * )
     */
    public function update(UpdateExpenseRequest $request, string $id): JsonResponse
    {
        $expense = $this->expenseService->updateExpense($id, $request->validated());
        
        if (!$expense) {
            return response()->json(['message' => 'Expense not found'], 404);
        }
        return response()->json(new ExpenseResource($expense));
    }

    /**
     * @OA\Delete(
     *     path="/api/expenses/{id}",
     *     summary="Delete an expense",
     *     tags={"Expenses"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Expense ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=204,
     *         description="Expense deleted successfully"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Expense not found"
     *     )
     * )
     */
    public function destroy(string $id): JsonResponse
    {
        $deleted = $this->expenseService->deleteExpense($id);
        
        if (!$deleted) {
            return response()->json(['message' => 'Expense not found'], 404);
        }
        
        return response()->json(null, 204);
    }
}