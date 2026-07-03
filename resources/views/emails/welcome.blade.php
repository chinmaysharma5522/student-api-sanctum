<!DOCTYPE html>
<html>
<head>
    <title>Welcome!</title>
</head>
<body>
    <h1>Hey {{ $student->name }}! 👋</h1>
    <p>Welcome to the platform. You have been enrolled in <strong>{{ $student->course }}</strong>.</p>
    <p>Your registered email is {{ $student->email }}.</p>
    <br>
    <p>Good luck with your studies!</p>
</body>
</html>