<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Character Dictionary - Create</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    </style> -->
</head>
<body>

    <div class="navbar bg-body-tertiary px-4 py-3">
        <h1>Character Dictionary</h1>
    </div>

    <div class="form-container" style="margin-top: 50px; margin-left: 200px; margin-right: 200px;">
        <h1 class="form-title fw-bold">Create Character</h1>

        <form action="{{ route('characters.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="Balerin" required>
            </div>

            <div class="mb-3">
                <label for="power">Power</label>
                <input type="text" name="power" id="power" class="form-control" placeholder="Power" required>
            </div>

            <div class="mb-3">
                <label for="universe">Universe</label>
                <input type="text" name="universe" id="universe" class="form-control" placeholder="Universe" required>
            </div>

            <div class="d-flex align-items-center gap-2 mt-2">
                <button type="submit" class="btn btn-outline-dark">
                    + Add Character
                </button>
                <a href="{{ route('characters.index') }}" class="btn btn-outline-dark">Cancel</a>
            </div>
        </form>
    </div>

</body>
</html>