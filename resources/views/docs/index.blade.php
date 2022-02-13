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
        <?php echo HTML::script('js/api_docs/highlight.pack.js', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
        <?php echo HTML::script('js/jquery-1.11.2.min.js', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
        <?php echo HTML::script('js/api_docs/all.js', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
        <?php echo HTML::script('js/api_docs/app.js', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>

        <script>
        $(function() {
            setupLanguages(["curl"]);

            $('code.highlight').each(function(i, block) {
                hljs.highlightBlock(block);
            });
        });
        </script>
    </head>

    <body class="docs-layout">

        <div class="menu-bar">
            {{ HTML::image('https://dummyimage.com/140x40/cccccc/000000.png&text=Logo', null, array('class' => 'logo')) }}
            {{ HTML::image('https://dummyimage.com/40x15/cccccc/000000.png&text=API', null, array('class' => 'logo-api')) }}

            <div class="menu-buttons">
                <a href="/login/sign-out">Sign Out</a>
            </div>
        </div>

        <div class="main-wrapper">
            <div class="tocify-wrapper">
                <a href="/"><?php //echo HTML::image('img/projectavatar.png', null, array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure()))?></a>
                <div class="search">
                    {{ HTML::image('https://dummyimage.com/16x16/cccccc/000000.png&text=S', null, array()) }}
                    <input type="text" class="search" id="input-search" placeholder="Search">
                </div>
                <ul class="search-results"></ul>
                <div id="toc">
                </div>
            </div>
            <div class="page-wrapper">
                <div class="dark-box"></div>
                <div class="content">
                    @include('docs/intro')
                    @include('docs/endpoints')
                </div>
            </div>
        </div>

    </body>
</html>
