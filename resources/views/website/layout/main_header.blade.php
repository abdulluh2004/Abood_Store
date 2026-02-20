{{-- <header class="py-5 text-white"
    style="
        background-image: url('{{ asset('storage/' . setting('contact_image')) }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        position: relative;
        height: 400px;
    ">

    <div style="position:absolute; inset:0; background: rgba(0,0,0,0.3);"></div>

    <div class="container px-4 px-lg-5 my-5 position-relative">
        <div class="text-center">
            @yield('content_main_header')
        </div>
    </div>
</header> --}}

<header class="py-5 text-white position-relative" style="height:400px; overflow:hidden;">

    <img src="@yield('image')" alt="Header Image"
        style="
            position:absolute;
            top:0;
            left:0;
            width:100%;
            height:100%;
            object-fit:cover;
            z-index:1;
        ">

    <div
        style="
        position:absolute;
        inset:0;
        background: rgba(0,0,0,0.3);
        z-index:2;
    ">
    </div>

    <div class="container px-4 px-lg-5 my-5 position-relative" style="z-index:3;">
        <div class="text-center">
            @yield('content_main_header')
        </div>
    </div>

</header>
