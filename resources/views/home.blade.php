@extends('layouts.app')

@section('title', 'Diabolo -  Plataforma dedicada al circo')

@section('content')

<!-- Header Menu -->
<nav class="navbar navbar-expand-lg sticky-top align-items-center" style="background-color: var(--verde); border-bottom: 1px solid rgba(0,0,0,0.1);">
    <div class="container d-flex justify-content-between">
        <!-- Logo centrado -->
        <a class="navbar-brand d-flex align-items-center justify-content-center" href="{{ route('home') }}" style="height:50px;">
            <img src="{{ asset('images/DB logo.svg') }}" style="width:50px;" class="img-fluid m-0"/>
        </a>

        <!-- Botón hamburguesa -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menú -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="#Unete">Únete a nostros</a></li>
                <li class="nav-item"><a class="nav-link" href="#Diabolo">¿Qué es Diabolo?</a></li>
                <li class="nav-item"><a class="nav-link" href="#Publico">Público objetivo</a></li>
                <li class="nav-item"><a class="nav-link" href="#Soluciones">Soluciones integrales</a></li>
                <li class="nav-item"><a class="nav-link" href="#Comunidad">Comunidad</a></li>
            </ul>
        </div>
    </div>
</nav>

<div>
    <!-- Hero Banner -->
    <header class="hero d-flex align-items-start" style="background: var(--verde); padding-top: 70px; min-height:100vh;" id="Unete">
        <div class="container">
            <h1 class="hero-title fw-bold m-0 mb-4">Diabolo</h1>

            <div class="row align-items-start">
                <!-- Columna izquierda: texto + botón -->
                <div class="col-md-6">
                    <p class="fw-semibold" style="color:#000; margin-left:36px;">
                        Porque nos importa tu profesión
                    </p>
                    <a href="#Soluciones" class="btn btn-lg mt-3 rounded-1" style="background-color: var(--negro); color: white; margin-left:36px;">
                        Más información
                    </a>
                </div>

                <!-- Columna derecha: imagen -->
                <div class="col-12 col-md-6 text-center">
                    <img src="{{ asset('images/QR.png') }}" alt="Hero Image" class="img-fluid mb-3 d-flex align-item-center" style="height:300px; width:300px;">
                    <p class="fw-semibold mb-0 text-center" style="color: var(--negro)" >Accede a nuestra APP</p>
                </div>
            </div>
        </div>
    </header>

    <!-- Card Que es Diabolo -->
    <section id="Diabolo" class="d-flex align-items-center" style="background-color: var(--beige); min-height:44vh">
        <div class="container border border-dark p-5 shadow">
            <div class="row align-items-center justify-content-center">
                <div class="col-md-4 border-end d-flex flex-column justify-content-center align-items-center">
                    <div class="m-2">    
                        <h2 class="fw-black m-1 fs-1" style="font-family: CategoriesElegant;">Diabolo</h2>
                        <p class="text-muted small m-1">Porque nos importa tu profesión</p>
                    </div>
                </div>
                <div class="col-md-8 ps-md-5">
                    <p class="mb-0 fs-5">
                    <strong> DIABOLO </strong>conecta profesionales y oportunidades. <br>
                    Muestra tu talento y forma parte de una <strong>comunidad</strong> que valora tu trabajo. <br>
                    <strong> Tu profesión nos importa. </strong>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <div class="mx-auto my-4 rounded-pill" style="height:4px; width:50%; background: linear-gradient(to right, #CDE953, #CDE953);"></div>

    <!-- Publico Objetivo -->
    <section id="Publico" class="py-5" style="background-color: var(--beige);">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-5">
                    <h2 class="display-6 fw-bold mb-4">PÚBLICO <br>OBJETIVO</h2>
                    <p>Diabolo está diseñado para elevar el estándar de la industria circense, conectando a todos los actores clave del sector profesional.</p>
                </div>
                <div class="col-lg-7">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="target-box">
                                <span class="badge-pro mb-3 d-inline-block">Principal (B2C)</span>
                                <h5>Artistas y Técnicos</h5>
                                <p class="small text-muted">Acróbatas, malabaristas, músicos y gestores que buscan activamente integrarse o crecer en el sector profesional.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="target-box">
                                <span class="badge-pro mb-3 d-inline-block">Secundario (B2B)</span>
                                <h5>Empresas y Escuelas</h5>
                                <p class="small text-muted">Productores, escuelas de circo, directores de festivales y proveedores de material técnico industrial.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
     
    
    <!-- Card Soluciones Integrales -->
     <section id="Soluciones" class="py-5" style="background-color: var(--beige)">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold" style="font-family: CategoriesElegant">SOLUCIONES INTEGRALES</h2>
                <div class="bg-verde mx-auto" style="height: 4px; width: 60px;"></div>
            </div>
            <div class="container py-4">
                <div class="row g-2"> <!-- g-4 = gap entre columnas y filas -->
                    
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="service-card d-flex flex-column h-100">
                            <i class="bi bi-briefcase-fill service-icon fs-2 mb-3"></i>
                            <h4 class="fw-bold">Bolsa de Trabajo</h4>
                            <p class="small  mb-0">
                                Ofertas de bolos, residencias y contratos filtrados por disciplina.
                            </p>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="service-card d-flex flex-column h-100">
                            <i class="bi bi-cart-check-fill service-icon fs-2 mb-3"></i>
                            <h4 class="fw-bold">Marketplace</h4>
                            <p class="small mb-0">
                                Compra-venta y alquiler seguro de material técnico especializado.
                            </p>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="service-card d-flex flex-column h-100">
                            <i class="bi bi-newspaper service-icon fs-2 mb-3"></i>
                            <h4 class="fw-bold">Noticias y Ayudas</h4>
                            <p class="small mb-0">
                                Información curada sobre subvenciones y convocatorias del sector.
                            </p>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="service-card d-flex flex-column h-100">
                            <i class="bi bi-people-fill service-icon fs-2 mb-3"></i>
                            <h4 class="fw-bold">Networking</h4>
                            <p class="small mb-0">
                                Espacio para perfiles, portfolios multimedia y colaboraciones directas.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
     </section>

    <section class="py-5 bg-verde" id="Comunidad">
        <div class="container py-5 text-center">
            <h2 class="fw-black mb-4" style="font-family:CategoriesElegant">¿LISTO PARA EL PRÓXIMO BOLO?</h2>
            <p class="lead mb-5 fw-bold">Únete a la comunidad que aporta seguridad y trazabilidad al circo.</p>
            <button class="btn btn-lg px-5 py-3 rounded-1" style="background: var(--negro); color:var(--beige)">Solicitar Acceso Beta</button>
        </div>
    </section>

</div>
    <footer class="container-fluid pt-5 pb-2 m-0"style="background: var(--negro)">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h3 class="navbar-brand" style="color: var(--verde); font-family: CategoriesElegant">Diabolo</h3>
                    <p class="small mt-3" style="color: var(--beige)">Ecosistema digital para el profesional del circo.<br> Seguridad, trazabilidad e ímpetu bajo un mismo equilibrio.</p>
                </div>

                <div class="col-md-4 mb-4">
                    <h3 class="text-uppercase fw-bold fs-6" style="color: var(--verde);">Plataforma</h3>
                    <ul class="list-unstyled small mt-3">
                        <li class="mb-2"><a href="#" style="color: var(--beige); text-decoration: none;.">Networking Profesional</a></li>
                        <li class="mb-2"><a href="#" style="color: var(--beige); text-decoration: none;.">Marketplace de Material</a></li>
                        <li class="mb-2"><a href="#" style="color: var(--beige);text-decoration: none;.">Convocatorias de Ayudas</a></li>
                        <li class="mb-2"><a href="#" style="color: var(--beige); text-decoration: none;.">Bolsa de Trabajo</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h3 class="text-uppercase fw-bold fs-6" style="color: var(--verde)">Contacto</h3>
                    <p class="small"><a href="mailto:info@diabolo-app.com" style="color: var(--beige); text-decoration: none;.">info@diabolo-app.com</a></p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-verde fs-4"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="text-verde fs-4"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-top border-secondary mt-5 pt-4 text-center" style="color: var(--beige)">
                <p class="small">&copy; 2026 Diabolo App. Todos los derechos reservados. Profesional Only.</p>
            </div>
        </div>
    </footer>

    @endsection