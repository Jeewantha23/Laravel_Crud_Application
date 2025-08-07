<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crud Application</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <div class="container my-5">
        <h2 class="mb-4 text-center text-primary"> Patients List</h2>
        <a href="{{ route('Patients.create') }}" class="btn btn-primary ">Add Patient</a>

        <div class="card shadow-lg rounded-4 mt-4">
            <div class="card-body p-4">
                <table class="table table-hover table-striped table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">First_Name</th>
                            <th scope="col">Last_Name</th>
                            <th scope="col">Date of Birth</th>
                            <th scope="col">Phone Number</th>
                            <th scope="col">Email</th>
                            <th scope="col">National ID</th>
                            <th scope="col">Address</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($patients as $patient )
                            <tr>
                                <td scope="row">{{ $patient->id }}</td>
                                <td scope="row">{{ $patient->first_name }}</td>
                                <td scope="row">{{ $patient->last_name }}</td>
                                <td scope="row">{{ $patient->date_of_birth }}</td>
                                <td scope="row">{{ $patient->phoneNumber }}</td>
                                <td scope="row">{{ $patient->email }}</td>
                                <td scope="row">{{ $patient->national_id }}</td>
                                <td scope="row">{{ $patient->address }}</td>

                                <td>

                                    <form action="{{ route('Patients.destroy',$patient->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this patient?');">
                                        @csrf
                                        @method('DELETE')
                                        <a href="{{ route('Patients.show',$patient->id) }}"
                                            class="btn btn-info  btn-sm">view</a>
                                        <a href="{{ route('Patients.edit',$patient->id) }}"
                                            class="btn btn-primary  btn-sm">Update</a>

                                        <button class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>
