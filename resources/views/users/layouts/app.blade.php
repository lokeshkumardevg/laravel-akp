@include('users.layouts.header')
@include('users.layouts.sidebar')
<div id="content" class="p-4 p-md-5">
    @include('users.layouts.headermenu')
    @yield('content')
    @include('users.layouts.footer')