 <!-- Google Web Fonts -->
 <link rel="preconnect" href="https://fonts.gstatic.com">
 <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
     rel="stylesheet">
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

 <!-- Font Awesome -->
 <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

 <!-- Libraries Stylesheet -->
 <link rel="stylesheet" href="{{ asset('front/lib/owlcarousel/assets/owl.carousel.min.css') }}">

 <!-- Customized Bootstrap Stylesheet -->
 <link href="{{ asset('front/css/style.css') }}" rel="stylesheet">

 {{-- for 3 levels categories drop downs --}}
 <style>
     .dropdown-submenu>a:after {
         /* content: "›"; */
         font-size: 1.2em;
         float: right;
         margin-left: 10px;
         border: none !important;
     }

     /* Posicionamiento ABSOLUTO del submenú */
     .dropdown-submenu {
         position: relative;
     }

     .dropdown-submenu>.dropdown-menu {
         top: -11px !important;
         left: 100% !important;
         display: none;
         position: absolute;
         z-index: 1001;
         min-width: 200px;
     }

     /* Efecto visual al pasar mouse */
     .nav-item.dropdown:hover>.dropdown-menu {
         display: block;
     }

     .dropdown-submenu:hover>.dropdown-menu {
         display: block;
     }
 </style>
