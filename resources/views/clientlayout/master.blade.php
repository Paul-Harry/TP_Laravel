<!DOCTYPE html>
<html>
  <head>
    <title>Banking</title>
    <link rel="stylesheet" type="text/css" href="front_end/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="front_end/css/custom.css">
    <link rel="stylesheet" type="text/css" href="front_end/font-awesome/css/font-awesome.min.css">
    <script src='front_end/js/jquery-3.2.1.min.js'></script>
    <script src='front_end/js/popper.min.js'></script>
    <script src='front_end/js/bootstrap.min.js'></script>
    <script type="text/javascript">
      $(function () {
      $('[data-toggle="tooltip"]').tooltip()
    });
    </script>
  </head>
  <body style="background:#dcdfdb;background-size: 100%">


{{--Début header--}}

    @include('clientlayout/header')

    {{--Début hearder--}}



    {{--Début contenu--}}

    @yield('contenu')

    {{--Fin contenu--}}



    {{--Début footer--}}

    @include('clientlayout/footer')

    {{--Fin footer--}}



  </body>
</html>