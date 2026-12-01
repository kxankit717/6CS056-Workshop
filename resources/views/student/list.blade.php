<!DOCTYPE html>
<html>

<head>
    <title>Student Management System</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f8f9fa;
            color: #333;
        }

        .navbar {
            background-color: #212529;
            color: white;
            padding: 20px 50px;
            font-size: 20px;
        }

        .container {
            margin: 30px auto;
            width: 90%;
        }

        .success-message {
            background-color: #d1e7dd;
            color: #0f5132;
            padding: 18px;
            border: 1px solid #badbcc;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .success-message button {
            float: right;
            border: none;
            background: none;
            font-size: 22px;
            cursor: pointer;
            color: #555;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        h1 {
            margin: 0;
            font-size: 28px;
        }

        .add-button {
            background-color: #0d6efd;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 5px;
        }

        .add-button:hover {
            background-color: #0b5ed7;
        }

        .search-box {
            margin-bottom: 20px;
            display: flex;
            gap: 8px;
        }

        .search-box input {
            padding: 10px;
            width: 300px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .search-button {
            background-color: #0d6efd;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
        }

        .reset-button {
            padding: 10px;
            color: #0d6efd;
            text-decoration: none;
        }

        .card {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 7px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .card-header {
            padding: 12px 15px;
            font-size: 18px;
            border-bottom: 1px solid #ddd;
        }

        .table-container {
            padding: 15px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th {
            background-color: #212529;
            color: white;
            padding: 12px 10px;
            text-align: left;
        }

        td {
            padding: 12px 10px;
            border-bottom: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .action-button {
            display: inline-block;
            padding: 7px 12px;
            text-decoration: none;
            border: none;
            border-radius: 4px;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }

        .view-button {
            background-color: #0dcaf0;
        }

        .edit-button {
            background-color: #ffc107;
            color: black;
        }

        .delete-button {
            background-color: #dc3545;
        }

        .card-footer {
            padding: 12px 15px;
            border-top: 1px solid #ddd;
            color: #666;
        }

        .delete-form {
            display: inline;
        }

        @media (max-width: 600px) {
            .container {
                width: 95%;
            }

            .navbar {
                padding: 18px;
            }

            .heading {
                gap: 15px;
                flex-wrap: wrap;
            }

            .search-box input {
                width: 100%;
            }
        }
    </style>

</head>

<body>

    <!-- Navigation -->
    <div class="navbar">
        Student Management System
    </div>

    <div class="container">

        <!-- Success Message -->
        @if(session('success'))

            <div class="success-message" id="successMessage">

                {{ session('success') }}

                <button onclick="document.getElementById('successMessage').style.display='none'">
                    &times;
                </button>

            </div>

        @endif

        <!-- Page Heading -->
        <div class="heading">

            <h1>Student List</h1>

            <a href="/students/create" class="add-button">
                + Add New Student
            </a>

        </div>

        <!-- Search Form -->
        <form action="/students" method="GET" class="search-box">

            <input
                type="text"
                name="search"
                placeholder="Search by name, email or phone"
                value="{{ request('search') }}"
            >

            <button type="submit" class="search-button">
                Search
            </button>

            <a href="/students" class="reset-button">
                Reset
            </a>

        </form>

        <!-- Student Table Card -->
        <div class="card">

            <div class="card-header">
                All Students
            </div>

            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Date of Birth</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($students as $student)

                            <tr>

                                <td>{{ $student->id }}</td>

                                <td>{{ $student->name }}</td>

                                <td>{{ $student->email }}</td>

                                <td>{{ $student->phone }}</td>

                                <td>{{ $student->address }}</td>

                                <td>{{ $student->date_of_birth }}</td>

                                <td>

                                    <a
                                        href="/students/{{ $student->id }}"
                                        class="action-button view-button"
                                    >
                                        View
                                    </a>

                                    <a
                                        href="/students/{{ $student->id }}/edit"
                                        class="action-button edit-button"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="/students/{{ $student->id }}"
                                        method="POST"
                                        class="delete-form"
                                        onsubmit="return confirm('Are you sure you want to delete this student?')"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-button delete-button"
                                        >
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7">
                                    No students found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Total Students -->
            <div class="card-footer">
                Total Students: {{ $students->count() }}
            </div>

        </div>

    </div>

</body>

</html>