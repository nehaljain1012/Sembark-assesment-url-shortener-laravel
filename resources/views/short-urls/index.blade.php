<x-app-layout>
    <x-slot name="header">
        <h2>Short URLs</h2>
    </x-slot>

    <div style="padding: 50px;">
        <div style="max-width: 1200px; margin: 0 auto; background: white; padding: 30px;">
            
            @if(session('success'))
                <div style="background: #ccffcc; padding: 15px; margin-bottom: 20px; border: 1px solid green;">
                    {{ session('success') }}
                </div>
            @endif

            @if(auth()->user()->isSales() || auth()->user()->isManager())
                <a href="{{ route('short-urls.create') }}" style="background: green; color: white; padding: 10px 20px; text-decoration: none; display: inline-block; margin-bottom: 20px;">Create New Short URL</a>
            @endif

            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f0f0f0;">
                        <th style="border: 1px solid #ccc; padding: 10px;">Short Code</th>
                        <th style="border: 1px solid #ccc; padding: 10px;">Original URL</th>
                        <th style="border: 1px solid #ccc; padding: 10px;">Created By</th>
                        <th style="border: 1px solid #ccc; padding: 10px;">Company</th>
                        <th style="border: 1px solid #ccc; padding: 10px;">Clicks</th>
                        <th style="border: 1px solid #ccc; padding: 10px;">Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shortUrls as $url)
                        <tr>
                            <td style="border: 1px solid #ccc; padding: 10px;">
                                <a href="{{ route('short-url.redirect', $url->short_code) }}" style="color: blue;">
                                    {{ $url->short_code }}
                                </a>
                            </td>
                            <td style="border: 1px solid #ccc; padding: 10px;">{{ $url->original_url }}</td>
                            <td style="border: 1px solid #ccc; padding: 10px;">{{ $url->user->name }}</td>
                            <td style="border: 1px solid #ccc; padding: 10px;">{{ $url->company->name }}</td>
                            <td style="border: 1px solid #ccc; padding: 10px;">{{ $url->clicks }}</td>
                            <td style="border: 1px solid #ccc; padding: 10px;">{{ $url->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="border: 1px solid #ccc; padding: 10px; text-align: center; color: gray;">No short URLs found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>