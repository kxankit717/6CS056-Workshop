@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-8 col-lg-7">

        <!-- Page Heading -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2>Student Details</h2>

            <a href="/students" class="btn btn-secondary">
                Back to List
            </a>

        </div>


        <!-- Student Details Card -->
        <div class="card shadow-sm">

            <div class="card-header bg-info text-white">

                <h5 class="mb-0">
                    Student Information
                </h5>

            </div>


            <div class="card-body">

                <table class="table table-bordered">

                    <tbody>

                        <tr>
                            <th class="table-light">Student ID</th>
                            <td>{{ $student->id }}</td>
                        </tr>

                        <tr>
                            <th class="table-light">Full Name</th>
                            <td>{{ $student->name }}</td>
                        </tr>

                        <tr>
                            <th class="table-light">Email</th>
                            <td>{{ $student->email }}</td>
                        </tr>

                        <tr>
                            <th class="table-light">Phone</th>
                            <td>{{ $student->phone }}</td>
                        </tr>

                        <tr>
                            <th class="table-light">Address</th>
                            <td>{{ $student->address ?? 'Not provided' }}</td>
                        </tr>

                        <tr>
                            <th class="table-light">Date of Birth</th>
                            <td>{{ $student->date_of_birth ?? 'Not provided' }}</td>
                        </tr>

                    </tbody>

                </table>


                <!-- Action Buttons -->
                <div class="d-flex gap-2">

                    <a
                        href="/students/{{ $student->id }}/edit"
                        class="btn btn-warning"
                    >
                        Edit Student
                    </a>

                    <a
                        href="/students"
                        class="btn btn-outline-secondary"
                    >
                        Back to Students
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection