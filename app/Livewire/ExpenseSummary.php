<?php

namespace App\Livewire;

use Livewire\Component;

class ExpenseSummary extends Component
{
    public int $income = 75000;
    public int $expenses = 28000;
    public int $expenseAmount = 0;
    public int $incomeAmount = 0;
    public function addExpense(): void
    {
        $this->validate([
            'expenseAmount' => [
                'required',
                'integer',
                'min:1',
                'max:10000000',
            ],
        ]);

        $this->expenses += $this->expenseAmount;

        $this->reset('expenseAmount');
    }

    public function addIncome(): void
    {
        $this->validate([
            'incomeAmount' => [
                'required',
                'integer',
                'min:1',
                'max:100000000',
            ]
        ]);

        $this->income += $this->incomeAmount;

        $this->reset('incomeAmount');
    }

    public function resetSummary(): void
    {
        $this->reset();

        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.expense-summary',[
            'balance' => $this->income - $this->expenses,
            'expensePercent' => $this->expenses/$this->income * 100,
        ]);
    }
}
