<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>{{ $pet['name'] }}'s Vaccination Record</title>

        <style>
            @page { margin-top: 120px; margin-bottom: 120px}
            header { position: fixed; left: 0px; top: 0px; right: 0px; }
            footer { position: fixed; left: 0px; bottom: 0px; right: 0px;}

            .header {
                display: inline-block;
                margin-top: 50px;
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
                margin-top: 0px;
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

            table {
                border-collapse: separate;
                border-spacing: 0;
                border: 1px solid #F4E8DA;
                font-size: 48px;
            }
            table thead tr td {
                font-size: 48px;
                color: #585858;
            }

            table tbody tr td .notes {
                color: #D15428;
            }

            table tbody tr td .empty {
                color: #655D57;
                text-align: center;
            }

            table tbody tr td .subtitle {
                font-size: 54px;
            }

            table tr.border-top td {
                border-top: 1px solid #F4E8DA;
            }

            table th, td {
                padding: 60px 30px;
            }
        </style>
    </head>

    <body>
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
            <div class="header">
                <img src="{{ $pet['image'] }}" alt="{{ $pet['name'] }}">
                <span class="title">{{ $pet['name'] }}'s Vaccination Record</span>
                <div class="clear"></div>
            </div>

            <div class="side-left">
                <p>
                    <span class="title">Pet Name</span><br>
                    {{ $pet['name'] }}
                </p>
                <p>
                    <span class="title">Species</span><br>
                    {{ $pet['specie'] }}
                </p>
                <p>
                    <span class="title">Breed</span><br>
                    {{ $pet['breed'] }}
                </p>
                <p>
                    <span class="title">Sex</span><br>
                    {{ $pet['sex'] }}
                </p>
                <p>
                    <span class="title">Neutered/Spayed</span><br>
                    {{ $pet['desexed'] }}
                </p>
                <p>
                    <span class="title">Date of Birth</span><br>
                    {{ $pet['birthday'] }}
                </p>
            </div>
            <div class="main">
                <table width="100%">
                    <thead>
                        <tr>
                            <td width="25%">Vaccine</td>
                            <td width="25%" align="center">Administered</td>
                            <td width="25%" align="center">Expires</td>
                            <td width="25%">Notes</td>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($vaccinations) == 0)
                            <tr class="border-top">
                                <td colspan="4" align="center"><span class="empty">No Vaccines Administered</span></td>
                            </tr>
                        @else
                            @foreach ($vaccinations as $item)
                                <tr class="border-top">
                                    <td><span class="subtitle">{{ $item['description'] }}</span></td>
                                     <td align="center">{{ $item['date_of_administration']}}</td>
                                    <td align="center">{{ $item['date_of_next_administration']}}</td>
                                    <td><span class="notes">{{ $item['notes']}}</span></td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="clear"></div>
        </main>
    </body>

</html>
