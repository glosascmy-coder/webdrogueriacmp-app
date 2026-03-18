<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.0/font/bootstrap-icons.css">

<title>Slider Moderno</title>
    
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

@include('templates.header')

<style>
 

    body{
        margin:0;
        font-family:"Roboto", sans-serif;
        padding:0 ;
        justify-content:space-between;
        width:100%;
        overflow-x:hidden;
    }

    /* slider */

    .swiper{
        width:100%;
        height:500px;
    }

    /* slide */

    .swiper-slide{
        display:flex;
        align-items:center;
        justify-content:center;
        gap:150px;
        max-width:1800px;
        margin:0;
    }

    /* texto grande */

    .titulo{
        font-size:45px;
        font-weight:bold;
        color:#0b0b2a;
        max-width:300px;
    }

    /* imagen */

    .imagen img{
        width:550px;
    }

    /* menu vertical */

    .menu{
        position:absolute;
        left:120px;
        bottom:80px;
    }

    .menu div{
        color:#aaa;
        margin:10px 0;
        font-size:18px;
        transition:0.3s;
    }

    .menu .activo{
        color:#111;
        font-weight:bold;
        transform:translateX(10px);
    }

    .ruta {
    
    border-collapse: collapse;
    background: linear-gradient(to bottom, #339933 0%, #ffffff 3%);
    padding: 60px 20px;
    text-align: center;
    }

    .ruta h2 {
    font-weight: 700;
    color:rgb(15, 16, 16);
    }

    .ruta p {
        color:rgb(1, 5, 5);
        max-width: 700px;
        margin: auto;
    }

    /* CONTENEDOR DE LOS PASOS */
    .steps {
        position: relative;
        margin-top: 60px;
    }

    /* LÍNEA CENTRAL */
    .steps::before {
        content: "";
        position: absolute;
        top: 35px;
        left: 15%;   /* antes 10% */
        width: 70%;  /* antes 80% */
        height: 2px;
        background-color:rgb(32, 133, 86);
        z-index: 0;
    }

    /* CÍRCULOS */
    .circle {
        width: 70px;
        height: 70px;
        background-color: #e9ecef;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: auto;
        font-weight: bold;
        color:rgb(7, 20, 30);
        position: relative;
        z-index: 1;
    }

    /* TEXTOS */
    .step-title {
        margin-top: 15px;
        font-weight: 600;
        color:rgb(13, 13, 14);
    }
    .small{
        color:rgb(13, 13, 14); 
    }

    /* RESPONSIVE */
    @media (max-width: 768px){
        .steps::before {
            display: none;
        }
}
  


</style>
</head>

<body>



    <div class="swiper mySlider">

        <div class="swiper-wrapper">

            <!-- Slide 1 -->

            <div class="swiper-slide">

                <div class="titulo">Drogueria Cabildo  Mayor</div>

                <div class="imagen">
                    <img src="{{ asset('img/2.png') }}">
            </div>

            </div>

            <!-- Slide 2 -->

            <div class="swiper-slide">

                <div class="titulo">Mision</div>

                <div class="imagen">
                    <img src="{{ asset('img/dmcy.jpg') }}">
                </div>

            </div>

            <!-- Slide 3 -->

            <div class="swiper-slide">
                <div class="titulo">Vision</div>
                <div class="imagen">
                    <img src="{{ asset('img/yacha.jpeg') }}">
            </div>
            </div>

        </div>

    </div>

        <!-- MENU VERTICAL -->

        <div class="menu">

        <div class="item activo">Mision</div>
            <div class="item">Vision</div>
            <div class="item">Nuestros canales</div>

        </div>
    
        <!-- seccion de informacion-->
 <section class="ruta container-fluid">

    <h2 class="text-center">
        Droguería cabildo mayor comprometida con el bienestar de cada comunero.
    </h2>

    <p class="text-center mt-3">
        Recuerda: puedes reclamar tus medicamentos en el punto de dispensación más cercano. 
        Sigue estos pasos:
    </p>

    <div class="row steps text-center mt-5">

        <!-- Paso 1 -->
        <div class="col-12 col-md-4 mb-4">
            <div class="circle">1</div>
            <p class="step-title">Lleva tu orden médica</p>
            <small>Presenta tu orden médica vigente y documento de identidad.</small>
        </div>

        <!-- Paso 2 -->
        <div class="col-12 col-md-4 mb-4">
            <div class="circle">2</div>
            <p class="step-title">Acércate al punto más cercano</p>
            <small>Dirígete al punto de dispensación.</small>
        </div>

        <!-- Paso 3 -->
        <div class="col-12 col-md-4 mb-4">
            <div class="circle">3</div>
            <p class="step-title">Reclama tu medicamento</p>
            <small>Entrega los documentos y recibe tus medicamentos.</small>
        </div>

    </div>

</section>

<!--========================================================== -->
                        <!--  servicios -->
<!--========================================================== -->
  
<section class="w-100">
    <h1>Nuestros sevicios</h1>
    <div class="row w-75 mx-auto" id="servicios-fila-1">       
        <div class="col-lg-6 col-md-12 col-sm-12 d-flex justify-content-start my-5 icono-wrap">
            <img src="./imgenes/sede.png" alt="desarrollo"   width="180" height="160">

            <div>
                <h3 class="fs-5 mt-4 px-4 pb-1">Nuestras sedes</h3>
                <p class="px-4">contaos 12 puntos de dispencaion en Departemto Cauca</p>
            </div>

        </div>

        <div class="col-lg-6 col-md-12 col-sm-12 d-flex justify-content-start  my-5 icono-wrap">
            <img src="./imgenes/sede.png" alt="concepto" width="180" height="160">

            <div>
                <h3 class="fs-5 mt-4 px-4 pb-1 icono-wrap">Pqrs</h3>
                <p class="px-4">aqui podras radicar tu solicitd felicitacion</p>
            </div>
        </div>   
    </div>
    
    <div class="row w-75 mx-auto mb-5" id="servicios-fila-2">       
        <div class="col-lg-6 col-md-12 col-sm-12 d-flex justify-content-start  my-5 icono-wrap">
            <img src="./imgenes/sede.png" alt="comunicaciones" width="180" height="160">

            <div>
                <h3 class="fs-5 mt-4 px-4 pb-1">Agenda turno</h3>
                <p class="px-4">Reserva tu turno.</p>
            </div>
        </div>

        <div class="col-lg-6 col-md-12 col-sm-12 d-flex justify-content-start my-5 icono-wrap">
            <img src="./imgenes/sede.png" alt="seo" width="180" height="160" >

            <div>
                <h3 class="fs-5 mt-4 px-4 pb-1">Nuestros Contactos</h3>
                <p class="px-4">Analizamos la eficiencia y optimizamos los sitios WEB</p>
            </div>
        </div>   
    </div>
  </section>



    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>

    var swiper = new Swiper(".mySlider",{
    direction: "vertical",
    loop:true,

    autoplay:{
    delay:4000
    },

    speed:900

    });

    const items = document.querySelectorAll(".item");

    swiper.on("slideChange",function(){

    items.forEach(el=>el.classList.remove("activo"));

    let index = swiper.realIndex;

    items[index].classList.add("activo");

    });

    </script>

</body>
</html>