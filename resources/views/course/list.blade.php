<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Course List</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f6f9;
        }

        .navbar {
            background-color: #212529;
            color: white;
            padding: 18px 30px;
            font-size: 20px;
            font-weight: bold;
        }

        .container {
            width: 95%;
            margin: 30px auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 9px 14px;
            border: none;
            border-radius: 4px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-add {
            background-color: #198754;
        }

        .btn-view {
            background-color: #0d6efd;
        }

        .btn-edit {
            background-color: #ffc107;
            color: #212529;
        }

        .btn-delete {
            background-color: #dc3545;
        }

        .search-box {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-box input {
            padding: 10px;
            width: 300px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .btn-search {
            background-color: #0d6efd;
        }

        .btn-reset {
            background-color: #6c757d;
        }

        .card {
            background-color: white;
            padding: 20px;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border-bottom: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .alert {
            padding: 12px;
            margin-bottom: 20px;
            background-color: #d1e7dd;
            color: #0f5132;
            border-radius: 4px;
        }

        .status-active {
            color: #198754;
            font-weight: bold;
        }

        .status-inactive {
            color: #dc3545;
            font-weight: bold;
        }

        .actions {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .actions form {
            margin: 0;
        }

        .total {
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="navbar">
        Course Management System
    </div>

    <div class="container">

        <div class="header">

            <h2>Course List</h2>

            <a href="/courses/create" class="btn btn-add">
                + Add New Course
            </a>

        </div>


        @if(session('success'))

            <div class="alert">
                {{ session('success') }}
            </div>

        @endif


        <form action="/courses" method="GET" class="search-box">

            <input
                type="text"
                name="search"
                placeholder="Search by course name, description or difficulty"
                value="{{ request('search') }}"
            >

            <button type="submit" class="btn btn-search">
                Search
            </button>

            <a href="/courses" class="btn btn-reset">
                Reset
            </a>

        </form>


        <div class="card">

            <h3>All Courses</h3>

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Course Name</th>
                        <th>Description</th>
                        <th>Duration (Weeks)</th>
                        <th>Fee</th>
                        <th>Difficulty</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($courses as $course)

                        <tr>

                            <td>{{ $course->id }}</td>

                            <td>{{ $course->name }}</td>

                            <td>{{ $course->description }}</td>

                            <td>{{ $course->duration }}</td>

                            <td>{{ number_format($course->fee, 2) }}</td>

                            <td>{{ $course->difficulty }}</td>

                            <td>

                                @if($course->is_active)

                                    <span class="status-active">Active</span>

                                @else

                                    <span class="status-inactive">Inactive</span>

                                @endif

                            </td>

                            <td>

                                <div class="actions">

                                    <a href="/courses/{{ $course->id }}" class="btn btn-view">
                                        View
                                    </a>

                                    <a href="/courses/{{ $course->id }}/edit" class="btn btn-edit">
                                        Edit
                                    </a>

                                    <form
                                        action="/courses/{{ $course->id }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this course?');"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button type="submit" class="btn btn-delete">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" style="text-align: center;">
                                No courses found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            <div class="total">
                Total Courses: {{ $courses->count() }}
            </div>

        </div>

        <br>

        <a href="/">← Back to Home</a>

    </div>

</body>

</html>