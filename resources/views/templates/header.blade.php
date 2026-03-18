<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
body{
    margin: 0;
    padding: 0;
    font-family: "Roboto", sans-serif;
}
/* Color normal */
.navbar-nav .nav-link {
  transition: all 0.3s ease;
}

/* Hover (cuando pasas el mouse) */
.navbar-nav .nav-link:hover {
  color: white !important;
  background-color:rgb(32, 133, 86); /* verde bootstrap */
  border-radius: 5px;
}

/* Opción activa (cuando haces clic) */
.navbar-nav .nav-link.active {
  color: white !important;
  background: rgb(2, 117, 2);
  border-radius: 2px;
}
</style>
</head>
<body>
        <!-- ENCABEZADO -->
    <header class="container-fluid bg-success d-flex justify-content-center align-items-center py-2">
    <p class="text-light mb-0 fs-12">
        <i class="bi bi-telephone-fill"></i> Nuestras líneas de atención -(602)-725-1000
    </p>
    </header>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">

        <!-- LOGO -->
        <a class="navbar-brand" href="#">
        <img src="/img/Drogueria Cabildo Mayor Yanacona (2).png" width="220" alt="">
        </a>

        <!-- BOTÓN RESPONSIVE -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
        <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENÚ -->
        <div class="collapse navbar-collapse justify-content-end" id="menuNav">
        <ul class="navbar-nav">

            <li class="nav-item">
            <a class="nav-link active" href="#">Inicio</a>
            </li>

            <li class="nav-item">
            <a class="nav-link" href="#">Nuestras Sedes</a>
            </li>

            <li class="nav-item">
            <a class="nav-link" href="#">PQRS</a>
            </li>

            <li class="nav-item">
            <a class="nav-link" href="#">Acerca de Nosotros</a>
            </li>

        </ul>
        </div>

    </div>
</nav>
    
</body>
</html>