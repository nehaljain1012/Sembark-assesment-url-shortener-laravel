<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create New Company
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('companies.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Company Name</label>
                            <input type="text" name="company_name" class="shadow border rounded w-full py-2 px-3" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Admin Name</label>
                            <input type="text" name="admin_name" class="shadow border rounded w-full py-2 px-3" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Admin Email</label>
                            <input type="email" name="admin_email" class="shadow border rounded w-full py-2 px-3" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Admin Password</label>
                            <input type="password" name="admin_password" class="shadow border rounded w-full py-2 px-3" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Confirm Password</label>
                            <input type="password" name="admin_password_confirmation" class="shadow border rounded w-full py-2 px-3" required>
                        </div>

                        <button type="submit" style="background: blue; color: white; padding: 10px 20px; border: none; cursor: pointer;">Create Company</button>
                        <a href="{{ route('dashboard') }}" style="background: gray; color: white; padding: 10px 20px; text-decoration: none; margin-left: 10px;">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>