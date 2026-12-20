<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="{{ template_asset('css/nomad.css') }}?v=7">
</head>
<body class="Nomad">
    <main id="top">
        <section class="hero" aria-label="Nomad Force">
            <img class="hero-still" src="{{ template_asset('img/content/hero-poster.jpg') }}" alt="Woman in a yellow shirt at an iMac">
            <video class="hero-video" autoplay muted loop playsinline poster="{{ template_asset('img/content/hero-poster.jpg') }}">
                <source src="{{ template_asset('img/content/14dc43e870597176cad645798825c03mp4.mp4') }}" type="video/mp4">
            </video>
            <div class="hero-overlay"></div>
            <div class="hero-copy">
                <h1>Nomad Force</h1>
                <p>create a great video for your <a href="https://www.microweber.com">website</a></p>
            </div>
        </section>

        <header class="bar">
            <div class="wrap">
                <a class="wordmark" href="#top">Nomad Force</a>
                <button class="nav-toggle" type="button" aria-label="Menu" aria-expanded="false" aria-controls="site-nav"><span></span><span></span><span></span></button>
                <nav class="nav" id="site-nav" aria-label="Primary">
                    <a href="#top">Home</a>
                    <a href="#studio">Our Studio</a>
                    <a href="#portfolio">Portfolio</a>
                    <a href="#news">News &amp; Events</a>
                    <a href="#contact">Contact Us</a>
                </nav>
            </div>
        </header>

        <section class="create">
            <div class="wrap create-grid">
                <div>
                    <h3>Let us create...</h3>
                    <p>You may contribute a small amount via PayPal if Nomad Force Template is useful for you. This will absolutely help us to keep creating better CSS templates for you.</p>
                    <p>We provide you 100% free templates on TemplateMo website. Images are provided by FreePik and Unsplash websites.</p>
                </div>
                <div>
                    <p class="bootstrap-copy">This Bootstrap 5 layout is free to use for your business. You are allowed to edit it in any way you like. However, please do not redistribute this template ZIP file for a template download purpose on any other website such as Free CSS collections.</p>
                </div>
            </div>
        </section>

        <section class="idealists" id="studio">
            <div class="band">
                <img class="side" src="{{ template_asset('img/content/lena-rabkina-evvzwsnhnf4-unsplashjpg.jpg') }}" alt="Studio portrait">
                <div class="panel">
                    <h2>We&#8217;re - idealists and strategic thinkers.</h2>
                    <p class="years">Over six years in the video business</p>
                    <div class="links">
                        <a href="#news">Read News &amp; Events</a>
                        <a href="#contact">Work with Us</a>
                    </div>
                </div>
                <div class="slider">
                    <div class="slide is-on">
                        <img src="{{ template_asset('img/content/appy-african-american-professional-manager-smiling-lookjpg.jpg') }}" alt="Beverly A Richardson">
                        <p class="who"><b>Beverly A Richardson</b><span>Creator</span></p>
                    </div>
                    <div class="slide">
                        <img src="{{ template_asset('img/content/tudio-shot-beautiful-happy-retired-caucasian-female-withjpg.jpg') }}" alt="Margaret J Otero">
                        <p class="who"><b>Margaret J Otero</b><span>Game Designer</span></p>
                    </div>
                    <div class="slide">
                        <img src="{{ template_asset('img/content/sia-business-woman-feeling-happy-smiling-looking-camera-jpg.jpg') }}" alt="Maryln E Walker">
                        <p class="who"><b>Maryln E Walker</b><span>Social Media Ninja</span></p>
                    </div>
                    <div class="slide">
                        <img src="{{ template_asset('img/content/orking-business-ladyjpg.jpg') }}" alt="Maryln E Walker">
                        <p class="who"><b>Maryln E Walker</b><span>Social Media Ninja</span></p>
                    </div>
                    <button class="arrow prev" type="button" aria-label="Previous"></button>
                    <button class="arrow next" type="button" aria-label="Next"></button>
                </div>
            </div>
        </section>

        <section class="section" id="news">
            <div class="wrap">
                <h2>News &amp; Events</h2>
                <div class="news-grid">
                    <article class="card feature">
                        <a href="#news">
                            <div class="shot">
                                <span class="tag">News</span>
                                <img src="{{ template_asset('img/content/aria-stewart-p4tj0g-amm-unsplashjpeg.jpeg') }}" alt="News story">
                            </div>
                            <small class="meta">04/03/2024 01:49 pm</small>
                            <h3>What happened to new viral video?</h3>
                            <p>What happened to new viral video? Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt…</p>
                        </a>
                    </article>
                    <div class="stack">
                        <article class="card row-card">
                            <a href="#news">
                                <div class="shot">
                                    <span class="tag">Events</span>
                                    <img src="{{ template_asset('img/content/ean-philippe-delberghe-mmanxas1skw-unsplashjpeg.jpeg') }}" alt="Events story">
                                </div>
                            </a>
                            <div>
                                <h3>Job Opportunities: Digital, Marketing</h3>
                                <small class="meta">04/03/2024 01:49 pm</small>
                                <p>What happened to new viral video? Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt…</p>
                            </div>
                        </article>
                        <article class="card row-card">
                            <a href="#news">
                                <div class="shot">
                                    <span class="tag">News</span>
                                    <img src="{{ template_asset('img/content/aroline-lm-uqved8dypum-unsplashjpg.jpg') }}" alt="Gig economy story">
                                </div>
                            </a>
                            <div>
                                <h3>The rise of the gig economy spells the end for these workers the old system</h3>
                                <small class="meta">04/03/2024 01:36 pm</small>
                                <p>What happened to new viral video? Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt…</p>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="portfolio">
            <div class="wrap">
                <h2>Portfolio</h2>
                <div class="portfolio">
                    <article>
                        <img src="{{ template_asset('img/content/isuals-y4qzw3asvqi-unsplashjpeg.jpeg') }}" alt="Effortless">
                        <h3>Effortless</h3>
                        <p class="kind branding">Branding</p>
                    </article>
                    <article>
                        <img src="{{ template_asset('img/content/yler-nix-y1drf0y3oe0-unsplashjpeg.jpeg') }}" alt="Maki">
                        <h3>Maki</h3>
                        <p class="kind website">Website</p>
                    </article>
                    <article>
                        <img src="{{ template_asset('img/content/everin-candrian-nn3uizqmute-unsplashjpeg.jpeg') }}" alt="Health technology">
                        <h3>Health technology</h3>
                        <p class="kind direction">Art Direction</p>
                    </article>
                    <article>
                        <img src="{{ template_asset('img/content/hought-catalog-gv-t-ojle4c-unsplashjpeg.jpeg') }}" alt="The gig economy">
                        <h3>The gig economy</h3>
                        <p class="kind graphic">Graphic</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="section" id="contact">
            <div class="wrap">
                <h2>Dont' be shy, write to us</h2>
                <form class="contact-form" action="#contact">
                    <div class="contact-row">
                        <input id="name" name="name" type="text" placeholder="Full name" aria-label="Full name" required>
                        <input id="email" name="email" type="email" placeholder="Email address" aria-label="Email address" required>
                    </div>
                    <textarea id="help" name="help" placeholder="Tell us about the project" aria-label="Tell us about the project"></textarea>
                    <button type="submit">Send</button>
                </form>
                <div class="contact-meta">
                    <a href="mailto:info@company.com">info@company.com</a>
                    <p>6100 Your address here<br>Palo Alto, CA</p>
                </div>
            </div>
            <div class="map-band">
                <iframe title="One Infinite Loop, Cupertino" src="https://maps.google.com/maps?f=q&amp;hl=en&amp;q=One+Infinite+Loop%2C+Cupertino%2C+CA+95014%2C+United+States&amp;ie=UTF8&amp;om=1&amp;z=14&amp;output=embed"></iframe>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="wrap">
            <p>Burgas, Bulgaria</p>
            <p>This is example text. Click here to edit it.</p>
            <small>© All Rights Reserved.</small>
        </div>
    </footer>
    <button id="to-top" type="button" aria-label="Back to top"><i class="mdi mdi-arrow-up"></i></button>
    <script>
        document.querySelector('.nav-toggle').addEventListener('click', function () {
            var nav = document.getElementById('site-nav');
            var open = nav.classList.toggle('open');
            this.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        var slides = document.querySelectorAll('.slider .slide');
        var slideIndex = 0;
        function showSlide(next) {
            slideIndex = (next + slides.length) % slides.length;
            slides.forEach(function (slide, index) {
                slide.classList.toggle('is-on', index === slideIndex);
            });
        }
        document.querySelector('.arrow.prev').addEventListener('click', function () { showSlide(slideIndex - 1); });
        document.querySelector('.arrow.next').addEventListener('click', function () { showSlide(slideIndex + 1); });
        document.querySelector('#contact form').addEventListener('submit', function (event) {
            event.preventDefault();
        });
        var toTop = document.getElementById('to-top');
        function paintTop() {
            toTop.classList.toggle('is-on', window.scrollY > 40);
        }
        window.addEventListener('scroll', paintTop, { passive: true });
        toTop.addEventListener('click', function () {
            window.scrollTo(0, 0);
        });
        paintTop();
    </script>
<script>
/* mw-menu-close */
(function () {
    var root = document.querySelector('.bar');
    var btn = document.querySelector('.nav-toggle');
    var nav = document.querySelector('#site-nav');
    if (!root || !nav) return;
    function isOpen() { return nav.classList.contains('open'); }
    function closeMenu() {
        nav.classList.remove('open');
        if (btn) {
            btn.setAttribute('aria-expanded', 'false');
            btn.setAttribute('aria-label', 'Menu');
        }
    }
    root.addEventListener('click', function (event) {
        if (event.target.closest('a')) closeMenu();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });
    document.addEventListener('click', function (event) {
        if (!isOpen()) return;
        if (root.contains(event.target)) return;
        closeMenu();
    });
    if (btn) {
        btn.addEventListener('click', function () {
            var open = isOpen();
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            btn.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
        });
    }
})();
</script>

</body>
</html>
