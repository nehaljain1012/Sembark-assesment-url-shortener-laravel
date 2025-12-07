<!DOCTYPE html>
<html>
<head>
    <title>Accept Invitation</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f5f5f5; padding: 50px;">
    <div style="max-width: 600px; margin: 0 auto; background: white; padding: 30px; border: 1px solid #ddd;">
        <h2>Accept Invitation</h2>
        
        <p>You have been invited to join <strong>{{ $invitation->company->name }}</strong> as a <strong>{{ $invitation->role->name }}</strong>.</p>

        @if ($errors->any())
            <div style="background: #ffcccc; padding: 15px; margin-bottom: 20px; border: 1px solid red;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('invitations.store', $invitation->token) }}">
            @csrf

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Email</label>
                <input type="email" value="{{ $invitation->email }}" style="width: 100%; padding: 10px; border: 1px solid #ccc; background: #f0f0f0;" readonly>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Your Name</label>
                <input type="text" name="name" style="width: 100%; padding: 10px; border: 1px solid #ccc;" required>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Password</label>
                <input type="password" name="password" style="width: 100%; padding: 10px; border: 1px solid #ccc;" required>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Confirm Password</label>
                <input type="password" name="password_confirmation" style="width: 100%; padding: 10px; border: 1px solid #ccc;" required>
            </div>

            <button type="submit" style="background: blue; color: white; padding: 10px 20px; border: none; cursor: pointer;">Accept Invitation</button>
        </form>
    </div>
</body>
</html>