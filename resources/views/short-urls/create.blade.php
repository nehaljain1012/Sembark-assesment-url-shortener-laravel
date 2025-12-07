<x-app-layout>
    <x-slot name="header">
        <h2>Create Short URL</h2>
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

            <form method="POST" action="{{ route('short-urls.store') }}">
                @csrf

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: bold;">Original URL</label>
                    <input type="url" name="original_url" style="width: 100%; padding: 10px; border: 1px solid #ccc;" placeholder="https://example.com" required>
                </div>

                <button type="submit" style="background: green; color: white; padding: 10px 20px; border: none; cursor: pointer;">Create Short URL</button>
                <a href="{{ route('short-urls.index') }}" style="background: gray; color: white; padding: 10px 20px; text-decoration: none; margin-left: 10px;">Cancel</a>
            </form>
        </div>
    </div>
</x-app-layout>