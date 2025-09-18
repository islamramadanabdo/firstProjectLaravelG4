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
              <div class="col-sm-6"><h3 class="mb-0">Add New Student</h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="{{ route("home") }}">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Add</li>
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
            <div class="row g-4">

              <!--begin::Col-->
              <div class="col-md-12">
                <!--begin::Quick Example-->
                <div class="card card-primary card-outline mb-4">
                  <!--begin::Header-->
                  <div class="card-header"><div class="card-title">Add New Student</div></div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <form action="{{ route("students.store") }}" method="POST">
                    @csrf
                    <!--begin::Body-->
                    <div class="card-body">
                      <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input
                          type="text"
                          class="form-control"
                          name="name"

                        />

                        @error("name")
                            <p class="text-danger" > {{  $message }} </p>
                        @enderror

                      </div>
                      <div class="mb-3">
                        <label for="address" class="form-label">address</label>
                        <input
                          type="text"
                          class="form-control"
                          name="address"

                        />
                        @error("address")
                            <p class="text-danger" > {{  $message }} </p>
                        @enderror
                      </div>
                      <div class="mb-3">
                        <label for="age" class="form-label">age</label>
                        <input
                          type="number"
                          class="form-control"
                          name="age"

                        />
                        @error("age")
                            <p class="text-danger" > {{  $message }} </p>
                        @enderror
                      </div>
                      <div class="mb-3">
                        <label for="doctor_id" class="form-label">Doctor Name</label>

                        <select name="doctor_id" class="form-select" id="doctor_id" >
                            @foreach ($doctors as $doctor)
                                <option value="{{ $doctor->id }}"> {{ $doctor->name }} </option>
                            @endforeach
                        </select>

                        @error("doctor_id")
                            <p class="text-danger" > {{  $message }} </p>
                        @enderror
                      </div>
                      <div class="mb-3">
                        <label for="gender" class="form-label">Gender</label>
                        <select name="gender" id="gender" class="form-select" >
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                        @error("gender")
                            <p class="text-danger" > {{  $message }} </p>
                        @enderror
                      </div>

                    </div>
                    <!--end::Body-->
                    <!--begin::Footer-->
                    <div class="card-footer">
                      <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                    <!--end::Footer-->
                  </form>
                  <!--end::Form-->
                </div>
                <!--end::Quick Example-->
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
