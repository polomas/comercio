@extends('admin.layout.layout')
@section('content')
<style>
:root {
  --gradient-start: #1e3a8a;
  --gradient-end: #3b82f6;
}

body {
  background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
  min-height: 100vh;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.app-main {
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(10px);
  border-radius: 15px;
  margin: 20px;
  padding: 20px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}

.app-content-header {
  background: rgba(255, 255, 255, 0.2);
  backdrop-filter: blur(10px);
  border-radius: 10px;
  padding: 15px;
  margin-bottom: 20px;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
}

.card {
  background: rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 15px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
  color: white;
}

.card-header {
  background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
  border-bottom: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 15px 15px 0 0;
  color: white;
  padding: 15px;
}

.card-title {
  margin: 0;
  font-weight: bold;
}

.card-body {
  padding: 20px;
}

.table {
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(5px);
  border-radius: 10px;
  overflow: hidden;
  color: white;
}

.table th {
  background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
  border: none;
  color: white;
  font-weight: bold;
}

.table td {
  border: 1px solid rgba(255, 255, 255, 0.2);
  color: white;
}

.table tbody tr:hover {
  background: rgba(255, 255, 255, 0.1);
}

.btn-primary {
  background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
  border: none;
  border-radius: 25px;
  padding: 10px 20px;
  color: white;
  font-weight: bold;
  transition: all 0.3s ease;
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
}

.alert {
  background: rgba(255, 255, 255, 0.2);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 10px;
  color: white;
}

.alert-success {
  background: rgba(40, 167, 69, 0.8);
}

.btn-close {
  filter: invert(1);
}

.breadcrumb {
  background: rgba(255, 255, 255, 0.1);
  border-radius: 10px;
  padding: 10px;
}

.breadcrumb-item a {
  color: rgba(255, 255, 255, 0.8);
}

.breadcrumb-item.active {
  color: white;
}

@media (max-width: 768px) {
  .app-main {
    margin: 10px;
    padding: 10px;
  }

  .card-body {
    padding: 10px;
  }

  .table {
    font-size: 0.8rem;
  }
}
</style>
      <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6"><h3 class="mb-0">Admin manager</h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Subadmins</li>
                </ol>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-md-12">
                <div class="card mb-4">
                  <div class="card-header" id="validator"><h3 class="card-title">Subadmins</h3>
                    <a style="float:right; display-inile-block" class="btn btn-block btn-primary btn-sm" href="{{ url('admin/add-edit-subadmin')}}">
                      Add Sub Admin
                    </a>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body" id="validator">
                    @if (Session::has('success_message'))
                        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                          <strong>Success</strong>{{ Session::get('success_message') }}</strong>
                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <table id="subadmins" class="table table-bordered">
                      <thead>
                        <tr> 
                          <th>ID</th>
                          <th>Nombre</th>
                          <th>Mobile</th>
                          <th>Email</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                    <tbody>
                      @foreach ($subadmins as $subadmin)
                      <tr>
                            <td>{{ $subadmin->id }}</td>
                            <td>{{ $subadmin->name }}</td>
                            <td>{{ $subadmin->mobile }}</td>
                            <td>{{ $subadmin->email }}</td>
                            <td>
                                @if($subadmin->status == 1)
                                <a class="updateSubadminStatus" data-subadmin_id="{{
                                $subadmin->id }}" style="color:#3f6ed3" href="
                                javascript:void(0)"><i class="fas fa-toggle-on" data-status
                                ="Active"></i></a>
                                @else
                                <a class="updateSubadminStatus" data-subadmin_id="{{
                                $subadmin->id }}" style="color:grey" href="javascript:void(
                                0)"><i class="fas fa-toggle-off" data-status="Inactive"></i
                                ></a>@endif &nbsp;&nbsp;<a href="{{ url('admin/add-edit-subadmin/'.$subadmin->id)}}"><i class="fas
                                fa-edit"></i></a>&nbsp;&nbsp;<a title="Set Permissions for
                                 Sub-admin" href="{{url('admin/update-role/
                                 '.$subadmin->id)}}"><i class="fas fa-unlock"></i></a>&nbsp;
                                 &nbsp;<a style="color:#3f6ed3" title="Delete
                                Subadmin" href="{{ url('admin/delete-subadmin/'
                                .$subadmin->id)}}"><i class="fas fa-trash"></i>
                              </a>
                          </td>
                        </tr>
                      @endforeach
                      </tbody>
                    </table>
                </div>
                <!-- /.card-body -->
                
              </div>
                <!-- /.card -->
                
                <!-- /.card -->
              </div>
              <!-- /.col -->
              
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
@endsection