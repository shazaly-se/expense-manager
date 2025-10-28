<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Notification</title>
    
</head>
<body>
    <p>A new expense has been created:</p>
    <ul>
        <li><strong>Title:</strong> {{ $expense->title }}</li>
        <li><strong>Amount:</strong> ${{ number_format($expense->amount, 2) }}</li>
        <li><strong>Date:</strong> {{ $expense->expense_date }}</li>
        <li><strong>Description:</strong> {{ $expense->notes }}</li>
</body>
</html>