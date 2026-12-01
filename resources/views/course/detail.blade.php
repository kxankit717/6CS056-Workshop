<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Course Details</title>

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
            width: 650px;
            max-width: 95%;
            margin: 40px auto;
        }

        .card {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        h2 {
            color: #333;
            margin-top: 0;
            margin-bottom: 25px;
        }

        .detail-row {
            padding: 14px 0;
            border-bottom: 1px solid #ddd;
        }

        .detail-row strong {
            display: inline-block;
            width: 180px;
            color: #444;
        }

        .status-active {
            color: #198754;
            font-weight: bold;
        }

        .status-inactive {
            color: #dc3545;
            font-weight: bold;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 4px;
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-edit {
            background-color: #ffc107;
            color: #212529;
        }

        .btn-back {
            background-color: #6c757d;
        }
    </style>
</head>

<body>

    <!-- NAVIGATION BAR -->

    <div class="navbar">
        Course Management System
    </div>


    <div class="container">

        <div class="card">

            <h2>Course Details</h2>


            <!-- COURSE INFORMATION -->

            <div class="detail-row">
                <strong>Course ID:</strong>
                {{ $course->id }}
            </div>


            <div class="detail-row">
                <strong>Course Name:</strong>
                {{ $course->name }}
            </div>


            <div class="detail-row">
                <strong>Description:</strong>
                {{ $course->description }}
            </div>


            <div class="detail-row">
                <strong>Duration:</strong>
                {{ $course->duration }} weeks
            </div>


            <div class="detail-row">
                <strong>Course Fee:</strong>
                {{ number_format($course->fee, 2) }}
            </div>


            <div class="detail-row">
                <strong>Difficulty:</strong>
                {{ $course->difficulty }}
            </div>


            <div class="detail-row">
                <strong>Status:</strong>

                @if($course->is_active)
                    <span class="status-active">Active</span>
                @else
                    <span class="status-inactive">Inactive</span>
                @endif

            </div>


            <div class="detail-row">
                <strong>Created At:</strong>
                {{ $course->created_at->format('d M Y, h:i A') }}
            </div>


            <div class="detail-row">
                <strong>Last Updated:</strong>
                {{ $course->updated_at->format('d M Y, h:i A') }}
            </div>


            <!-- BUTTONS -->

            <div class="buttons">

                <a href="/courses/{{ $course->id }}/edit" class="btn btn-edit">
                    Edit Course
                </a>

                <a href="/courses" class="btn btn-back">
                    Back to Courses
                </a>

            </div>

        </div>

    </div>

</body>

</html>