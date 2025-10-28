<?php

namespace Modules\Expenses\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use Modules\Expenses\Events\ExpenseCreated;
use Modules\Expenses\Events\ExpenseUpdated;
use Modules\Expenses\Mail\ExpenseNotification;
use Illuminate\Support\Facades\Log;
class SendExpenseNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle($event): void
    {

       $expense = $event->expense;
        
        Mail::to('example@gmail.com')
            ->send(new ExpenseNotification($expense, 'created'));
    }

    
}