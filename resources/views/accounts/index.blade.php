<x-app-layout>

<x-slot name="header">
    <h2 class="text-xl font-semibold">Accounts</h2>
</x-slot>

<div x-data="{
        showAccountModal:false,
        showEditModal:false,
        editAccount:{ id:'', name:'', balance:'' }
    }"
    class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
        <h2 class="text-lg font-semibold text-gray-700">All Accounts</h2>

        <button
            @click="showAccountModal=true"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
            + Add Account
        </button>
    </div>

    <!-- TABLE -->
    <div class="bg-white p-4 rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">

            <thead class="bg-gray-50">
                <tr class="text-sm font-medium text-gray-600 uppercase">
                    <th class="px-4 py-2 text-left">Account</th>
                    <th class="px-4 py-2 text-right">Balance</th>
                    <th class="px-4 py-2 text-center">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @forelse($accounts as $account)
                <tr class="hover:bg-gray-50 transition">

                    <td class="px-4 py-3 font-medium">
                        {{ $account->name }}
                    </td>

                    <td class="px-4 py-3 text-right font-semibold
                        {{ $account->balance < 0 ? 'text-red-600' : 'text-green-600' }}">
                        ₹ {{ number_format($account->balance,2) }}
                    </td>

                    <td class="px-4 py-3">
                        <div class="flex justify-center gap-4">

                            <!-- EDIT -->
                            <button
                                @click="
                                    editAccount={
                                        id:'{{ $account->id }}',
                                        name:'{{ $account->name }}',
                                        balance:'{{ $account->balance }}'
                                    };
                                    showEditModal=true;
                                "
                                class="text-blue-600 hover:underline">
                                Edit
                            </button>

         
                        <form action="{{ route('accounts.destroy', $account->id) }}" method="get" class="inline delete-form">
                                @csrf
                                <button type="submit" class="text-red-600 hover:underline ">Delete</button>
                            </form>


                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center py-6 text-gray-500">
                        No accounts found
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>


    <!-- ADD MODAL -->
    <div x-show="showAccountModal"
         x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
         style="display:none;">

        <div @click.away="showAccountModal=false"
             class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6">

            <div class="flex justify-between mb-5">
                <h2 class="text-xl font-semibold">Add Account</h2>
                <button @click="showAccountModal=false" class="text-gray-400 text-xl">✕</button>
            </div>

            <form action="{{ route('accounts.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="text-sm font-medium">Account Name</label>
                    <input type="text" name="name" required
                           class="w-full border rounded-lg px-3 py-2 mt-1">
                </div>

                <div class="mb-5">
                    <label class="text-sm font-medium">Opening Balance</label>
                    <input type="number" step="0.01" name="balance" value="0"
                           class="w-full border rounded-lg px-3 py-2 mt-1">
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button"
                        @click="showAccountModal=false"
                        class="px-4 py-2 bg-gray-200 rounded-lg">
                        Cancel
                    </button>

                    <button class="px-5 py-2 bg-blue-600 text-white rounded-lg">
                        Save
                    </button>
                </div>
            </form>

        </div>
    </div>


    <!-- EDIT MODAL -->
    <div x-show="showEditModal"
         x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
         style="display:none;">

        <div @click.away="showEditModal=false"
             class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6">

            <div class="flex justify-between mb-5">
                <h2 class="text-xl font-semibold">Edit Account</h2>
                <button @click="showEditModal=false" class="text-gray-400 text-xl">✕</button>
            </div>

            <form :action="'/accounts/' + editAccount.id" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="text-sm font-medium">Account Name</label>
                    <input type="text" name="name"
                           x-model="editAccount.name"
                           required
                           class="w-full border rounded-lg px-3 py-2 mt-1">
                </div>

                <div class="mb-5">
                    <label class="text-sm font-medium">Balance</label>
                    <input type="number" step="0.01"
                           name="balance"
                           x-model="editAccount.balance"
                           class="w-full border rounded-lg px-3 py-2 mt-1">
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button"
                        @click="showEditModal=false"
                        class="px-4 py-2 bg-gray-200 rounded-lg">
                        Cancel
                    </button>

                    <button class="px-5 py-2 bg-blue-600 text-white rounded-lg">
                        Update
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
</x-app-layout>