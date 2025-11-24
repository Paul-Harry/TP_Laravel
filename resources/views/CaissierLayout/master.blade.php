<!DOCTYPE html>
<html>
  <head>
    <title>@yield('title', 'MCB Bank')</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('front_end/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('front_end/css/custom.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('front_end/font-awesome/css/font-awesome.min.css') }}">
    <script src="{{ asset('js/jquery-3.2.1.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>

    <script type="text/javascript">
      $(function () {
        $('[data-toggle="tooltip"]').tooltip()
      });
    </script>
  </head>

  <body style="background:#96D678;background-size: 100%">
    @include('CaissierLayout.header')

    <div class="container mt-5 pt-4">
        @yield('content')
    </div>
  </body>
</html>
