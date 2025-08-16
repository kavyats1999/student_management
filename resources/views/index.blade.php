<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #74ebd5, #ACB6E5);
            min-height: 100vh;
        }
        .card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 15px;
        }
        .form-label {
            font-weight: 600;
        }
        .btn-custom {
            background: linear-gradient(45deg, #4facfe, #00f2fe);
            border: none;
            font-weight: 600;
            padding: 10px 20px;
            transition: 0.3s;
        }
        .btn-custom:hover {
            background: linear-gradient(45deg, #00f2fe, #4facfe);
        }
    </style>
</head>
<body>

<div class="container py-4">

    {{-- Header with Welcome Text and Logout Button --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        @if($user)
            <h5 class="mb-0">Welcome, {{ $user->name }}!</h5>
        @else
            <h5 class="mb-0">Welcome, Guest!</h5>
        @endif

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>

    {{-- Success message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>

        <script>
            // Reset form after successful submission
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('studentForm').reset();
            });
        </script>
    @endif

    <div class="card shadow-lg p-4 col-md-6 mx-auto">
        <h3 class="text-center mb-4 text-primary">Add Student Details</h3>
        <form action="/students/add" method="POST" id="studentForm">
            @csrf

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select" required>
                    <option value="">-- Select Gender --</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Date of Birth</label>
                <input type="date" name="dob" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter email address" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" placeholder="Enter phone number" required>
            </div>

            <div class="mb-3">
    <label class="form-label">Course</label>
    <select name="course" class="form-select" required>
        <option value="">-- Select Course --</option>
        <option value="PHP-Laravel">Laravel</option>
        <option value="Python">Python</option>
        <option value="Angular">Angular</option>
        <option value="React">React</option>
        <option value=".NET">.NET</option>
    </select>
</div>


            <div class="mb-3">
                <label class="form-label">Date of Admission</label>
                <input type="date" name="date_of_admission" class="form-control" required>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-custom text-white">Submit</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
