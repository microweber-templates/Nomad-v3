<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ template_asset('css/nomad.css') }}">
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
            <div class="wrap">
                <h3>Let us create...</h3>
            </div>
        </section>

        <section class="idealists" id="studio">
            <div class="portrait">
                <img src="{{ template_asset('img/content/lena-rabkina-evvzwsnhnf4-unsplashjpg.jpg') }}" alt="Studio portrait">
                <p class="who"><b>Beverly A Richardson</b><span>Creator</span></p>
            </div>
            <div class="panel">
                <h2>We&#8217;re - idealists and strategic thinkers.</h2>
                <p class="years">Over six years in the video business</p>
                <div class="links">
                    <a href="#news">Read News &amp; Events</a>
                    <a href="#contact">Work with Us</a>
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
                <div class="contact-grid">
                    <form action="#contact">
                        <label for="name">Name</label>
                        <input id="name" name="name" type="text" required>
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" required>
                        <label for="help">How can we help?</label>
                        <textarea id="help" name="help"></textarea>
                        <label for="services">Services</label>
                        <select id="services" name="services">
                            <option>Branding</option>
                            <option>Digital Experiences</option>
                            <option>Web Development</option>
                        </select>
                        <button class="send" type="submit">Send</button>
                        <p class="sent" id="sent">Your Email was sent successfully</p>
                    </form>
                    <div class="address">
                        <p>info@company.com</p>
                        <p>6100 Your address here</p>
                        <p>Palo Alto, CA</p>
                    </div>
                </div>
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
    <script>
        document.querySelector('.nav-toggle').addEventListener('click', function () {
            var nav = document.getElementById('site-nav');
            var open = nav.classList.toggle('open');
            this.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.querySelector('#contact form').addEventListener('submit', function (event) {
            event.preventDefault();
            document.getElementById('sent').style.display = 'block';
        });
    </script>
</body>
</html>
