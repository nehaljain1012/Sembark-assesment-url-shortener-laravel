<x-app-layout>
    <x-slot name="header">
        <h2>Dashboard</h2>
    </x-slot>

    <div style="padding: 50px;">
        <div style="max-width: 800px; margin: 0 auto; background: white; padding: 30px;">
            <h3 style="font-size: 20px; margin-bottom: 20px;">Welcome, {{ $user->name }}</h3>
            
            <div style="margin-bottom: 30px;">
                <p><strong>Role:</strong> {{ $user->role->name }}</p>
                @if($user->company)
                    <p><strong>Company:</strong> {{ $user->company->name }}</p>
                @else
                    <p><strong>Company:</strong> None (SuperAdmin)</p>
                @endif
            </div>

            <div>
                @if($user->isSuperAdmin())
                    <a href="{{ route('companies.create') }}" style="background: blue; color: white; padding: 10px 20px; text-decoration: none; display: inline-block;">Create New Company</a>
                @endif

                @if($user->isSales() || $user->isManager())
                    <a href="{{ route('short-urls.create') }}" style="background: green; color: white; padding: 10px 20px; text-decoration: none; display: inline-block; margin-right: 10px;">Create Short URL</a>
                    <a href="{{ route('short-urls.index') }}" style="background: gray; color: white; padding: 10px 20px; text-decoration: none; display: inline-block;">View URLs</a>
                @endif

                @if($user->isAdmin() || $user->isMember())
                    <a href="{{ route('short-urls.index') }}" style="background: gray; color: white; padding: 10px 20px; text-decoration: none; display: inline-block;">View URLs</a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>