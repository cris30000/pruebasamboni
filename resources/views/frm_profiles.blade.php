<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ESTOS SON LOS PERFILES</title>
</head>
<body>
    
    <form action="{{route('profiles.store')}}" method="POST" enctype="multipart/form-data">


    @csrf


        <label for="title" >Ingrese un titulo: </label>
        <input type="text" id="title" name="titulo" required>

        <label for="title" >Ingrese una corta biografia: </label>
        <input type="text" id="title" name="biografia" required>

        <label for="title" >Ingrese el website: </label>
        <input type="text" id="title" name="website" required>





    <br><br>

    <button type="submit">Guardar..</button>

</form>
</body>
</html>