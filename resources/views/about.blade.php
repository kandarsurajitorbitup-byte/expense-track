@extends('layouts.app')

@section('title', 'About | ExpenseTrack')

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

          <input x-model="quantity" type="number" id="quantity" min="1" max="1000000" step="1" required
            class="w-full rounded-lg border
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

          <input x-model="price" type="number" id="price" min="1" max="1000000" step="1" required
            class="w-full rounded-lg border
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