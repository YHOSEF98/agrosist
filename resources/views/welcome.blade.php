
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Agrosist | Gestión Agroindustrial</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Instrument Sans', 'Segoe UI', sans-serif;
            background: #f5f4ed;
            color: #25352b;
            min-height: 100vh;
        }

        .page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.35fr 0.85fr;
        }

        /* Lado institucional */

        .hero {
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(135deg, rgba(19, 48, 34, .97), rgba(29, 72, 48, .91)),
                #193d2a;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 55px 8%;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 650px;
            height: 650px;
            right: -190px;
            bottom: -210px;
            border: 1px solid rgba(220, 190, 117, .18);
            border-radius: 50%;
            box-shadow:
                0 0 0 45px rgba(220, 190, 117, .035),
                0 0 0 100px rgba(220, 190, 117, .025);
        }

        .brand {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            border: 1px solid rgba(220, 190, 117, .65);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #d9bd79;
            font-size: 25px;
        }

        .brand-name {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .brand-subtitle {
            font-size: 10px;
            letter-spacing: 2.5px;
            color: #d1d9ce;
            margin-top: 3px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 620px;
            margin-top: 60px;
            margin-bottom: 70px;
        }

        .eyebrow {
            color: #d9bd79;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-family: Georgia, serif;
            font-size: clamp(42px, 5vw, 68px);
            font-weight: 400;
            line-height: 1.12;
            margin-bottom: 24px;
        }

        .hero h1 span {
            color: #d9bd79;
            font-style: italic;
        }

        .hero-description {
            max-width: 470px;
            color: #d0dbd1;
            font-size: 15px;
            line-height: 1.9;
        }

        .hero-line {
            width: 65px;
            height: 2px;
            background: #d9bd79;
            margin-top: 32px;
        }

        .hero-footer {
            position: relative;
            z-index: 2;
            color: #aebdaf;
            font-size: 11px;
            letter-spacing: 1px;
        }

        /* Ilustración botánica */

        .palm-art {
            position: absolute;
            right: 3%;
            bottom: 5%;
            width: min(48%, 520px);
            opacity: .22;
            pointer-events: none;
        }

        /* Panel de acceso */

        .access {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 45px;
            background: #f5f4ed;
        }

        .access-content {
            width: 100%;
            max-width: 370px;
        }

        .access-label {
            color: #758174;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .access h2 {
            font-family: Georgia, serif;
            font-size: 36px;
            font-weight: 400;
            color: #233c2c;
            margin-bottom: 13px;
        }

        .access-description {
            font-size: 14px;
            color: #788078;
            line-height: 1.7;
            margin-bottom: 35px;
        }

        .access-card {
            background: #fff;
            padding: 30px;
            border: 1px solid #e8e7df;
            border-radius: 13px;
            box-shadow: 0 12px 35px rgba(30, 50, 35, .055);
        }

        .access-card p {
            font-size: 13px;
            line-height: 1.7;
            color: #727b72;
            margin-bottom: 22px;
        }

        .access-button {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            padding: 15px 20px;
            background: #244c35;
            border: 1px solid #244c35;
            border-radius: 7px;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: .2s ease;
        }

        .access-button:hover {
            background: #193a28;
            border-color: #193a28;
            transform: translateY(-1px);
        }

        .access-note {
            margin-top: 27px;
            text-align: center;
            font-size: 11px;
            color: #969b91;
            line-height: 1.7;
        }

        .access-footer {
            margin-top: 55px;
            font-size: 11px;
            color: #969b91;
            text-align: center;
        }

        @media (max-width: 850px) {
            .page {
                grid-template-columns: 1fr;
            }

            .hero {
                min-height: 460px;
                padding: 35px 8%;
            }

            .hero-content {
                margin-top: 65px;
                margin-bottom: 45px;
            }

            .palm-art {
                width: 55%;
                right: -5%;
                bottom: 0;
            }

            .access {
                padding: 65px 25px;
            }
        }

        @media (max-width: 480px) {
            .hero {
                min-height: 410px;
            }

            .hero h1 {
                font-size: 43px;
            }

            .access h2 {
                font-size: 31px;
            }

            .palm-art {
                width: 70%;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <!-- Presentación institucional -->
    <section class="hero">

        <div class="brand">
            <div class="brand-icon">♧</div>

            <div>
                <div class="brand-name">AGROSIST</div>
                <div class="brand-subtitle">GESTIÓN AGROINDUSTRIAL</div>
            </div>
        </div>

        <div class="hero-content">

            <div class="eyebrow">
                Agricultura · Tecnología · Gestión
            </div>

            <h1>
                Cultivamos el futuro,
                <span>gestionamos el presente.</span>
            </h1>

            <p class="hero-description">
                Una plataforma para integrar y organizar los procesos
                administrativos y operativos del sector palmicultor,
                fortaleciendo la gestión y el seguimiento de cada
                actividad en el campo colombiano.
            </p>

            <div class="hero-line"></div>

        </div>

        <div class="hero-footer">
            SOLUCIONES PARA EL SECTOR PALMICULTOR COLOMBIANO
        </div>

        <!-- Ilustración decorativa de palma -->
        <svg class="palm-art"
             viewBox="0 0 500 600"
             fill="none"
             xmlns="http://www.w3.org/2000/svg">

            <path d="M260 600 C250 470 265 320 300 160"
                  stroke="#D9BD79" stroke-width="8"
                  stroke-linecap="round"/>

            <g stroke="#D9BD79" stroke-width="5"
               stroke-linecap="round">

                <path d="M300 160 C220 70 110 65 40 100 C140 105 220 140 300 160"/>
                <path d="M300 160 C230 40 180 15 120 10 C190 65 240 110 300 160"/>
                <path d="M300 160 C290 40 340 5 400 0 C350 70 325 115 300 160"/>
                <path d="M300 160 C380 70 440 80 490 120 C410 115 350 135 300 160"/>
                <path d="M300 160 C390 135 455 170 480 225 C410 190 350 175 300 160"/>
                <path d="M300 160 C220 145 160 185 125 245 C200 200 250 175 300 160"/>

                <path d="M300 160 L40 100"/>
                <path d="M300 160 L120 10"/>
                <path d="M300 160 L400 0"/>
                <path d="M300 160 L490 120"/>
                <path d="M300 160 L480 225"/>
                <path d="M300 160 L125 245"/>

            </g>

            <g stroke="#D9BD79" stroke-width="3" opacity=".65">
                <path d="M250 600 C180 500 140 440 110 350"/>
                <path d="M250 600 C190 520 90 490 35 450"/>
                <path d="M250 600 C300 500 380 450 455 420"/>
            </g>

        </svg>

    </section>

    <!-- Acceso al sistema -->
    <section class="access">

        <div class="access-content">

            <div class="access-label">
                Plataforma de gestión
            </div>

            @auth

                <h2>Bienvenido de nuevo.</h2>

                <p class="access-description">
                    Tu espacio de trabajo está disponible.
                    Ingresa al sistema para continuar gestionando
                    las operaciones de Agrosist.
                </p>

                <div class="access-card">
                    <p>
                        Accede al panel principal para consultar
                        información y administrar los procesos
                        de tu organización.
                    </p>

                    <a href="{{ route('dashboard') }}"
                       class="access-button">
                        Ir al Dashboard →
                    </a>
                </div>

            @else

                <h2>Bienvenido a Agrosist.</h2>

                <p class="access-description">
                    Ingresa con tus credenciales para acceder
                    a las herramientas de gestión de la plataforma.
                </p>

                <div class="access-card">

                    <p>
                        Esta plataforma es de acceso autorizado.
                        Utiliza tu cuenta institucional para ingresar.
                    </p>

                    <a href="{{ route('login') }}"
                       class="access-button">
                        Iniciar sesión →
                    </a>

                </div>

            @endauth

            <div class="access-note">
                Gestión de información · Control operativo · Seguimiento
            </div>

        </div>

        <div class="access-footer">
            © {{ date('Y') }} Agrosist. Todos los derechos reservados.
        </div>

    </section>

</div>

</body>
</html>
