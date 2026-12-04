<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Haythem Aljane - Web Developer, UI/UX Designer & Community Leader working remotely worldwide">
    <meta name="keywords" content="web development, UI/UX, portfolio, freelance, Laravel, React, remote, Europe, USA">
    <meta name="author" content="Haythem Aljane">
    <title>@yield('title', config('app.name', 'Haythem Aljane'))</title>
    <link rel="icon" href="/favicon.ico" sizes="48x48">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <!-- External links -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('public/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('public/css/portfolio.css') }}" rel="stylesheet">
    <link href="{{ asset('public/css/blogs.css') }}" rel="stylesheet">
    <link href="{{ asset('public/css/contact.css') }}" rel="stylesheet">
    <link href="{{ asset('public/css/userLogin.css') }}" rel="stylesheet">
</head>
<div id="fb-root"></div>
<script async defer crossorigin="anonymous" 
    src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v12.0" 
    nonce="xfDkbYvc">
</script>
<body>
    
    @include('inc.navbar')
    @include('inc.wavy')
    <div class="page-content">
        @include('inc.messages')
        @yield('content')
        @yield('ck-editor') 
    </div>

    <!--//// section footer ////-->
    @include('inc.footer')
    
    <!-- Scripts -->

    <script src="{{ asset('public/js/app.js') }}"></script>
    <script>
        function toggleMenu(){
            const menuToggle = document.querySelector('.menuToggle');
            const navigation = document.querySelector('.navigation');
            menuToggle.classList.toggle('active');
            navigation.classList.toggle('active');
        }
        
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }

        // function for managing the opening window

        let links = document.querySelectorAll(".new_Window");
        links.forEach(function(link){
            link.setAttribute("target", "_blank");
            // Keep any existing rel (e.g. nofollow) and add noopener noreferrer.
            link.relList.add("noopener", "noreferrer");
        });


    </script>
    

</body>
</html>
