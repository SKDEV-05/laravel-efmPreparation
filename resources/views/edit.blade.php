<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Users CRUD</title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>
<body class="bg-light">

<div class="container py-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <form action="{{route("update",$user->id)}}" method="post">
            @csrf
            @method('PUT')
            <!-- Name -->
            <div class="mb-3">
                <label class="form-label">Name</label>

                <input
                    type="text"
                    class="form-control"
                    value="{{$user->name}}"
                    name="name"
                >
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label">Email</label>

                <input
                    type="email"
                    class="form-control"
                    value="{{$user->email}}"
                    name="email"
                >
            </div>

            <!-- Age -->
            <div class="mb-3">
                <label class="form-label">Age</label>

                <input
                    type="number"
                    class="form-control"
                    value="{{$user->age}}"
                    name="age"
                >
            </div>

            <!-- Note -->
            <div class="mb-3">
                <label class="form-label">Note</label>

                <input class="form-control" type="number" value="{{$user->note}}" placeholder="20.00" name="note">
            </div>

            <!-- Update -->
            <button class="btn btn-warning w-100">
                Update User
            </button>

        </form>
        <!-- Add Button -->


        <!-- ================= EDIT MODAL ================= -->


    </div></div>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
