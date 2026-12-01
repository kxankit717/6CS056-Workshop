<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Course</title>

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
            width: 600px;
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
            margin-top: 0;
            margin-bottom: 25px;
            color: #333;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            color: #333;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 11px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #0d6efd;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border: none;
            border-radius: 4px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-update {
            background-color: #198754;
        }

        .btn-back {
            background-color: #6c757d;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: -12px;
            margin-bottom: 15px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 10px;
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

            <h2>Edit Course</h2>


            <!-- COURSE UPDATE FORM -->

            <form action="/courses/{{ $course->id }}" method="POST">

                @csrf

                @method('PUT')


                <!-- COURSE NAME -->

                <label for="name">Course Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $course->name) }}"
                    placeholder="Enter course name"
                    required
                >

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror


                <!-- DESCRIPTION -->

                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Enter course description"
                    required
                >{{ old('description', $course->description) }}</textarea>

                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror


                <!-- DURATION -->

                <label for="duration">Duration (Weeks)</label>

                <input
                    type="number"
                    id="duration"
                    name="duration"
                    value="{{ old('duration', $course->duration) }}"
                    min="1"
                    placeholder="Enter duration in weeks"
                    required
                >

                @error('duration')
                    <div class="error">{{ $message }}</div>
                @enderror


                <!-- COURSE FEE -->

                <label for="fee">Course Fee</label>

                <input
                    type="number"
                    id="fee"
                    name="fee"
                    value="{{ old('fee', $course->fee) }}"
                    min="0"
                    step="0.01"
                    placeholder="Enter course fee"
                    required
                >

                @error('fee')
                    <div class="error">{{ $message }}</div>
                @enderror


                <!-- DIFFICULTY -->

                <label for="difficulty">Difficulty Level</label>

                <select id="difficulty" name="difficulty" required>

                    <option value="Easy"
                        {{ old('difficulty', $course->difficulty) == 'Easy' ? 'selected' : '' }}>
                        Easy
                    </option>

                    <option value="Medium"
                        {{ old('difficulty', $course->difficulty) == 'Medium' ? 'selected' : '' }}>
                        Medium
                    </option>

                    <option value="Hard"
                        {{ old('difficulty', $course->difficulty) == 'Hard' ? 'selected' : '' }}>
                        Hard
                    </option>

                </select>

                @error('difficulty')
                    <div class="error">{{ $message }}</div>
                @enderror


                <!-- COURSE STATUS -->

                <label for="is_active">Course Status</label>

                <select id="is_active" name="is_active" required>

                    <option value="1"
                        {{ (string) old('is_active', $course->is_active) === '1' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="0"
                        {{ (string) old('is_active', $course->is_active) === '0' ? 'selected' : '' }}>
                        Inactive
                    </option>

                </select>

                @error('is_active')
                    <div class="error">{{ $message }}</div>
                @enderror


                <!-- BUTTONS -->

                <div class="buttons">

                    <button type="submit" class="btn btn-update">
                        Update Course
                    </button>

                    <a href="/courses" class="btn btn-back">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>

</html>