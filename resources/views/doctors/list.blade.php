@extends("layout.master")



@section("content")

    <!--begin::App Main-->
      <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6"><h3 class="mb-0">List All Doctors</h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="{{ route("home") }}">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">List</li>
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
                  <div class="card-header"><h3 class="card-title">All Doctors</h3></div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th>ID</th>
                          <th>Name</th>
                          <th>Address</th>
                          <th>Age</th>
                          <th>Salary</th>
                          <th>Gender</th>
                          <th>All Students</th>
                          @if (auth()->user()->role == "admin")
                            <th>Action</th>
                          @endif

                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($doctors as $obj)
                            <tr >
                                <td> {{ $obj->id }} </td>
                                <td> {{ $obj->name }} </td>
                                <td> {{ $obj->address }} </td>
                                <td> {{ $obj->age }} </td>
                                <td> {{ $obj->salary }} </td>
                                <td> {{ $obj->gender }} </td>
                                <td>
                                    @foreach ($obj->students as $student)
                                        <span>{{ $student->name }} , </span>
                                    @endforeach
                                </td>
                                @if (auth()->user()->role == "admin")
                                    <td>

                                        <form style="display:inline-block" action="{{ route("doctors.destroy" , $obj->id) }}"  method="POST">
                                            @csrf
                                            @method("DELETE")
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>

                                        <a href="{{ route("doctors.edit" ,$obj->id ) }}" class="btn btn-sm btn-primary">Edit</a>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer clearfix">
                    <ul class="pagination pagination-sm m-0 float-end">
                      <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
                      <li class="page-item"><a class="page-link" href="#">1</a></li>
                      <li class="page-item"><a class="page-link" href="#">2</a></li>
                      <li class="page-item"><a class="page-link" href="#">3</a></li>
                      <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
                    </ul>
                  </div>
                </div>
              </div>

            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
      <!--end::App Main-->

@endsection
