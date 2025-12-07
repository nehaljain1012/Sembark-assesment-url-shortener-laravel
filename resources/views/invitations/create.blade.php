<x-app-layout>
    <x-slot name="header">
        <h2>Invite User</h2>
    </x-slot>

    <div style="padding: 50px;">
        <div style="max-width: 600px; margin: 0 auto; background: white; padding: 30px; border: 1px solid #ddd;">
            
            @if ($errors->any())
                <div style="background: #ffcccc; padding: 15px; margin-bottom: 20px; border: 1px solid red;">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div style="background: #ccffcc; padding: 15px; margin-bottom: 20px; border: 1px solid green;">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('invitations.send') }}">
                @csrf

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: bold;">Email</label>
                    <input type="email" name="email" style="width: 100%; padding: 10px; border: 1px solid #ccc;" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: bold;">Role</label>
                    <select name="role_id" style="width: 100%; padding: 10px; border: 1px solid #ccc;" required>
                        @foreach($roles as $role)
                            @if($role->name !== 'SuperAdmin')
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <button type="submit" style="background: blue; color: white; padding: 10px 20px; border: none; cursor: pointer;">Send Invitation</button>
                <a href="{{ route('dashboard') }}" style="background: gray; color: white; padding: 10px 20px; text-decoration: none; margin-left: 10px;">Cancel</a>
            </form>
        </div>
    </div>
</x-app-layout>