@extends('client.home.layouts.app')

@section('meta')
    <meta name="description" content="{{ $description ?? 'buyhere : ' . $page->title }}">
    <meta name="keywords" content="{{ $keywords ?? 'buyhere, gadgets, électronique, conditions' }}">

    <!-- Open Graph -->
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description ?? $page->summary }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="buyhere">
    <meta property="og:image" content="{{ asset('assets/buyhere/logo-buyhere.png') }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description ?? $page->summary }}">
@endsection

@section('title', $title)

@section('content')
<!-- En-tête de la page avec couleur buyhere -->
<section class="legal-hero py-5">
    <div class="container position-relative z-1">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <div class="hero-badge mb-4">
                    <span class="badge-legal">
                        <i class="fas fa-shield-alt me-2"></i>Document officiel
                    </span>
                </div>
                <h1 class="display-5 fw-bold mb-3">{{ $page->title }}</h1>
                <p class="lead mb-4">{{ $page->summary }}</p>
                <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap">
                    <div class="date-badge">
                        <i class="fas fa-calendar-alt me-2"></i>
                        Mise à jour : {{ $page->last_modified_at?->format('d/m/Y') ?? $page->published_at->format('d/m/Y') }}
                    </div>
                    @if($page->version > 1)
                        <div class="version-badge">
                            <i class="fas fa-code-branch me-2"></i>Version {{ $page->version }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- Éléments décoratifs -->
    <div class="hero-decoration">
        <div class="circle circle-1"></div>
        <div class="circle circle-2"></div>
        <div class="circle circle-3"></div>
    </div>
</section>

<!-- Contenu de la page -->
<section class="legal-content py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <!-- Table des matières améliorée -->
                <div class="toc-wrapper mb-4">
                    <div class="toc-header">
                        <i class="fas fa-list-ul me-2"></i>
                        <h5 class="mb-0">Sommaire</h5>
                        <span class="toc-toggle ms-auto" onclick="toggleToc()">
                            <i class="fas fa-chevron-up"></i>
                        </span>
                    </div>
                    <div id="table-of-contents" class="toc-body">
                        <!-- Généré par JavaScript -->
                    </div>
                </div>

                <!-- Contenu principal avec style buyhere -->
                <div class="content-card">
                    <div class="content-header">
                        <div class="watermark">
                            <i class="fas fa-file-contract"></i>
                        </div>
                    </div>
                    <div class="content-body">
                        <div class="legal-content-body">
                            {!! $page->content !!}
                        </div>
                    </div>
                    <div class="content-footer">
                        <div class="signature-line"></div>
                        <p class="signature-text">
                            <i class="fas fa-check-circle me-2" style="color: #1B5778;"></i>
                            Document publié par buyhere
                        </p>
                    </div>
                </div>

                <!-- Section contact améliorée -->
                <div class="contact-card mt-5">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex">
                                <div class="contact-icon">
                                    <i class="fas fa-headset"></i>
                                </div>
                                <div class="contact-info">
                                    <h4 class="mb-2">Une question ?</h4>
                                    <p class="mb-0">
                                        Notre équipe est à votre disposition pour vous accompagner.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="{{ route('contact') }}" style="color: #123F58" class="btn-contact">
                                <span>Nous contacter</span>
                                <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Actions document -->
                <div class="document-actions mt-4">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <a href="#" class="action-btn print-btn" style="color: #123F58" onclick="window.print()">
                                <i class="fas fa-print me-2"></i>
                                Imprimer
                                <span class="btn-hint">Ctrl+P</span>
                            </a>
                        </div>
                        {{-- <div class="col-sm-6">
                            <a href="#" class="action-btn download-btn" id="downloadPdf">
                                <i class="fas fa-file-pdf me-2"></i>
                                Télécharger PDF
                                <span class="btn-hint">.pdf</span>
                            </a>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    /* === COULEUR PRINCIPALE BUYHERE === */
    :root {
        --sodafill: #1B5778;
        --sodafill-light: rgba(27, 87, 120, 0.1);
        --sodafill-dark: #123F58;
        --sodafill-gradient: linear-gradient(135deg, #1B5778 0%, #123F58 100%);
    }

    /* === HERO SECTION === */
    .legal-hero {
        background: linear-gradient(165deg, #ffffff 0%, #f8fcff 100%);
        position: relative;
        overflow: hidden;
        padding: 80px 0;
        border-bottom: 1px solid rgba(27, 87, 120, 0.1);
    }

    .hero-decoration {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
    }

    .circle {
        position: absolute;
        border-radius: 50%;
        background: var(--sodafill-light);
    }

    .circle-1 {
        width: 300px;
        height: 300px;
        top: -150px;
        right: -100px;
        opacity: 0.3;
    }

    .circle-2 {
        width: 200px;
        height: 200px;
        bottom: -100px;
        left: -50px;
        opacity: 0.2;
        background: rgba(27, 87, 120, 0.05);
    }

    .circle-3 {
        width: 150px;
        height: 150px;
        top: 50%;
        left: 20%;
        opacity: 0.1;
    }

    .badge-legal {
        display: inline-block;
        padding: 8px 20px;
        background: var(--sodafill-light);
        color: var(--sodafill);
        border-radius: 50px;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 0.5px;
        border: 1px solid rgba(27, 87, 120, 0.2);
    }

    .date-badge, .version-badge {
        padding: 6px 16px;
        background: white;
        border-radius: 50px;
        font-size: 13px;
        color: #555;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        border: 1px solid rgba(0,0,0,0.05);
    }

    /* === TABLE DES MATIÈRES === */
    .toc-wrapper {
        background: white;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.02);
        border: 1px solid rgba(27, 87, 120, 0.1);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .toc-header {
        padding: 18px 24px;
        background: rgba(27, 87, 120, 0.02);
        border-bottom: 1px solid rgba(27, 87, 120, 0.1);
        display: flex;
        align-items: center;
        color: var(--sodafill);
        font-weight: 600;
        cursor: pointer;
    }

    .toc-toggle {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
        border-radius: 50%;
        color: var(--sodafill);
        transition: all 0.3s;
    }

    .toc-toggle:hover {
        background: var(--sodafill);
        color: white;
    }

    .toc-body {
        padding: 0;
        max-height: 500px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .toc-body.collapsed {
        max-height: 0;
        padding: 0;
    }

    #table-of-contents ul {
        list-style: none;
        padding: 20px 24px;
        margin: 0;
        background: white;
    }

    #table-of-contents li {
        margin-bottom: 8px;
    }

    #table-of-contents li:last-child {
        margin-bottom: 0;
    }

    #table-of-contents a {
        text-decoration: none;
        color: #4a5568;
        display: inline-block;
        padding: 6px 12px;
        border-radius: 6px;
        transition: all 0.2s;
        font-size: 14px;
    }

    #table-of-contents a:hover {
        background: var(--sodafill-light);
        color: var(--sodafill);
        transform: translateX(5px);
    }

    /* === CARTE DE CONTENU PRINCIPAL === */
    .content-card {
        background: white;
        border-radius: 24px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
        border: 1px solid rgba(27, 87, 120, 0.15);
        position: relative;
        overflow: hidden;
    }

    .content-header {
        position: relative;
        height: 8px;
        background: var(--sodafill-gradient);
    }

    .watermark {
        position: absolute;
        bottom: -30px;
        right: 30px;
        font-size: 120px;
        color: rgba(27, 87, 120, 0.03);
        pointer-events: none;
    }

    .content-body {
        padding: 40px;
    }

    .content-footer {
        padding: 20px 40px;
        background: rgba(27, 87, 120, 0.02);
        border-top: 1px solid rgba(27, 87, 120, 0.1);
    }

    .signature-line {
        width: 100px;
        height: 2px;
        background: var(--sodafill-gradient);
        margin-bottom: 15px;
    }

    .signature-text {
        color: #4a5568;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 0;
    }

    /* === STYLES POUR LE CONTENU LÉGAL === */
    .legal-content-body {
        font-size: 1.05rem;
        line-height: 1.8;
        color: #2d3748;
    }

    .legal-content-body h1,
    .legal-content-body h2,
    .legal-content-body h3,
    .legal-content-body h4 {
        color: #1a202c;
        font-weight: 700;
        letter-spacing: -0.02em;
        margin-top: 2.5rem;
        margin-bottom: 1.25rem;
    }

    .legal-content-body h2 {
        font-size: 1.8rem;
        border-bottom: 2px solid rgba(27, 87, 120, 0.2);
        padding-bottom: 0.75rem;
        position: relative;
    }

    .legal-content-body h2::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 60px;
        height: 2px;
        background: var(--sodafill-gradient);
    }

    .legal-content-body h3 {
        font-size: 1.4rem;
        color: var(--sodafill-dark);
    }

    .legal-content-body p {
        margin-bottom: 1.5rem;
    }

    .legal-content-body a {
        color: var(--sodafill);
        text-decoration: none;
        border-bottom: 1px solid rgba(27, 87, 120, 0.3);
        transition: all 0.2s;
    }

    .legal-content-body a:hover {
        color: var(--sodafill-dark);
        border-bottom-color: var(--sodafill);
    }

    .legal-content-body ul,
    .legal-content-body ol {
        margin-bottom: 1.5rem;
        padding-left: 2rem;
    }

    .legal-content-body li {
        margin-bottom: 0.5rem;
    }

    .legal-content-body blockquote {
        border-left: 4px solid var(--sodafill);
        padding: 1rem 1.5rem;
        margin: 1.5rem 0;
        background: rgba(27, 87, 120, 0.02);
        border-radius: 0 12px 12px 0;
        color: #4a5568;
        font-style: italic;
    }

    .legal-content-body strong {
        color: var(--sodafill-dark);
    }

    /* === CARTE DE CONTACT === */
    .contact-card {
        background: white;
        border-radius: 20px;
        padding: 32px;
        border: 1px solid rgba(27, 87, 120, 0.2);
        background: linear-gradient(to right, white, rgba(27, 87, 120, 0.02));
    }

    .contact-icon {
        width: 60px;
        height: 60px;
        background: var(--sodafill-light);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 20px;
    }

    .contact-icon i {
        font-size: 28px;
        color: var(--sodafill);
    }

    .contact-info h4 {
        color: #1a202c;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .contact-info p {
        color: #718096;
        font-size: 15px;
    }

    .btn-contact {
        display: inline-flex;
        align-items: center;
        padding: 14px 32px;
        background: var(--sodafill-gradient);
        color: white;
        text-decoration: none;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(27, 87, 120, 0.3);
    }

    .btn-contact:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(27, 87, 120, 0.4);
        color: white;
    }

    /* === ACTIONS DOCUMENT === */
    .document-actions {
        margin-top: 30px;
    }

    .action-btn {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 24px;
        background: white;
        border: 1px solid rgba(27, 87, 120, 0.2);
        border-radius: 12px;
        color: #2d3748;
        text-decoration: none;
        transition: all 0.3s;
    }

    .action-btn:hover {
        background: rgba(27, 87, 120, 0.02);
        border-color: var(--sodafill);
        color: var(--sodafill);
        transform: translateY(-2px);
    }

    .btn-hint {
        font-size: 12px;
        color: #a0aec0;
        margin-left: 10px;
    }

    .print-btn:hover, .download-btn:hover {
        background: white;
    }

    /* === RESPONSIVE === */
    @media (max-width: 992px) {
        .legal-hero {
            padding: 60px 0;
        }

        .content-body {
            padding: 30px;
        }

        .legal-content-body h2 {
            font-size: 1.6rem;
        }
    }

    @media (max-width: 768px) {
        .legal-hero {
            padding: 40px 0;
        }

        .legal-hero h1 {
            font-size: 2rem;
        }

        .content-body {
            padding: 25px;
        }

        .contact-card {
            padding: 24px;
        }

        .contact-icon {
            width: 50px;
            height: 50px;
        }

        .contact-icon i {
            font-size: 24px;
        }

        .btn-contact {
            width: 100%;
            justify-content: center;
        }

        .document-actions .col-sm-6 {
            margin-bottom: 15px;
        }
    }

    @media (max-width: 576px) {
        .legal-hero h1 {
            font-size: 1.75rem;
        }

        .content-body {
            padding: 20px;
        }

        .legal-content-body {
            font-size: 1rem;
        }

        .legal-content-body h2 {
            font-size: 1.4rem;
        }

        .legal-content-body h3 {
            font-size: 1.2rem;
        }

        .badge-legal {
            padding: 6px 16px;
            font-size: 12px;
        }

        .date-badge, .version-badge {
            padding: 4px 12px;
            font-size: 12px;
        }

        .toc-header {
            padding: 15px 20px;
        }

        #table-of-contents ul {
            padding: 15px 20px;
        }
    }

    /* === ANIMATIONS === */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .legal-hero, .toc-wrapper, .content-card, .contact-card {
        animation: fadeInUp 0.6s ease-out forwards;
    }

    .toc-wrapper {
        animation-delay: 0.1s;
    }

    .content-card {
        animation-delay: 0.2s;
    }

    .contact-card {
        animation-delay: 0.3s;
    }

    .document-actions {
        animation: fadeInUp 0.6s ease-out 0.4s forwards;
        opacity: 0;
    }
</style>
@endpush

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Générer la table des matières
    const headings = document.querySelectorAll('.legal-content-body h2, .legal-content-body h3');
    const toc = document.getElementById('table-of-contents');

    if (headings.length > 0 && toc) {
        let tocHTML = '<ul class="mb-0">';
        let hasContent = false;

        headings.forEach((heading, index) => {
            if (!heading.id) {
                heading.id = `section-${index}`;
            }

            const level = heading.tagName.toLowerCase() === 'h2' ? 'fw-bold' : 'ms-4';
            const icon = heading.tagName.toLowerCase() === 'h2' ? 'fa-file-lines' : 'fa-circle';

            tocHTML += `<li class="${level}">`;
            tocHTML += `<a href="#${heading.id}">`;
            tocHTML += `<i class="fas ${icon} me-2" style="color: #1B5778; font-size: 12px;"></i>`;
            tocHTML += `${heading.textContent}</a>`;
            tocHTML += '</li>';

            hasContent = true;
        });

        tocHTML += '</ul>';

        if (hasContent) {
            toc.innerHTML = tocHTML;
        } else {
            toc.innerHTML = '<p class="text-muted p-4 mb-0">Aucune section disponible</p>';
        }
    }

    // Toggle table des matières
    window.toggleToc = function() {
        const tocBody = document.querySelector('.toc-body');
        const toggleIcon = document.querySelector('.toc-toggle i');

        tocBody.classList.toggle('collapsed');

        if (tocBody.classList.contains('collapsed')) {
            toggleIcon.className = 'fas fa-chevron-down';
        } else {
            toggleIcon.className = 'fas fa-chevron-up';
        }
    };

    // Téléchargement PDF
    document.getElementById('downloadPdf')?.addEventListener('click', function(e) {
        e.preventDefault();

        // Créer une version imprimable
        const content = document.querySelector('.legal-content-body').innerHTML;
        const title = document.querySelector('.legal-hero h1').innerText;

        const printWindow = window.open('', '_blank', 'width=800,height=600');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>${title} | buyhere</title>
                <meta charset="utf-8">
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        line-height: 1.6;
                        color: #333;
                        max-width: 800px;
                        margin: 0 auto;
                        padding: 40px 20px;
                    }
                    h1 { color: #1B5778; }
                    h2 { border-bottom: 2px solid #1B5778; padding-bottom: 10px; }
                    a { color: #1B5778; }
                    .watermark-pdf {
                        position: fixed;
                        bottom: 20px;
                        right: 20px;
                        opacity: 0.1;
                        font-size: 50px;
                    }
                </style>
            </head>
            <body>
                <div class="watermark-pdf">buyhere</div>
                <h1>${title}</h1>
                ${content}
            </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.focus();
        setTimeout(() => {
            printWindow.print();
        }, 250);
    });

    // Smooth scroll pour les ancres
    document.querySelectorAll('#table-of-contents a').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);

            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Surbrillance des sections au scroll
    const observerOptions = {
        threshold: 0.3,
        rootMargin: '0px 0px -100px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const id = entry.target.id;
                document.querySelectorAll('#table-of-contents a').forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === `#${id}`) {
                        link.classList.add('active');
                        link.style.color = '#1B5778';
                        link.style.fontWeight = '600';
                    }
                });
            }
        });
    }, observerOptions);

    document.querySelectorAll('.legal-content-body h2, .legal-content-body h3').forEach(heading => {
        observer.observe(heading);
    });
});
</script>
@endpush
