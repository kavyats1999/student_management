<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
        <a class="navbar-brand fw-bold" href="#">Admin Dashboard</a>
        <div class="ms-auto">
           <form action="{{ route('logout') }}" method="POST" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-danger">Logout</button>
</form>

        </div>
    </nav>

    <div class="container py-4">

        <h2 class="fw-bold mb-4">Students List</h2>

        <!-- Filter Card -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('dashboard.filter') }}" class="row g-3 align-items-end">
                    
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Search by Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter name" value="{{ request('name') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Course</label>
                        <select name="course" class="form-select">
        <option value="">All Courses</option>
        <option value="PHP-Laravel" {{ request('course') == 'PHP-Laravel' ? 'selected' : '' }}>Laravel</option>
        <option value="Python" {{ request('course') == 'Python' ? 'selected' : '' }}>Python</option>
        <option value="Angular" {{ request('course') == 'Angular' ? 'selected' : '' }}>Angular</option>
        <option value="React" {{ request('course') == 'React' ? 'selected' : '' }}>React</option>
        <option value=".NET" {{ request('course') == '.NET' ? 'selected' : '' }}>.NET</option>
    </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Sort By</label>
                        <select name="sort" class="form-select">
                            <option value="">Sort by</option>
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Apply</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Students Table -->
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>DOB</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Course</th>
                            <th>Date of Admission</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->gender }}</td>
                                <td>{{ $student->dob }}</td>
                                <td>{{ $student->email }}</td>
                                <td>{{ $student->phone }}</td>
                                <td>{{ $student->course }}</td>
                                <td>{{ $student->date_of_admission }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No students found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
