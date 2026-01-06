<!DOCTYPE html>
<html>
<head>
    <title>Créer un produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
<div class="container mt-4">
    <h2>Nouveau produit</h2>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li style="color:red">{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nom</label><br>
            <input type="text" name="name" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label><br>
            <textarea name="description"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Images</label><br>
            <input type="file" name="images[]" multiple required>
        </div>

        <button class="btn btn-primary mb-3" type="submit">Enregistrer</button>
    </form>
</div>
</body>
</html>
