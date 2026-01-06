@php
/* fonction d'optimisation des images */

    function optimize($url, $width = 400) {
        return str_replace(
            '/upload/',
            "/upload/f_auto,q_auto,e_improve,e_sharpen:60,e_contrast:15,e_saturation:10,c_fill,g_auto,w_150,h_150/",
            $url
        );
    }  
    /*  combo recommendé en production : f_auto,q_auto,e_improve,e_sharpen:60,e_contrast:15 */
@endphp

<!DOCTYPE html>
<html>
<head>
    <title>Produits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
<div class='container'>
    <h2>Liste des produits</h2>


    @foreach($products as $product)
        <h3>{{ $product->name }}</h3>
        <p>{{ $product->description }}</p>

        <div   style="display:flex; gap:10px">
           @foreach($product->image_urls ?? [] as $url)
                <!-- image optimisée -->
                <img src="{{ optimize($url, 150) }}" loading="lazy">
                <!-- image non optimisée -->
             <!--   <img  style="width:150px; height:150px" src="{{ $url }}" loading="lazy"> -->
            @endforeach
        </div>
    @endforeach
</div>
</body>
</html>
