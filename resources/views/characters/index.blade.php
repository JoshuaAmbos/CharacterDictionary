<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ambos | Lab Exam 1</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>

    <div class="navbar bg-body-tertiary px-4 py-3">
        <h1>Character Dictionary</h1>
    </div>

    <div class="form-container" style="margin-top: 50px; margin-left: 200px; margin-right: 200px;">
        <h2 class="fs-1 fw-bold mb-3">Characters</h2>
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <a href="{{ route('characters.create') }}" class="btn btn-outline-dark mb-4 px-3 py-1 text-decoration-none">
            <span class="fs-6">+</span> Create character
        </a>

        @forelse ($characters as $character)
            <div class="character-item d-flex justify-content-between align-items-start" 
            style="background-color: white;
            border: 1px solid #dee2e6;
            border-radius: 8px; 
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <div>
                    <h3>{{ $character->name }}</h3>
                    <p>{{ $character->power }}</p>
                    <p class="text-muted"><small>{{ $character->universe }}</small></p>
                </div>
                
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Actions
                    </button>
                    
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('characters.edit', $character->id) }}">
                                Edit
                            </a>
                        </li>
                        <li>
                            <form action="{{ route('characters.destroy', $character->id) }}" method="POST" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="dropdown-item d-flex align-items-center">
                                    Remove
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        @empty
            <div class="character-item text-center py-5">
                <p class="text-muted fs-5">No characters found. Gawa ka boi</p>
            </div>
        @endforelse

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
</html>