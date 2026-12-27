<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="assets/images/favicon.png">
  <link rel="stylesheet" href="style.css">
  <title>@yield('title')</title>
</head>
<body>
  @include('partials.header')
  @yield('content')
  @include('partials.footer')
</body>
</html>