<!Doctype html>
<html class="no-js" lang="pt-br">
    <head>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    window.addEventListener('load', function () {
        var loadAnalytics = function () {
            var analyticsScript = document.createElement('script');
            analyticsScript.src = 'https://www.googletagmanager.com/gtag/js?id=G-7WM4MWQR9N';
            analyticsScript.async = true;
            document.head.appendChild(analyticsScript);
            gtag('js', new Date());
            gtag('config', 'G-7WM4MWQR9N');
        };

        if ('requestIdleCallback' in window) {
            requestIdleCallback(loadAnalytics, { timeout: 2000 });
        } else {
            setTimeout(loadAnalytics, 1200);
        }
    }, { once: true });
    </script>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    @php
        $pageTitle = $metaTitle ?? ($title ?? (isset($kw) ? $kw : 'Manstec - Compressores de Ar'));
        $pageDescription = $metaDescription ?? (isset($kw)
            ? 'Soluções técnicas da Manstec para compressores de ar, ar comprimido industrial, manutenção, eficiência energética e redução de paradas.'
            : 'Soluções completas em manutenção de compressores de ar, redes de ar comprimido, eficiência energética e suporte técnico industrial.');
        $pageKeywords = $metaKeywords ?? ($kw ?? 'manutenção de compressores de ar, compressores industriais, ar comprimido industrial, Manstec');
        $requestPath = trim(app('request')->getPathInfo(), '/');
        // APP_URL remains reliable when HTTPS is terminated before PHP by a proxy.
        $siteUrl = rtrim((string) env('APP_URL', ''), '/');
        if ($siteUrl === '') {
            $siteUrl = rtrim(URL('/'), '/');
        }
        $pageCanonical = $canonicalUrl ?? $siteUrl . ($requestPath ? '/' . $requestPath : '');
        $pageImage = $metaImage ?? $siteUrl . '/assets/img/manstec.png';
        $pageType = $schemaType ?? 'website';
        $christmasThemeActive = \App\Support\ChristmasTheme::isActive();
        $headerLogo = $christmasThemeActive ? '/assets/img/christmas/manstec-logo-natal.webp' : '/assets/img/manstec-opt.webp';
        $schemaAbout = $schemaAbout ?? [];
        $schemaMentions = $schemaMentions ?? [];
        $articleLocation = $articleLocation ?? null;
        $articleFaq = $articleFaq ?? [];
        $baseAssetUrl = $siteUrl;
        $preloadImages = $preloadImages ?? [];
        $fontPreloads = [
            '/assets/fonts/roboto-latin.woff2',
            '/assets/fonts/teko-latin.woff2',
        ];
        $criticalStyles = [
            '/assets/css/local-fonts.css',
            '/assets/css/bootstrap.min.css',
            '/assets/css/swiper.min.css',
            '/assets/css/main.css',
        ];
        $deferredStyles = [
            '/assets/css/all.min.css',
            '/assets/css/animate.css',
            '/assets/css/magnific-popup.css',
            '/assets/css/nice-select.css',
            '/assets/css/custom_style.css',
            '/assets/css/style.css',
        ];
        if ($christmasThemeActive) {
            $criticalStyles[] = '/assets/css/christmas.css?v=20261208-2';
        }
    @endphp
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="keywords" content="{{ $pageKeywords }}">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <link rel="canonical" href="{{ $pageCanonical }}">
    <link rel="describedby" href="{{ $siteUrl }}/llms.txt">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:type" content="{{ $pageType === 'Article' ? 'article' : 'website' }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $pageCanonical }}">
    <meta property="og:site_name" content="Manstec Compressores">
    <meta property="og:image" content="{{ $pageImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $pageImage }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="{{ $siteUrl }}/assets/img/manstec.png">
    <link rel="preconnect" href="https://www.googletagmanager.com" crossorigin>
    <style>
      .skip-link { position:absolute; left:1rem; top:-4rem; z-index:9999; padding:.75rem 1rem; background:#ffffff; color:#082a58; font-weight:700; }
      .skip-link:focus { top:1rem; outline:3px solid #fc5220; }
    </style>

    @foreach ($fontPreloads as $fontPreload)
    <link rel="preload" as="font" href="{{ $baseAssetUrl . $fontPreload }}" type="font/woff2" crossorigin>
    @endforeach

    @foreach ($preloadImages as $preloadImage)
    <link rel="preload" as="image" href="{{ $preloadImage['href'] }}"@if(!empty($preloadImage['fetchpriority'])) fetchpriority="{{ $preloadImage['fetchpriority'] }}"@endif>
    @endforeach

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": ["ProfessionalService", "LocalBusiness"],
          "@id": "{{ $siteUrl }}/#manstec",
          "name": "Manstec Compressores",
          "url": "{{ $siteUrl }}",
          "image": "{{ $siteUrl }}/assets/img/manstec.png",
          "email": "comercial@mansteccompressores.com.br",
          "telephone": ["+351969558556", "+5511959781897", "+551146478222"],
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "Rua Arapiraca, 311 - Jardim Napoli",
            "addressLocality": "Itaquaquecetuba",
            "addressRegion": "SP",
            "postalCode": "08595-620",
            "addressCountry": "BR"
          },
          "areaServed": [
            {"@type": "Country", "name": "Brasil"},
            {"@type": "Place", "name": "Alto Tietê, São Paulo, Brasil"},
            {"@type": "City", "name": "Arujá", "address": {"@type": "PostalAddress", "addressRegion": "SP", "addressCountry": "BR"}},
            {"@type": "City", "name": "Biritiba-Mirim", "address": {"@type": "PostalAddress", "addressRegion": "SP", "addressCountry": "BR"}},
            {"@type": "City", "name": "Ferraz de Vasconcelos", "address": {"@type": "PostalAddress", "addressRegion": "SP", "addressCountry": "BR"}},
            {"@type": "City", "name": "Guararema", "address": {"@type": "PostalAddress", "addressRegion": "SP", "addressCountry": "BR"}},
            {"@type": "City", "name": "Guarulhos", "address": {"@type": "PostalAddress", "addressRegion": "SP", "addressCountry": "BR"}},
            {"@type": "City", "name": "Itaquaquecetuba", "address": {"@type": "PostalAddress", "addressRegion": "SP", "addressCountry": "BR"}},
            {"@type": "City", "name": "Mogi das Cruzes", "address": {"@type": "PostalAddress", "addressRegion": "SP", "addressCountry": "BR"}},
            {"@type": "City", "name": "Poá", "address": {"@type": "PostalAddress", "addressRegion": "SP", "addressCountry": "BR"}},
            {"@type": "City", "name": "Salesópolis", "address": {"@type": "PostalAddress", "addressRegion": "SP", "addressCountry": "BR"}},
            {"@type": "City", "name": "Santa Isabel", "address": {"@type": "PostalAddress", "addressRegion": "SP", "addressCountry": "BR"}},
            {"@type": "City", "name": "Suzano", "address": {"@type": "PostalAddress", "addressRegion": "SP", "addressCountry": "BR"}}
          ],
          "contactPoint": [
            {"@type": "ContactPoint", "telephone": "+5511959781897", "email": "comercial@mansteccompressores.com.br", "contactType": "atendimento comercial", "availableLanguage": ["pt-BR"]},
            {"@type": "ContactPoint", "telephone": "+351969558556", "contactType": "atendimento de emergencia", "availableLanguage": ["pt-BR"]}
          ],
          "knowsAbout": ["Compressores de ar", "Manutenção de compressores", "Ar comprimido industrial", "Redes de ar comprimido", "Eficiência energética industrial"],
          "sameAs": ["https://www.instagram.com/manstec_compressores/"],
          "description": "Manutenção de compressores de ar, redes de ar comprimido, auditoria técnica, eficiência energética e suporte industrial."
        },
        {
          "@type": "WebSite",
          "@id": "{{ $siteUrl }}/#website",
          "url": "{{ $siteUrl }}",
          "name": "Manstec Compressores",
          "inLanguage": "pt-BR",
          "publisher": {"@id": "{{ $siteUrl }}/#manstec"}
        },
        {
          "@type": "WebPage",
          "@id": {!! json_encode($pageCanonical . '#webpage', JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!},
          "url": {!! json_encode($pageCanonical, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!},
          "name": {!! json_encode($pageTitle, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!},
          "description": {!! json_encode($pageDescription, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!},
          "inLanguage": "pt-BR",
          "isPartOf": {"@id": "{{ $siteUrl }}/#website"},
          "about": {"@id": "{{ $siteUrl }}/#manstec"}
        }
      ]
    }
    </script>

    @if(($schemaType ?? '') === 'Article')
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Article",
      "headline": {!! json_encode($pageTitle, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!},
      "description": {!! json_encode($pageDescription, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!},
      "image": {!! json_encode($pageImage, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!},
      "author": {"@id": "{{ $siteUrl }}/#manstec"},
      "publisher": {"@id": "{{ $siteUrl }}/#manstec"},
      "datePublished": {!! json_encode($datePublished ?? '2026-06-09') !!},
      "dateModified": {!! json_encode($dateModified ?? '2026-06-09') !!},
      "inLanguage": "pt-BR",
      "mainEntityOfPage": {"@id": {!! json_encode($pageCanonical . '#webpage', JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}}
      @if(!empty($schemaAbout))
      ,"about": {!! json_encode($schemaAbout, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
      @endif
      @if(!empty($schemaMentions))
      ,"mentions": {!! json_encode($schemaMentions, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
      @endif
      @if(!empty($articleLocation))
      ,"contentLocation": {!! json_encode($articleLocation, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
      @endif
    }
    </script>
    @endif

    @if(!empty($articleFaq))
    <script type="application/ld+json">
    {"@context":"https://schema.org","@type":"FAQPage","mainEntity":[
      @foreach($articleFaq as $faq)
      {"@type":"Question","name":{!! json_encode($faq['question'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!},"acceptedAnswer":{"@type":"Answer","text":{!! json_encode($faq['answer'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}}}@if(!$loop->last),@endif
      @endforeach
    ]}
    </script>
    @endif

    <!-- CSS -->
    @foreach ($criticalStyles as $criticalStyle)
    <link rel="stylesheet" href="{{ $baseAssetUrl . $criticalStyle }}">
    @endforeach

    @foreach ($deferredStyles as $deferredStyle)
    <link rel="preload" as="style" href="{{ $baseAssetUrl . $deferredStyle }}" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ $baseAssetUrl . $deferredStyle }}"></noscript>
    @endforeach
</head>

    <body class="fd-home-1{{ $christmasThemeActive ? ' manstec-festive' : '' }}" >
        <a class="skip-link" href="#conteudo-principal">Pular para o conteúdo principal</a>

        <div id="cotacao-modal" class="cotacao-modal-bg" style="display: none;">
            <div class="cotacao-modal">
                <div class="cotacao-modal-header">
                    <span><i class="fa-solid fa-truck"></i> Cotação de Frete via WhatsApp</span>
                    <span class="cotacao-modal-close" onclick="closeCotacaoModal()">×</span>
                </div>
                <div class="cotacao-modal-body">
                    <div class="cotacao-modal-info">
                        <i class="fa-solid fa-circle-info"></i>
                        Envie sua cotação via WhatsApp e nossos especialistas entrarão em contato com você.
                    </div>
                    <form id="cotacao-form" autocomplete="off">
                        <div class="cotacao-modal-row">
                            <input type="text" name="origin" id="modal-origin" placeholder="Origem" required>
                            <input type="text" name="destination" id="modal-destination" placeholder="Destino" required>
                        </div>
                        <div class="cotacao-modal-row">
                            <input type="text" name="name" id="modal-name" placeholder="Nome" required>
                            <input type="tel" name="whatsapp" id="modal-whatsapp" placeholder="WhatsApp" required>
                        </div>
                        <div class="cotacao-modal-row">
                            <textarea name="message" id="modal-message" rows="2" placeholder="Descrição"></textarea>
                        </div>
                        <button type="submit" class="cotacao-modal-btn">
                            <i class="fa-brands fa-whatsapp"></i> Enviar via WhatsApp
                        </button>
                    </form>
                </div>
            </div>
        </div>

<div class="phone-call cbh-phone cbh-green cbh-show cbh-static" id="clbh_phone_div"><a id="WhatsApp-button" href="https://wa.me/351969558556?text=Ol%C3%A1,%20gostaria%20de%20falar%20com%20voc%C3%AA!" target="_blank" rel="noopener" class="phoneJs" aria-label="Falar com a Manstec pelo WhatsApp"><div class="cbh-ph-circle"></div><div class="cbh-ph-circle-fill"></div><div class="cbh-ph-img-circle1"></div></a></div>

@include('includes.emergency-popup')

        <div class="fx-header-2-area">
            <div class="fx-header-2-container">
                <div class="fx-header-2-wrap">
                    <div class="fx-header-2-logo-box">
                        <a href="{{ url('/') }}" aria-label="Manstec Compressores" class="fx-header-2-main-logo">
                            <img src="{{ $siteUrl . $headerLogo }}" alt="Manstec Compressores de Ar" width="{{ $christmasThemeActive ? 480 : 150 }}" height="{{ $christmasThemeActive ? 328 : 150 }}" decoding="async" fetchpriority="high" style="width:150px;height:auto;{{ $christmasThemeActive ? 'filter:drop-shadow(0 0 1px rgba(255,255,255,.9));' : '' }}">
                        </a>
                    </div>

                    <div class="fx-header-2-right">
                        <div class="fx-header-2-top">
                            <ul class="fx-contact-list">
                                <li>
                                    <a href="mailto:comercial@mansteccompressores.com.br" aria-label="Enviar e-mail para a Manstec">
                                        <i class="fa-regular fa-envelope"></i>
                                        comercial@mansteccompressores.com.br
                                    </a>
                                </li>
                                <li>
                                    <a href="https://wa.me/5511959781897?text=Ol%C3%A1,%20gostaria%20de%20falar%20com%20voc%C3%AA!" aria-label="Falar com a Manstec pelo WhatsApp" target="_blank" rel="noopener">
                                        <i class="fa-regular fa-phone-volume"></i>
                                        +55 (11) 95978-1897
                                    </a>
                                </li>
                            </ul>
                            <div class="fx-social-icon">
							 <a href="https://www.instagram.com/manstec_compressores/" class="fx-social-icon-btn" aria-label="Abrir Instagram da Manstec" target="_blank" rel="noopener">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                               
                            </div>
                        </div>

                        <div class="fx-header-2-main">
                            <nav class="main-navigation has-header-2 d-none d-lg-block" aria-label="Menu principal">
                                <ul id="main-nav" class="nav navbar-nav clearfix">
                                    <li>
                                        <a class="is-active" href="{{ url('/') }}">Home</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('/') }}/sobre-nos">Sobre Nós</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('/') }}/compressores-de-ar">Área de Atuação</a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ url('/') }}/#nossos-servicos">Nossos Serviços</a>
                                        <ul class="dropdown-menu clearfix">
                                            <li><a href="{{ url('/') }}/manutencao-preventiva">Manutenção Preventiva</a></li>
                                            <li><a href="{{ url('/') }}/manutencao-corretiva">Manutenção Corretiva e Diagnósticos</a></li>
                                            <li><a href="{{ url('/') }}/kits-de-servico">Kits de Serviço e Peças Originais</a></li>
                                            <li><a href="{{ url('/') }}/contratos-de-servico">Contratos de Serviço Fixo</a></li>
                                            <li><a href="{{ url('/') }}/auditoria-e-inspecoes">Auditorias e Inspeções</a></li>
                                            <li><a href="{{ url('/') }}/monitoramento-e-upgrade">Monitoramento e Upgrade</a></li>
                                            <li><a href="{{ url('/') }}/redes-de-ar">Projetos e Manutenção em Redes de Ar</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="{{ url('/') }}/redes-de-ar">Redes de Ar</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('/') }}/blog">Blog</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('/') }}/contato">Contato</a>
                                    </li>
                                </ul>
                            </nav>

                            <div class="fx-header-2-action-link d-flex align-items-center justify-content-end">
                                <a href="{{ url('/') }}/contato" aria-label="Solicitar cotação com a Manstec" class="fx-pr-btn-1 has-hover-border">
                                    <span class="text" data-back="Solicite sua Cotação" data-front="Solicite sua Cotação"></span>
                                </a>

                                <button type="button" aria-label="Abrir menu" class="fx-menu-btn-1 offcanvas_toggle">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <main id="conteudo-principal">

