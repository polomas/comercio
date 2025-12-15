@extends('admin.layout.layout')
@section('content')
    <style>
        /* ------------------------------------------- */
        /* ESTILO GLASSMORHISM PARA BOTONES DE ACCIÓN */
        /* ------------------------------------------- */

        /* Contenedor de botones (para separación y alineación) */
        .action-buttons {
            display: flex;
            gap: 8px;
            /* Espacio entre los iconos */
            justify-content: flex-start;
            /* Alinea los iconos a la izquierda si es necesario */
            align-items: center;
        }

        /* Estilo base para todos los enlaces de acción */
        .btn-action {
            /* Fondo Glassmorphism */
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);

            /* Forma y padding */
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 5px;
            /* Bordes ligeramente redondeados */
            padding: 6px 8px;
            /* Espacio alrededor del icono */

            /* Sombra sutil para profundidad */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);

            /* Transiciones suaves */
            transition: all 0.3s ease;

            /* Asegura que el icono dentro sea visible */
            color: #fff !important;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Efecto Hover: se ilumina y se desenfoca menos */
        .btn-action:hover {
            background: rgba(255, 255, 255, 0.25);
            /* Más visible */
            backdrop-filter: blur(3px);
            /* Desenfoque más sutil */
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-1px);
            /* Efecto 3D sutil */
        }

        /* Ajuste específico para el icono de Delete (para que el botón sea un poco más ancho) */
        .btn-delete {
            padding: 6px 8px;
        }

        /* Colores para los iconos de status (si los tienes) */
        /* El color del icono se define en el Blade, pero ajustamos su tamaño */
        .btn-action i {
            font-size: 14px;
        }

        #users_wrapper .dataTables_scrollBody {
            max-height: none !important;
            overflow: visible !important;
        }

        #users_wrapper .dataTables_scroll {
            overflow: visible !important;
        }

        /* ------------------------------------------- */
        /* 1. ESTILO GLASSMORHISM PARA EL CARD/CONTENEDOR */
        /* ------------------------------------------- */
        .card.mb-4 {
            /* Fondo del glassmorphism: Transparente con un toque de blanco */
            background: rgba(255, 255, 255, 0.15) !important;
            /* EFECTO CLAVE: Desenfoque del fondo */
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            /* Borde sutil y sombra elegante */
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.1);
            /* Asegúrate de que el contenido no se salga */
            overflow: hidden;
        }

        /* Opcional: Estilo de texto y color si estás usando un tema oscuro de fondo */
        .card-body,
        .card-header {
            color: #fff !important;
        }

        .card-title {
            color: #fff !important;
        }

        /* ------------------------------------------- */
        /* 2. SOLUCIÓN AL SCROLL LATERAL/VERTICAL DENTRO DE LA TABLA */
        /* ------------------------------------------- */

        /* DataTables envuelve la tabla en un div con esta clase.
                               El scroll interno aparece porque DataTables aplica una altura fija y overflow-y: auto. */
        #users_wrapper .dataTables_scrollBody {
            /* ELIMINA el scroll vertical interno no deseado */
            overflow-y: visible !important;
            /* Asegura que no tenga una altura fija que lo fuerce */
            height: auto !important;
            max-height: none !important;
        }

        /* ------------------------------------------- */
        /* 3. SOLUCIÓN AL SCROLL HORIZONTAL FEO */
        /* ------------------------------------------- */

        /* Para eliminar el scroll horizontal feo causado por el "table-responsive" */
        .table-responsive {
            overflow-x: visible !important;
            /* Si DataTables maneja el scroll horizontal, deshabilita el de Bootstrap */
            margin-bottom: 0 !important;
        }

        /* Si el scroll horizontal lo genera DataTables o el contenido es muy ancho. */
        #users_wrapper {
            overflow-x: hidden !important;
            /* Oculta el scroll horizontal que a veces crea el wrapper principal */
            overflow-y: visible !important;
            /* Asegura que el contenedor principal no añada scroll vertical */
        }

        /* Estilo para las filas y encabezados con glassmorphism */
        #users {
            /* Asegura que la tabla de DataTables se adapte */
            width: 100% !important;
        }

        #users thead {
            background: rgba(255, 255, 255, 0.1) !important;
            /* Encabezado un poco más visible */
        }

        #users tbody tr:hover {
            background: rgba(255, 255, 255, 0.1) !important;
            /* Efecto hover elegante */
        }

        .dt-button-collection.dropdown-menu {
            background: rgba(255, 255, 255, 0.15) !important;
            backdrop-filter: blur(10px) !important;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
            border-radius: 8px !important;
            padding: 10px !important;
        }

        .dt-button-collection .dt-button {
            background: none !important;
            border: none !important;
            color: #fff !important;
            transition: background 0.2s;
        }

        .dt-button-collection .dt-button:hover {
            background: rgba(255, 255, 255, 0.2) !important;
        }
    </style>
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3>Users Management</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Users</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-4">
                            {{-- <div class="card-header d-flex align-items-start">
                                <h3 class="card-title mb-0">Users List</h3>
                                @if ($usersModule && ($usersModule['edit_access'] == 1 || $usersModule['full_access'] == 1))
                                    <a href="{{ url('admin/users/create') }}" class="btn btn-primary ms-auto">
                                        <i class="fas fa-plus me-2"></i>Add User
                                    </a>
                                @endif
                            </div> --}}

                            <div class="card-body">
                                @if (Session::has('success_message'))
                                    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                                        <strong>Success!</strong> {{ Session::get('success_message') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif

                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover" id="users">
                                        <thead class="table-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>City</th>
                                                <th>Postcode</th>
                                                <th>Country</th>
                                                <th>Registered On</th>
                                                @if (isset($usersModule) && ($usersModule['edit_access'] == 1 || $usersModule['full_access'] == 1))
                                                    <th style="width: 150px;">Actions</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($users as $user)
                                                <tr>
                                                    <td>{{ $user->id }}</td>
                                                    <td>{{ $user->name ?? '_' }}</td>
                                                    <td>{{ $user->email }}</td>
                                                    <td>{{ $user->city ?? '_' }}</td>
                                                    <td>{{ $user->postcode ?? '_' }}</td>
                                                    <td>{{ $user->country ?? '_' }}</td>
                                                    <td>{{ optional($user->created_at)->format('F j, Y, g:i a') }}</td>

                                                    @if (isset($usersModule) && ($usersModule['edit_access'] == 1 || $usersModule['full_access'] == 1))
                                                        <td>
                                                            <div class="action-buttons">
                                                                {{-- Status Toggle --}}
                                                                @if ($user->status == 1)
                                                                    <a href="javascript:void(0)"
                                                                        class="btn-action btn-status updateUserStatus"
                                                                        data-user-id="{{ $user->id }}"
                                                                        title="Deactivate">
                                                                        <i class="fas fa-toggle-on text-success"></i>
                                                                    </a>
                                                                @else
                                                                    <a href="javascript:void(0)"
                                                                        class="btn-action btn-status updateUserStatus"
                                                                        data-user-id="{{ $user->id }}"
                                                                        title="Activate">
                                                                        <i class="fas fa-toggle-off text-secondary"></i>
                                                                    </a>
                                                                @endif

                                                                {{-- Edit --}}
                                                                @if ($usersModule['edit_access'] == 1 || $usersModule['full_access'] == 1)
                                                                    <a href="{{ url('admin/users/' . $user->id . '/edit') }}"
                                                                        class="btn-action btn-edit" title="Edit">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                @endif

                                                                {{-- Delete --}}
                                                                @if ($usersModule['full_access'] == 1)
                                                                    <form
                                                                        action="{{ route('admin.users.destroy', $user->id) }}"
                                                                        method="POST" style="display: inline;">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit"
                                                                            class="btn-action btn-delete contandoBien"
                                                                            title="Delete">
                                                                            <i class="fas fa-trash"></i>
                                                                        </button>
                                                                    </form>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    @endif
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                {{-- Pagination --}}
                                <div class="mt-3">
                                    @if (method_exists($users, 'links'))
                                        {{ $users->links() }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
