<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>API Reference</title>
    <?php //echo View::forge("favicons");?>

    <?php echo HTML::style('css/api_docs/css/screen.css', array('media' => 'screen'), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
    <?php //echo HTML::style('css/api_docs/css/print.css', array('media' => 'print'), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
    <?php echo HTML::style('css/api_docs/css/highlight/railscasts.css', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
    <?php echo HTML::style('css/api_docs/css/fonts.css', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
    <?php echo HTML::style('css/api_docs/css/custom.css', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
</head>
<body class="docs-layout">

<div class="main-wrapper">
    <div class="header">
        {{ HTML::image('https://dummyimage.com/140x40/cccccc/000000.png&text=Logo', null, array('class' => 'logo')) }}
        {{ HTML::image('https://dummyimage.com/40x15/cccccc/000000.png&text=API', null, array('class' => 'logo-api')) }}
    </div>
    <div class="login">
        <div class="login-form">
            <h1>Sign In</h1>

            @if ($errors->any ())

                <!-- if there are login errors, show them here -->
                <p>
                    {{ $errors->first('email') }}
                    {{ $errors->first('password') }}
                    {{ $errors->first('message') }}
                </p>

            @endif

            {{ Form::open(array('url' => URL::to('/login', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())), 'method' => 'POST', 'class' => 'test-form')) }}

            <div class="input-div">
                {{ Form::label('email', 'Email Address') }}
                {{Form::text ('email', '', array ('placeholder'=>'Email Address','maxlength'=>100))}}
            </div>

            <div class="input-div">
                {{ Form::label('password', 'Password') }}
                {{Form::password ('password', array('placeholder'=>'Password','maxlength'=>30)) }}
            </div>

            <p> {{Form::submit ('Sign In')}} </p>

            {{Form::close ()}}
        </div>
    </div>
</div>

</body>
