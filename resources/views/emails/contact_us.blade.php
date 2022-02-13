<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
        <title>{{ $data['subject'] }}</title>
    </head>

    <body>
    <h1>Contact:</h1>
    <p>First Name: {{ $data['first_name'] }}</p>
    <p>Last Name: {{ $data['last_name'] }}</p>
    <p>Email: {{ $data['email'] }}</p>
    <p>Subject: {{ $data['subject'] }}</p>
    <p>Message: {{ $data['message'] }}</p>
    </body>
</html>
