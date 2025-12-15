<body class="lastre" style="position: relative;">
    <div id="particles-js"></div>

    <nav class="app-header navbar navbar-expand">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
                <li class="nav-item d-none d-md-block"><a href="#" class="nav-link text-white">Home</a></li>
                <li class="nav-item d-none d-md-block"><a href="#" class="nav-link text-white">Contact</a></li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                        <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                        <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
                    </a>
                </li>

                <li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle text-white" data-bs-toggle="dropdown">
                        <img @if (!empty(Auth::guard('admin')->user()->image)) src="{{ asset('admin/images/photos/' . Auth::guard('admin')->user()->image) }}"
            @else
              src="{{ asset('admin/images/user2-160x160.jpg') }}" @endif
                            class="user-image rounded-circle shadow" alt="User Image" />
                        <span class="d-none d-md-inline">{{ Auth::guard('admin')->user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                        <li class="user-header">
                            <img @if (!empty(Auth::guard('admin')->user()->image)) src="{{ asset('admin/images/photos/' . Auth::guard('admin')->user()->image) }}"
              @else
                src="{{ asset('admin/images/user2-160x160.jpg') }}" @endif
                                class="user-image rounded-circle shadow" alt="User Image" />
                            <p>
                                {{ Auth::guard('admin')->user()->name }}
                                <small>Member since {{ Auth::guard('admin')->user()->created_at }} </small>
                            </p>
                        </li>
                        <li class="user-footer d-flex align-items-center px-3 py-2">
                            <a href="#" class="btn btn-default btn-flat mb-0">Profile</a>
                            <a href="{{ url('admin/logout') }}" class="btn btn-default btn-flat mb-0 ms-auto">Sign
                                out</a>
                        </li>



                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <style>
        body {
            position: relative;
            z-index: 1;
        }

        /* Fondo de partículas detrás de todo */
        #particles-js {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0 !important;
            pointer-events: none !important;
        }

        /* Header por encima del contenido */
        /* Asegura que el header y el menú estén por encima y no recorten */
        .app-header,
        .app-header .navbar,
        .app-header .container-fluid {
            position: relative;
            z-index: 1200;
            overflow: visible;
             background-color: #0f0f0f;
        }

        /* Dropdown sólido, sin transparencias ni animaciones */
        .app-header .dropdown-menu {
            position: absolute;
            z-index: 3000;
            background: linear-gradient(to right, #0f0f0f, #0f0f0f);
            border: 1px solid #2c2c3e;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.45);
            min-width: 280px;
            border-radius: 12px;
            overflow: hidden;
            opacity: 1 !important;
            visibility: visible !important;
            transform: none !important;
            transition: none !important;
        }

        /* Forzar Flexbox en el footer del dropdown (más específico) */
        .app-header .dropdown-menu .user-footer {
            display: flex !important;
            align-items: center;
            justify-content: space-between;
            /* combinado con ms-auto en el segundo link */
            gap: .5rem;
            padding: .75rem 1rem;
            background-color: #0f0f0f;
            /* Elimina herencias problemáticas */
            float: none !important;
            width: auto !important;
        }

        /* Asegurar que los <a> no se expandan ni floten */
        .app-header .dropdown-menu .user-footer .btn {
            display: inline-flex;
            /* evita width:100% heredado */
            align-items: center;
            justify-content: center;
            padding: 4px 12px;
            font-size: 0.875rem;
            border-radius: 6px;
            border: none;
            color: #fff;
            background-color: #0f0f0f;
            text-decoration: none;
            margin: 0;
            /* evita empujes verticales */
            float: none !important;
            /* anula floats previos */
            flex: 0 0 auto;
            /* no crecer/encogerse */
        }

        .app-header .dropdown-menu .user-footer .btn:hover {
            background-color: #505068;
        }

        /* Header del usuario (solo por estilo) */
        .app-header .dropdown-menu .user-header {
            background-color: #0f0f0f;
            color: #fff;
            text-align: center;
            padding: 1rem;
        }


        /* Footer con botones alineados */
        .user-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 1rem;
            background-color: #1f1f2e;
        }

        .user-footer .btn {
            padding: 6px 12px;
            font-size: 0.875rem;
            border-radius: 6px;
            border: none;
            color: #fff;
            background-color: #3b3b4e;
            text-decoration: none;
            margin-bottom: 0;
            /* evita que se desplacen verticalmente */
        }

        .user-footer .btn:hover {
            background-color: #505068;
        }



        .user-footer .btn.btn-default {
            background-color: #3b3b4e;
        }

        .user-footer .btn.btn-default:hover {
            background-color: #505068;
        }

        .user-footer .btn.btn-danger {
            background-color: #d43f3a;
        }

        .user-footer .btn.btn-danger:hover {
            background-color: #b23731;
        }

        body.theme-morning {
            background: linear-gradient(to bottom right, #0a0a0a, #0a0a0a);
        }

        body.theme-noon {
            background: linear-gradient(to bottom right, #0a0a0a, #0a0a0a);
        }

        body.theme-afternoon {
            background: linear-gradient(to bottom right, #0a0a0a, #0a0a0a);
        }

        body.theme-night {
            background: radial-gradient(circle at top left, #1c1c2e, #0a0a0a);
        }

        body.theme-midnight {
            background: #0f0f0f url('/admin/images/particles.png') repeat;
        }

        /* Ajuste por tema */
        body.theme-morning .app-header,
        body.theme-noon .app-header {
            color: #2C2C2C;
            /* Gris oscuro para fondo claro */
        }

        body.theme-afternoon .app-header {
            color: #3B1F1F;
            /* Marrón oscuro para fondo cálido */
        }

        body.theme-night .app-header,
        body.theme-midnight .app-header {
            color: #E0E0E0;
            /* Gris claro para fondo oscuro */
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/particles.js"></script>
    <script>
        window.onload = function() {
            const hour = new Date().getHours();
            let theme = '';

            if (hour >= 6 && hour < 11) theme = 'morning';
            else if (hour >= 11 && hour < 15) theme = 'noon';
            else if (hour >= 15 && hour < 18) theme = 'afternoon';
            else if (hour >= 18 && hour < 24) theme = 'night';
            else theme = 'midnight';

            document.body.classList.add(`theme-${theme}`);

            particlesJS('particles-js', {
                particles: {
                    number: {
                        value: 60
                    },
                    color: {
                        value: "#ffffff"
                    },
                    shape: {
                        type: "circle"
                    },
                    opacity: {
                        value: 0.5
                    },
                    size: {
                        value: 3
                    },
                    line_linked: {
                        enable: true,
                        distance: 150,
                        color: "#ffffff",
                        opacity: 0.4,
                        width: 1
                    },
                    move: {
                        enable: true,
                        speed: 2
                    }
                },
                interactivity: {
                    detect_on: "canvas",
                    events: {
                        onhover: {
                            enable: true,
                            mode: "repulse"
                        },
                        onclick: {
                            enable: true,
                            mode: "push"
                        }
                    },
                    modes: {
                        repulse: {
                            distance: 100
                        },
                        push: {
                            particles_nb: 4
                        }
                    }
                },
                retina_detect: true
            });
        };
    </script>
</body>
