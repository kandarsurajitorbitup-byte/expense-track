@extends('layouts.app')

@section('title', 'Dashboard | ExpenseTrack')

@section('content')

  <div class="mb-8">
    <h1 class="text-3xl font-bold tracking-tight">
      Financial Overview
    </h1>

    <p class="mt-2 text-slate-500">
      Manage your income and expenses.
    </p>
  </div>

  <livewire:expense-summary />

@endsection