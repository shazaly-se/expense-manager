<?php

/**
 * @OA\Schema(
 *     schema="Expense",
 *     type="object",
 *     required={"amount", "description", "category", "date"},
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="amount", type="number", format="float", example=99.99),
 *     @OA\Property(property="description", type="string", example="Office supplies"),
 *     @OA\Property(property="category", type="string", example="Office"),
 *     @OA\Property(property="date", type="string", format="date", example="2025-01-15"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2025-01-15T10:00:00Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2025-01-15T10:00:00Z")
 * )
 * 
 * @OA\Schema(
 *     schema="CreateExpenseRequest",
 *     type="object",
 *     required={"amount", "description", "category", "date"},
 *     @OA\Property(property="amount", type="number", format="float", example=99.99),
 *     @OA\Property(property="description", type="string", example="Office supplies"),
 *     @OA\Property(property="category", type="string", example="Office"),
 *     @OA\Property(property="date", type="string", format="date", example="2025-01-15")
 * )
 * 
 * @OA\Schema(
 *     schema="UpdateExpenseRequest",
 *     type="object",
 *     @OA\Property(property="amount", type="number", format="float", example=150.75),
 *     @OA\Property(property="description", type="string", example="Updated office supplies"),
 *     @OA\Property(property="category", type="string", example="Office"),
 *     @OA\Property(property="date", type="string", format="date", example="2025-01-20")
 * )
 */