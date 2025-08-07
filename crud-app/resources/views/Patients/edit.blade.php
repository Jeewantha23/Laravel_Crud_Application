<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD Application</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>

    <h2 class="mb-4 text-center text-primary mt-5">Update Patient </h2>


    <div class="row justify-content-center">
        <div class="col-md-6">
            <a href="{{ route('Patients.index') }}" class="btn btn-success ">Back</a>
            <div class="card shadow-lg rounded-4 border-0 mt-3 ">
                <div class="card-body p-5 ">
                    <form Action="{{ route('Patients.update',$patient->id) }}" method="POST">

                        @method('PUT')
                        @csrf
                        <div class="mb-4 ">
                            <label for="name" class="form-label"> First Name:</label>
                            <input type="text" class="form-control form-control-lg rounded-3" name="firstName"
                                value="{{ $patient->first_name }}" placeholder="Enter your First name">
                            @error("firstName")
                                <span class="text-danger">{{ $message }}</span>

                            @enderror
                        </div>

                        <div class="mb-4 ">
                            <label for="name" class="form-label"> Last Name:</label>
                            <input type="text" class="form-control form-control-lg rounded-3" name="lastName"
                                value="{{ $patient->last_name }}" placeholder="Enter your last name">
                            @error("lastName")
                                <span class="text-danger">{{ $message }}</span>

                            @enderror
                        </div>


                        <div class="mb-4">
                            <label for="phone" class="form-label">Date of Birth:</label>
                            <input type="birthday" class="form-control form-control-lg rounded-3" name="dob"
                                value="{{ $patient->date_of_birth }}" placeholder="Enter your Date of Birth">
                            @error("dob")
                                <span class="text-danger">{{ $message }}</span>

                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="address" class="form-label">Phone Number:</label>
                            <input type="number" class="form-control form-control-lg rounded-3" name="phoneNumber"
                                value="{{ $patient->phoneNumber }}" placeholder="Enter your Phone Number">
                            @error("phoneNumber")
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="address" class="form-label">Email:</label>
                            <input type="email" class="form-control form-control-lg rounded-3" name="email"
                                value="{{ $patient->email }}" placeholder="Enter your Email">
                            @error("email")
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="address" class="form-label">National ID:</label>
                            <input type="text" class="form-control form-control-lg rounded-3" name="nationalId"
                                value="{{ $patient->national_id }}" placeholder="Enter your Email">
                            @error("nationalId")
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="address" class="form-label">Address:</label>
                            <input type="text" class="form-control form-control-lg rounded-3" name="address"
                                value="{{ $patient->address }}" placeholder="Enter your Address">
                            @error("address")
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>


                        <div class="d-grid mt-3">
                            <button type="submit" class="btn btn-success btn-lg rounded-3 mt-3">Update Patient</button>
                        </div>


                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>


    </div>

</html>
