<p>Hello {{ $name }},</p>

<p>Your account has been updated. Here are your updated details:</p>

<ul>
    <li><strong>Name:</strong> {{ $name }}</li>
    <li><strong>Employee ID:</strong> {{ $employeeId }}</li>
    <li><strong>Email:</strong> {{ $email }}</li>

    @if ($password)
        <li><strong>Password:</strong> {{ $password }}</li>
    @endif
</ul>

<p>You can log in here:</p>
<p><a href="https://taskmanager.websitescheckup.in/login">Login Page</a></p>

<p>Best regards,<br>Your Company</p>
