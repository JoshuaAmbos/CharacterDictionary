<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Character</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="navbar bg-body-tertiary px-4 py-3">
        <h1>Character Dictionary</h1>
    </div>

    <div class="form-container" style="margin-top: 50px; margin-left: 200px; margin-right: 200px;">
        <h1 class="form-title fw-bold">Edit Character</h1>
        <form action="{{ route('characters.update', $character->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="{{ $character->name }}">
            </div>

            <div class="mb-3">
                <label>Power</label>
                <input type="text" name="power" class="form-control" value="{{ $character->power }}">
            </div>

            <div class="mb-3">
                <label>Universe</label>
                <input type="text" name="universe" class="form-control" value="{{ $character->universe }}">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-outline-dark">Save Character</button>
                <a href="{{ route('characters.index') }}" class="btn btn-outline-dark">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>