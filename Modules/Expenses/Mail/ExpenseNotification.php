<?php

namespace Modules\Expenses\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Modules\Expenses\Models\Expense;

class ExpenseNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $expense;
    public $action;

    public function __construct(Expense $expense, string $action)
    {
        $this->expense = $expense;
        $this->action = $action;
    }

    public function build()
    {
        $subject ="Expense : {$this->expense->title}";

        return $this->subject($subject)
                    ->view('expenses::emails.expense-notification')
                    ->with([
                        'expense' => $this->expense,
                        
                    ]);
    }
}