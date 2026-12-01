@extends('layouts.app')

@section('title', 'Add New Student')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-8 col-lg-7">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2>Add New Student</h2>

            <a href="/students" class="btn btn-secondary">
                Back
            </a>

        </div>


        <!-- Validation Errors -->
        @if($errors->any())

            <div class="alert alert-danger">

                <strong>Please fix the following errors:</strong>

                <ul class="mb-0 mt-2">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        <!-- Student Form -->
        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">

                <h5 class="mb-0">Student Information</h5>

            </div>


            <div class="card-body">

                <form action="/students" method="POST">

                    @csrf


                    <!-- Name -->
                    <div class="mb-3">

                        <label for="name" class="form-label">
                            Full Name
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Enter student's full name"
                            required
                        >

                    </div>


                    <!-- Email -->
                    <div class="mb-3">

                        <label for="email" class="form-label">
                            Email Address
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="example@email.com"
                            required
                        >

                    </div>


                    <!-- Phone -->
                    <div class="mb-3">

                        <label for="phone" class="form-label">
                            Phone Number
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="Enter phone number"
                            required
                        >

                    </div>


                    <!-- Address -->
                    <div class="mb-3">

                        <label for="address" class="form-label">
                            Address
                        </label>

                        <textarea
                            class="form-control"
                            id="address"
                            name="address"
                            rows="3"
                            placeholder="Enter student's address"
                        >{{ old('address') }}</textarea>

                    </div>


                    <!-- Date of Birth -->
                    <div class="mb-3">

                        <label for="date_of_birth" class="form-label">
                            Date of Birth
                        </label>

                        <input
                            type="date"
                            class="form-control"
                            id="date_of_birth"
                            name="date_of_birth"
                            value="{{ old('date_of_birth') }}"
                        >

                    </div>


                    <!-- Buttons -->
                    <div class="d-flex gap-2">

                        <button type="submit" class="btn btn-success">
                            Save Student
                        </button>

                        <a href="/students" class="btn btn-outline-secondary">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection