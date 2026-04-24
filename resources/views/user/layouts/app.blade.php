<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Vortex digital services</title>
  <meta name="description" content="">
  <meta name="keywords" content="">
  @include('user.includes.head')
</head>
<body>
    @include('user.includes.header')
    @yield('content')

    @include('user.includes.footer')
    @include('user.includes.scripts')
</body>