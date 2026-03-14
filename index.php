<?php
$projects = [
    [
        'title' => 'JNPT Township',
        'image' => './assets/jnpt.jpeg',
        'featured' => true,
    ],
    [
        'title' => 'Hiranandani Fortune City',
        'image' => './assets/hiranandani.jpg',
        'featured' => true,
    ],
    [
        'title' => 'Piramal Vaikunth',
        'image' => './assets/piramal.jpeg',
        'featured' => true,
    ],
    [
        'title' => 'Balasaheb Thakre Smarak',
        'image' => './assets/smarak.jpeg',
        'featured' => true,
    ],
    [
        'title' => 'Amazon Data Center',
        'image' => './assets/amazon data center.jpeg',
        'featured' => true,
    ],
    [
        'title' => 'PRESTIGIOUS BDD CHAWL REDEVELOPMENT PROJECT',
        'image' => './assets/bdd chawl.webp',
        'featured' => true,
    ],
    [
        'title' => 'Bdd chawl redevelopment project Dadar',
        'image' => './assets/dadar.jpeg',
        'featured' => true,
    ],
    [
        'title' => 'Navi Mumbai International Airport',
        'image' => './assets/airport.jpeg',
        'featured' => true,
    ],
];
$siteUrl = 'https://www.wadkarconstructions.com';
$pageUrl = $siteUrl . '/';
$siteName = 'Wadkar Constructions';
$pageTitle = 'Wadkar Constructions – Professional Painting & Epoxy Flooring in Mumbai';
$description = 'Wadkar Constructions specialises in high-quality external painting, internal painting, and epoxy flooring for residential and commercial projects across Mumbai. Trusted by JNPT, Hiranandani, Piramal and more.';
$keywords = 'painting contractor Mumbai, external painting Mumbai, internal painting Mumbai, epoxy flooring Mumbai, commercial painting contractor, residential painting Mumbai, building painting contractor, Navi Mumbai painting, construction painting services';
$ogImage = $siteUrl . '/assets/wadkar.png'; // 1200×630 px recommended
$twitterHandle = '@WadkarConstruction';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wadkar Constructions - Transforming Spaces with Color & Quality</title>

    <!-- ─── Primary SEO ──────────────────────────────────────────────────── -->
    <title>
        <?= htmlspecialchars($pageTitle) ?>
    </title>
    <meta name="description" content="<?= htmlspecialchars($description) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($keywords) ?>">
    <meta name="author" content="Wadkar Constructions">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="<?= htmlspecialchars($pageUrl) ?>">

    <!-- ─── Open Graph (Facebook / LinkedIn / WhatsApp previews) ─────────── -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= htmlspecialchars($pageUrl) ?>">
    <meta property="og:site_name" content="<?= htmlspecialchars($siteName) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($description) ?>">
    <meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Wadkar Constructions – Professional Painting Services Mumbai">
    <meta property="og:locale" content="en_IN">

    <!-- ─── Twitter / X Card ─────────────────────────────────────────────── -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="<?= htmlspecialchars($twitterHandle) ?>">
    <meta name="twitter:title" content="<?= htmlspecialchars($pageTitle) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($description) ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($ogImage) ?>">

    <!-- ─── Geo / Local Business hints ──────────────────────────────────── -->
    <meta name="geo.region" content="IN-MH">
    <meta name="geo.placename" content="Mumbai, Maharashtra, India">
    <meta name="ICBM" content="19.0760, 72.8777">

    <!-- ─── Favicons ─────────────────────────────────────────────────────── -->
    <link rel="icon" href="./assets/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="./assets/apple-touch-icon.png" sizes="180x180">
    <link rel="icon" href="./assets/favicon-32x32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="./assets/favicon-16x16.png" sizes="16x16" type="image/png">
    <link rel="manifest" href="./assets/site.webmanifest">

    <!-- ─── Preconnect for performance (helps Core Web Vitals / SEO) ─────── -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">

    <!-- ─── Fonts & Icons ────────────────────────────────────────────────── -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">

    <!-- ─── Structured Data: LocalBusiness (JSON-LD) ─────────────────────── -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "Wadkar Constructions",
      "url": "<?= $siteUrl ?>",
      "logo": "<?= $siteUrl ?>/assets/wadkar.png",
      "image": "<?= htmlspecialchars($ogImage) ?>",
      "description": "<?= htmlspecialchars($description) ?>",
      "telephone": "+919082332551",
      "email": "wadkarconstruction@gmail.com",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "Mumbai",
        "addressRegion": "Maharashtra",
        "addressCountry": "IN"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": "19.0760",
        "longitude": "72.8777"
      },
      "areaServed": [
        { "@type": "City", "name": "Mumbai" },
        { "@type": "City", "name": "Navi Mumbai" },
        { "@type": "City", "name": "nerul" }
      ],
      "priceRange": "₹₹",
      "openingHours": "Mo-Sa 09:00-18:00",
      "sameAs": [
        "https://wa.me/9082332551"
      ],
      "hasOfferCatalog": {
        "@type": "OfferCatalog",
        "name": "Painting & Flooring Services",
        "itemListElement": [
          {
            "@type": "Offer",
            "itemOffered": {
              "@type": "Service",
              "name": "External Painting",
              "description": "High-quality exterior painting for residential and commercial buildings in Mumbai."
            }
          },
          {
            "@type": "Offer",
            "itemOffered": {
              "@type": "Service",
              "name": "Internal Painting",
              "description": "Professional interior painting services with premium quality materials."
            }
          },
          {
            "@type": "Offer",
            "itemOffered": {
              "@type": "Service",
              "name": "Epoxy Flooring",
              "description": "Durable and aesthetic epoxy flooring solutions for commercial and industrial spaces."
            }
          }
        ]
      }
    }
    </script>

    <!-- ─── Structured Data: WebSite with SearchAction ───────────────────── -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "Wadkar Constructions",
      "url": "<?= $siteUrl ?>",
      "potentialAction": {
        "@type": "SearchAction",
        "target": "<?= $siteUrl ?>/?s={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    }
    </script>

    <!-- ─── Structured Data: BreadcrumbList ──────────────────────────────── -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "<?= $siteUrl ?>/"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "Services",
          "item": "<?= $siteUrl ?>/#services"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "Projects",
          "item": "<?= $siteUrl ?>/#projects"
        },
        {
          "@type": "ListItem",
          "position": 4,
          "name": "Contact",
          "item": "<?= $siteUrl ?>/#contact"
        }
      ]
    }
    </script>

    <!-- ─── Structured Data: ItemList of featured projects ───────────────── -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "ItemList",
      "name": "Featured Projects by Wadkar Constructions",
      "itemListElement": [
        <?php
        $listItems = [];
        $pos = 1;
        foreach ($projects as $p) {
            if (!$p['featured'])
                continue;
            $listItems[] = json_encode([
                '@type' => 'ListItem',
                'position' => $pos++,
                'name' => $p['title'],
            ]);
        }
        echo implode(",\n        ", $listItems);
        ?>
      ]
    }
    </script>

    <!-- ─── Structured Data: AggregateRating from testimonials ──────────── -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "Wadkar Constructions",
      "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "4.5",
        "reviewCount": "6",
        "bestRating": "5",
        "worstRating": "1"
      },
      "review": [
        {
          "@type": "Review",
          "author": { "@type": "Person", "name": "Pruthvi Deshmukh" },
          "reviewRating": { "@type": "Rating", "ratingValue": "4" },
          "reviewBody": "They maintain an organized workspace, using tools like portable vacuum sanders to minimize dust and protecting furniture with proper drop cloths."
        },
        {
          "@type": "Review",
          "author": { "@type": "Person", "name": "Akash Bhardwaj" },
          "reviewRating": { "@type": "Rating", "ratingValue": "4" },
          "reviewBody": "Very good work, professional, reliable, genuine and timely completion of painting work."
        },
        {
          "@type": "Review",
          "author": { "@type": "Person", "name": "Arpita Pal" },
          "reviewRating": { "@type": "Rating", "ratingValue": "5" },
          "reviewBody": "Very satisfied with the services that they provided and within budget. Hassle free and cooperative staff. Highly recommend."
        }
      ]
    }
    </script>

</head>

<body>
    <!-- Navigation -->
    <nav>
        <img src="./assets/wadkar.png" alt="Logo" class="logo">
        <button class="mobile-menu-btn" onclick="toggleMenu()">☰</button>
        <ul class="nav-links" id="navLinks">
            <li><a href="#home" onclick="closeMenu()">Home</a></li>
            <li><a href="#about" onclick="closeMenu()">About</a></li>
            <li><a href="#services" onclick="closeMenu()">Services</a></li>
            <li><a href="#projects" onclick="closeMenu()">Project</a></li>
            <li><a href="https://wa.me/9082332551" target="_blank" rel="noopener" class="contact-btn"
                    onclick="sendWhatsapp(); closeMenu();">Contact Us</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section class="hero slide-1" id="home">
        <div class="hero-content">
            <h1>BDD Chawl</h1>
        </div>
        <div class="hero-nav">
            <button onclick="prevSlide()" aria-label="Previous slide">‹</button>
            <button onclick="nextSlide()" aria-label="Next slide">›</button>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="about-content">
            <div class="about-text">
                <h2>About Us</h2>
                <h3>Transforming Spaces with <span style="color: #ee4424;">Color & Quality</span></h3>
                <p>Wadkar Construction specializes in high-quality external painting, internal painting, and epoxy
                    flooring for both residential and commercial infrastructure projects. We focus on precision
                    execution, safety standards, and on-time delivery while maintaining cost-effectiveness.</p>
                <ul class="features">
                    <li>Committed to Customer Satisfaction</li>
                    <li>Transparent Pricing & No Hidden Costs</li>
                    <li>Premium Quality Materials</li>
                    <li>Expertise & Skilled Professionals</li>
                </ul>
                <button class="btn-primary" onclick="location.href='#services'">View All Services</button>
            </div>
            <div class="about-image">
                <img src="./assets/about.png" alt="">
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <h2 class="section-title">Our Services</h2>
        <div class="services-grid">
            <div class="service-card">
                <img src="./assets/external.png" alt="External Painting">
                <div class="service-overlay">
                    <h3>External Painting</h3>
                </div>
            </div>
            <div class="service-card">
                <img src="./assets/internal.png" alt="Internal Painting">
                <div class="service-overlay">
                    <h3>Internal Painting</h3>
                </div>
            </div>
            <div class="service-card">
                <img src="./assets/epoxy.png" alt="Epoxy Flooring">
                <div class="service-overlay">
                    <h3>Epoxy Flooring</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section class="projects-section">

        <!-- Heading -->
        <div class="section-heading">
            <span class="line"></span>
            <h2>Our Projects</h2>
            <span class="line"></span>
        </div>

        <!-- Slider -->
        <div class="slider-outer" id="sliderOuter">

            <!-- Prev Arrow -->
            <button class="arrow-btn prev" id="btnPrev" aria-label="Previous">
                <svg viewBox="0 0 24 24">
                    <polyline points="15 18 9 12 15 6" />
                </svg>
            </button>

            <!-- Track: all cards flow in one long row -->
            <div class="slider-track" id="sliderTrack">
                <?php foreach ($projects as $p): ?>
                    <div class="project-card <?= $p['featured'] ? 'featured' : '' ?>">
                        <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>"
                            loading="lazy">
                        <div class="card-overlay"></div>
                        <div class="card-caption">
                            <h3><?= htmlspecialchars($p['title']) ?></h3>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Next Arrow -->
            <button class="arrow-btn next" id="btnNext" aria-label="Next">
                <svg viewBox="0 0 24 24">
                    <polyline points="9 18 15 12 9 6" />
                </svg>
            </button>

        </div>

        <!-- Dots -->
        <div class="slider-dots" id="dotsWrap"></div>

    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <h2 class="section-title">Testimonials</h2>
        <div class="testimonials-wrapper">
            <!-- First Row -->
            <div class="testimonials-row">
                <div class="testimonials-track" id="testimonialsTrack1">
                    <div class="testimonial-card">
                        <div class="stars">★★★★</div>
                        <p class="testimonial-text">
                            They maintain an organized workspace, using tools like portable vacuum sanders to minimize
                            dust and protecting furniture with proper drop cloths.
                        </p>
                        <div class="testimonial-author">
                            <div class="author-avatar"></div>
                            <span class="author-name">Pruthvi Deshmukh</span>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="stars">★★★★</div>
                        <p class="testimonial-text">
                            Very good work, professional, reliable, genuine and timely completion of painting work…
                        </p>
                        <div class="testimonial-author">
                            <div class="author-avatar"></div>
                            <span class="author-name">Akash Bhardwaj</span>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="stars">★★★★</div>
                        <p class="testimonial-text">
                            Very good working , like professional, reliable , genuine and completions of painting work
                        </p>
                        <div class="testimonial-author">
                            <div class="author-avatar"></div>
                            <span class="author-name">Shubham Mahadik</span>
                        </div>
                    </div>
                    <!-- Duplicate for infinite scroll -->
                    <div class="testimonial-card">
                        <div class="stars">★★★★</div>
                        <p class="testimonial-text">
                            Very good experience.staff is also very cooperative
                        </p>
                        <div class="testimonial-author">
                            <div class="author-avatar"></div>
                            <span class="author-name">
                                Shreya Vetkar</span>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="stars">★★★★</div>
                        <p class="testimonial-text">
                            Very satisfied with the services that they provided and within budget. Hassle free and
                            cooperative staff. Highly recommend. Thank u.

                        </p>
                        <div class="testimonial-author">
                            <div class="author-avatar"></div>
                            <span class="author-name">Arpita Pal</span>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="stars">★★★★</div>
                        <p class="testimonial-text">
                            Great painting service at an affordable cost! 🎨
                            The work quality is excellent, neat, and professionally done. Very satisfied with the
                            results!
                        </p>
                        <div class="testimonial-author">
                            <div class="author-avatar"></div>
                            <span class="author-name">Abhishek gujar</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="contact-content">
            <h2>Contact Us</h2>
            <h3>Ready to Start Your Next Project?</h3>
            <h3>Get In Touch With Us</h3>
            <div class="contact-phone"><i class="fa-solid fa-phone icon"></i>9082332551 &nbsp; | &nbsp;<i
                    class="fa-solid fa-envelope icon"></i> WADKARCONSTRUCTION@GMAIL.COM |&nbsp; <i
                    class="fa-solid fa-location-dot icon"></i>Mumbai </div>
        </div>
        <div class="can">
            <img src="./assets/colorcan.png" alt="color can">
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 Wadkar Construction. All Rights Reserved.</p>
        <p>Developed & Designed By <a href="https://www.twinklemediahub.com/" class="anchortag" target="_blank">Twinkle
                Media Hub</a></p>
    </footer>
    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/9082332551?text=Hello%20I%20am%20interested%20in%20your%20services" class="whatsapp-float"
        target="_blank" rel="noopener">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
    <script src="script.js"></script>
</body>

</html>