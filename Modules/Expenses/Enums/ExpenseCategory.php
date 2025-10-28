<?php

namespace Modules\Expenses\Enums;

enum ExpenseCategory: string
{
    case FOOD = 'food';
    case TRANSPORTATION = 'transportation';
    case ENTERTAINMENT = 'entertainment';
    case UTILITIES = 'utilities';
    case HEALTHCARE = 'healthcare';
    case EDUCATION = 'education';
    case SHOPPING = 'shopping';
    case TRAVEL = 'travel';
    case OTHER = 'other';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match($this) {
            self::FOOD => 'Food',
            self::TRANSPORTATION => 'Transportation',
            self::ENTERTAINMENT => 'Entertainment',
            self::UTILITIES => 'Utilities',
            self::HEALTHCARE => 'Healthcare',
            self::EDUCATION => 'Education',
            self::SHOPPING => 'Shopping',
            self::TRAVEL => 'Travel',
            self::OTHER => 'Other',
        };
    }
}