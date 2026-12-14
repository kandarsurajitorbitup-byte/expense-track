<div x-data="{ showForm: false }"
     class="space-y-6">

    {{-- Financial summary --}}

    <div class="grid gap-4 sm:grid-cols-3">

        <article class="rounded-xl border border-slate-200
                        bg-white p-6 shadow-sm">

            <p class="text-sm text-slate-500">
                Total Income
            </p>

            <h2 class="mt-2 text-2xl font-bold text-green-600">
                ₹{{ number_format($income, 2) }}
            </h2>

        </article>

        <article class="rounded-xl border border-slate-200
                        bg-white p-6 shadow-sm">

            <p class="text-sm text-slate-500">
                Total Expenses
            </p>

            <h2 class="mt-2 text-2xl font-bold text-red-600">
                ₹{{ number_format($expenses, 2) }}
            </h2>

        </article>

        <article class="rounded-xl border border-slate-200
                        bg-white p-6 shadow-sm">

            <p class="text-sm text-slate-500">
                Available Balance
            </p>

            <h2 @class([
                'mt-2 text-2xl font-bold',
                'text-blue-600' => $balance >= 0,
                'text-red-600' => $balance < 0,
            ])>
                ₹{{ number_format($balance, 2) }}
            </h2>

        </article>

    </div>

    {{-- Expense controls --}}

    <div class="rounded-xl border border-slate-200
                bg-white p-6 shadow-sm">

        <div class="flex flex-wrap items-center
                    justify-between gap-3">

            <h2 class="text-lg font-semibold">
                Manage Expenses
            </h2>

            <div class="flex flex-wrap gap-2">

                <button type="button"
                        @click="showForm = !showForm"
                        class="rounded-lg bg-brand-600 px-4 py-2
                               text-sm font-medium text-white
                               hover:bg-brand-700">

                    <span x-text="showForm
                        ? 'Hide Form'
                        : 'Add Expense'">
                    </span>

                </button>

                <button type="button"
                        wire:click="resetSummary"
                        wire:loading.attr="disabled"
                        class="rounded-lg border border-slate-300
                               px-4 py-2 text-sm
                               hover:bg-slate-100">

                    Reset

                </button>

            </div>

        </div>

        {{-- Expense form --}}

        <div x-show="showForm"
             x-transition
             x-cloak
             class="mt-6 border-t border-slate-200 pt-6">

            <form wire:submit="addExpense"
                  class="max-w-md space-y-4">

                <div>

                    <label for="expenseAmount"
                           class="mb-2 block text-sm font-medium">

                        Expense Amount (₹)

                    </label>

                    <input type="number"
                           id="expenseAmount"
                           wire:model="expenseAmount"
                           min="1"
                           max="1000000"
                           step="1"
                           required
                           class="w-full rounded-lg border
                                  border-slate-300 px-4 py-3
                                  focus:border-brand-600
                                  focus:outline-none">

                    @error('expenseAmount')

                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

                <button type="submit"
                        wire:loading.attr="disabled"
                        wire:target="addExpense"
                        class="rounded-lg bg-green-600 px-5 py-3
                               text-sm font-medium text-white
                               hover:bg-green-700
                               disabled:opacity-50">

                    <span wire:loading.remove
                          wire:target="addExpense">

                        Save Expense

                    </span>

                    <span wire:loading
                          wire:target="addExpense">

                        Saving...

                    </span>

                </button>

            </form>

        </div>

    </div>

    <p class="text-sm text-slate-500">
        Learning preview. Changes are not stored in the database.
    </p>

</div>
