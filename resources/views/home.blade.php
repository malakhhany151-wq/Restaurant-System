<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Menu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <h2 class="text-center mb-4">Our Menu</h2>

        <div class="row">

            @forelse($meals as $meal)

            <div class="col-md-4 mb-3">

                <div class="card">
                    <div class="card-body">

                        <h5 class="card-title">
                            {{ $meal->name }}
                        </h5>

                        <p class="card-text">
                            Price: {{ $meal->price }}
                        </p>

                        <p class="card-text">
                            Category: {{ $meal->category->name }}
                        </p>

                    </div>
                </div>

            </div>

            @empty

            <p class="text-center">No meals available.</p>

            @endforelse

        </div>

    </div>

</body>

</html>