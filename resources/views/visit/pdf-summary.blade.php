<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $pet['name'] }}'s Visit Summary: {{ $consult['date'] }}</title>

    <style>
        @page { margin-top: 120px; margin-bottom: 120px}
        header { position: fixed; left: 0px; top: 0px; right: 0px; }
        footer { position: fixed; left: 0px; bottom: 0px; right: 0px;}

        .header {
            display: inline-block;
        }
        .header img {
            width:200px;
            height:200px;
            border-radius:100px;
            float: left;
        }
        .header .title {
            font-family: Bely;
            font-style: italic;
            font-weight: normal;
            color: #000000;
            font-size: 80px !important;
            margin: 50px;
            float: left;
        }

        .clear {
            clear: both;
        }

        .footer {
            font-family: Sofia Pro;
            font-style: normal;
            font-weight: normal;
            font-size: 40px;
            color: #000000;
        }

        .footer .location {
            margin-left: 50px;
            padding-bottom: 40px;
        }

        .side-left {
            position: fixed; left: 0px; top: 200px;
            padding: 20px 0;
            width: 400px;
        }
        .side-left p{
            font-family: Sofia Pro;
            font-style: normal;
            font-weight: normal;
            font-size: 40px;
            color: #000000;
        }
        .side-left p .title{
            font-family: Sofia Pro;
            font-style: normal;
            font-weight: normal;
            font-size: 40px;
            color: #585858;
        }

        .main {
            margin-top: 250px;
            margin-bottom: 0;
            margin-left: 450px;
        }
        .main h2 {
            font-family: Bely;
            font-style: italic;
            font-weight: normal;
            font-size: 80px;
            color: #000000;
        }
        .main p {
            font-family: Sofia Pro;
            font-style: normal;
            font-weight: normal;
            font-size: 50px;
            color: #000000;
        }
    </style>
</head>

<body>
    <header class="header">
        <div class="header">
        <img src="{{ $pet['image'] }}" alt="{{ $pet['name'] }}">
        <span class="title">{{ $pet['name'] }}'s Visit Summary: {{ $consult['date'] }}</span>
        <div class="clear"></div>
        </div>
    </header>
    <footer>
        <div class="footer">
        @if(config('frontend.logo_url'))
            <img src="{{ config('frontend.logo_url') }}" height="50px">
        @endif
        <span class="location"> {{ $location }}</span>
        <div class="clear"></div>
        </div>
    </footer>

    <main>
        <div class="side-left">
            <p>
                <span class="title">ID: {{ $pet['microchip_id'] }}</span><br>
                {{ $pet['name'] }}
            </p>
            <p>
                <span class="title">Date & Time</span><br>
                {{ $appointment['date'] }}
            </p>
            <p>
                <span class="title">Reason for Visit</span><br>
                {{ $appointment['type']['name'] }}
            </p>
            <p>
                <span class="title">Vet</span><br>
                {{ $consult['vet']['name'] }}
            </p>
        </div>
        <div class="main">
            <h2>Treatment Plan</h2>
            <p>
                @if (count($consult['pet_problems']) > 0)
                    @foreach ($consult['pet_problems'] as $problem)
                        {{ $problem['name'] }} <br>
                    @endforeach
                @endif
            </p>

            <h2>Medications</h2>
            <p>
                @if (isset($consult['prescription']['items'] ))
                @foreach ($consult['prescription']['items'] as $item)
                    {{ $item['product']['name'] }} - {{ $item['instructions'] }} <br>
                @endforeach
                @endif
            </p>

            <h2>Future Appointments</h2>
            <p>
                @foreach ($future_appointments as $future_appointment)
                    {{ $future_appointment['date'] }} <strong>*</strong> {{ $future_appointment['type'] }} <br>
                @endforeach
            </p>

            <h2>Notes</h2>
            <p>{{ $appointment['description'] }}</p>

{{--            <h2>Resources</h2>--}}
{{--            <p>---------</p>--}}
        </div>
        <div class="clear"></div>
    </main>
</body>

</html>
