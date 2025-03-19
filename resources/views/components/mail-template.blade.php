<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'Nuevo Correo' }}</title>

    <style>
        :root {
            --bg-color-red: #005AB8;
            --bg-color-yellow: #FECB00;
            --bg-color-blue: #005AB8;
            --bg-color-white: #F9FAFB;
            --width-container: 640px;
        }

        body {
            font-family: "MarkPro", "Inter", sans-serif;
        }

        .container {
            max-width: 620px;
            width: 100%;
            margin: 20px auto;
        }

        .header {
            width: 100%;
            height: 64px;
            background-color: #005AB8;
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
            padding-left: 64px;
        }

        .logo {
            margin-top: 15px;
            height: 40px;
        }

        .body {
            width: 100%;
            padding: 32px;
            min-height: 350px;
            background-color: #F9FAFB;
        }

        .greetings {
            font-size: 20px;
            font-weight: 700;
        }

        .center {
            text-align: center;
        }

        .btn-link {
            text-decoration: none;
            color: white;
            background-color: #005AB8;
            padding: 12px 16px;
            border-radius: 8px;
        }

        .btn-link span {
            font-weight: 600;
            color: white;
        }

        .btn-link-email {
            color: #0645AD;
            font-weight: 700;
        }

        .table {
            width: 100%;
            /* border-collapse: collapse; */
            margin-top: 20px;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>
<div>
    <div class="container">
        <div class="header">
            <img class="logo" src="{{ asset('/assets/images/logo.png') }}" alt="logo Fadesa">
        </div>
        <div class="body">
            {{ $slot }}
        </div>
    </div>
</div>

</html>
