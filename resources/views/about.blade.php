@extends('layouts.app')

@section('title', 'About | ExpenseTrack')

@php
  // $amount = "1500";
  // var_dump($amount == 1500);
  // var_dump($amount === 1500);
  // echo gettype($amount);

  // $type = 'income';

  // switch ($type) {
  //   case 'income':
  //     $color = 'green';
  //     break;
  //   case 'expense':
  //     $color = 'red';
  //     break;
  //   default:
  //     $color = 'gray';
  // }

  // $color = match ($type) {
  //   'income' => 'green',
  //   'expense' => 'red',
  //   default => 'gray',
  // };

  // var_dump($color);

  // $transaction = [
  //   'title' => 'Internet Bill',
  //   'amount' => 1500,
  //   'type' => 'expense',
  // ];

  // // echo $transaction['title'];

  // [
  //   'title' => $title,
  //   'amount' => $amount,
  // ] = $transaction;

  // echo $title;
  // echo $amount;
  // echo $type;

  // $default = [
  //   'currency' => 'INR',
  //   'type' => 'expense',
  // ];

  // $transaction = [
  //   ...$default,
  //   'title' => 'Internet Bill',
  //   'amount' => 1500,
  // ];

  // print_r($transaction);

  // function formatCurrency(
  //   int|float $amount,
  //   string $currency = '₹',
  //   int $decimal = 2
  // ){
  //   return $currency . number_format(
  //     $amount, 
  //     $decimal
  //   );
  // }

  // // echo formatCurrency(1500, '₹', 2);

  // echo formatCurrency(
  //   amount: 1500,
  //   decimal: 0
  // )

  // function calculateTotal(int ...$amounts):int
  // {
  //   return array_sum($amounts);
  // }

  // echo calculateTotal(100,200,300);

  // $calculateBalance = function(
  //   int $income,
  //   int $expense,
  // ): int
  // {
  //   return $income - $expense;
  // };

  // echo $calculateBalance(5000, 1700);

  // $taxRate = 18;

  // $calculateTax = function(
  //   float $amount
  // ) use($taxRate) : float{
  //   return $amount * $taxRate / 100;
  // };

  // echo $calculateTax(1500);

  // $count = 0;

  // $increment = function() use (&$count) {
  //   $count++;
  // };

  // $increment();
  // $increment();

  // echo $count;

  // $calculateTax = fn(float $amount): float => $amount * 0.18;

  // $taxRate = 18;

  // $calculateTax = fn (float $amount): float => $amount * $taxRate /100;

  // $transaction = collect([
  //   ['type' => 'income', 'amount' => 5000],
  //   ['type' => 'expense', 'amount' => 1500],
  //   ['type' => 'expense', 'amount' => 2500],
  // ]);

  // // $expenses = $transaction->filter(
  // //   fn ($transaction) => $transaction['type'] === 'expense' 
  // // );

  // // $total = $expenses->sum('amount');

  // // echo $total;

  // $total = $transaction
  //   ->where('type', 'expense')
  //   ->sum('amount');

  // echo $total;

  // class Transaction 
  // {
  //   public string $title;
  //   public int $amount;

  //   public function display(): string
  //   {
  //     return $this->title . ': ₹' . $this->amount;
  //   }
  // }

  // $transaction1 = new Transaction();

  // $transaction1->title = 'internet Bill';
  // $transaction1->amount = 1500;

  // echo $transaction1->display();
  
  // $transaction2 = new Transaction();
  
  // $transaction2->title = 'Food';
  // $transaction2->amount = 2500;
  
  // echo $transaction2->display();

  // class Transaction
  // {
  //   public string $title;

  //   public int $amount;

  //   public function __construct(
  //     string $title,
  //     int $amount
  //   ){
  //     $this->title = $title;
  //     $this->amount = $amount;
  //   }
  // }

  // class Wallet
  // {
  //   private int $balance = 50000;

  //   public function deposit(int $amount): void
  //   {
  //     if($amount < 0){
  //       throw new InvalidArgumentException(
  //         'Amount must be positive.'
  //       );
  //     }
  //     $this->balance += $amount;
  //   }

  //   public function withdraw(int $amount): void
  //   {
  //     if($amount < 0){
  //       throw new InvalidArgumentException(
  //         'Amount must be positive.'
  //       );
  //     }
  //     $this->balance -= $amount;
  //   }

  //   public function getBalance(): int
  //   {
  //     return $this->balance;
  //   }
  // }

  // $wallet = new Wallet();

  // $wallet->deposit(100);
  // $wallet->withdraw(500);

  // // $wallet->balance = -9999999;

  // echo $wallet->getBalance();

  class Transaction
  {
    public function __construct(
      protected string $title,
      protected int $amount
    ){}

    public function getAmount():int
    {
      return $this->amount;
    }

    public function
  }

  class Expense extends Transaction
  {
    public function getType(): string
    {
      return 'expense';
    }
  }

  class Income extends Transaction
  {
    public function getType(): string
    {
      return 'income';
    }
  }

@endphp

@section('content')
  <div class="mb-8">
    <h1 class="text-3xl font-bold tracking-tight">
      About | ExpenseTrack
    </h1>

    <p class="mt-2 text-slate-500">
      Manage your income and expenses.Manage your income and expenses.Manage your income and expenses.
    </p>
  </div>

  <div x-data="{
          quantity: 1,
          price: 1000,
          get total(){
            return this.quantity * this.price;
          }
        }">
    {{-- Alpine.js expense calculator --}}

    <div x-transition x-cloak class="mt-6 border-t border-slate-200 pt-6">

      <div @click.prevent class="max-w-md space-y-4">

        <div>

          <label for="quantity" class="mb-2 block text-sm font-medium">
            Quantity
          </label>

          <input x-model="quantity" type="number" id="quantity" min="1" max="1000000" step="1" required class="w-full rounded-lg border
                border-slate-300 px-4 py-3
                focus:border-brand-600
                focus:outline-none">

          @error('quantity')

            <p class="mt-2 text-sm text-red-600">
              {{ $message }}
            </p>

          @enderror

        </div>

        <div>

          <label for="quantity" class="mb-2 block text-sm font-medium">
            Unit price (₹)
          </label>

          <input x-model="price" type="number" id="price" min="1" max="1000000" step="1" required class="w-full rounded-lg border
                border-slate-300 px-4 py-3
                focus:border-brand-600
                focus:outline-none">

          @error('price')

            <p class="mt-2 text-sm text-red-600">
              {{ $message }}
            </p>

          @enderror

        </div>

        <div>
          <p>Calculated total</p>
          <h3 x-text="total">₹3,000.00</h3>
          <p>Implement this calculation without a Livewire request.</p>
        </div>

      </div>

    </div>
  </div>
@endsection