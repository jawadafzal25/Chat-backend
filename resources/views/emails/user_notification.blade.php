<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
</head>
<body>
    <h2>Hello {{ $user->name }},</h2>

    <p>
        You have been successfully registered as a
        @if($user->role === 'admin')
            <strong>Admin</strong>
        @else
            <strong>User</strong>
        @endif
        in our system.
    </p>

    <p>Your login email: {{ $user->email }}</p>

    <p>Thank you!</p>
</body>
</html>

