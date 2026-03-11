@extends('layouts.app')

@section('content')

<header>
    <div class="header-content">
        <h1>Elwood U. Arellano</h1>
        <p class="tagline">Web Developer • IT Graduate • Building Tomorrow's Interfaces</p>
        <nav>
            <a href="#about">About</a>
            <a href="#skills">Skills</a>
            <a href="#projects">Projects</a>
            <a href="#experience">Experience</a>
            <a href="#contact">Contact</a> 
        </nav>
    </div>
</header>

<main>

<section id="about">
    <div class="glass-card">
        <h2>About Me</h2>
        <p>
            Aspiring full-stack web developer and QA specialist with hands-on experience in crafting responsive,
            performant, and user-centered digital experiences, as well as ensuring quality through testing and bug identification.
            Passionate about clean code, modern UI patterns, and turning ideas into functional realities.
            Always learning — currently diving deeper into Laravel ecosystems and modern JavaScript tooling.
        </p>
    </div>
</section>

<section id="skills">
    <div class="glass-card">
        <h2>Technical Skills</h2>


    <div class="skills-grid">

        <div class="skill-category">
            <h3>Frontend</h3>
            <ul>
                <li>HTML5 & Semantic Markup</li>
                <li>CSS3 (Flexbox, Grid, Animations)</li>
                <li>JavaScript (ES6+)</li>
                <li>Responsive & Mobile-First Design</li>
            </ul>
        </div>

        <div class="skill-category">
            <h3>Backend</h3>
            <ul>
                <li>PHP (Vanilla & OOP)</li>
                <li>Laravel — Basics + Eloquent</li>
            </ul>
        </div>

        <div class="skill-category">
            <h3>Tools & Database</h3>
            <ul>
                <li>MySQL / Relational DB Design</li>
                <li>Git • GitHub Workflows</li>
                <li>VS Code • DevTools</li>
                <li>XAMPP • Local Dev Environments</li>
            </ul>
        </div>

    </div>
</div>


</section>

<section id="projects">
    <div class="glass-card">
        <h2>Capstone & Personal Projects</h2>


    <div class="project">
        <h3>Digital Library System - Lourdes College</h3>
        <p class="desc">
            Full-featured library management system with unified database for books,
            users, borrowing, fines, and powerful search/filter.
        </p>
        <p class="tech">PHP • MySQL • HTML/CSS/JS • CRUD • Authentication</p>
    </div>

    <div class="project">
        <h3>Personal Portfolio (this site!)</h3>
        <p class="desc">
            Clean, responsive showcase built to evolve with my skills.
        </p>
        <p class="tech">HTML • CSS • JavaScript</p>
    </div>

</div>


</section>

<section id="experience">
    <div class="glass-card">
        <h2>Professional Experience</h2>

    <h3>Quality Assurance Assistant (On-the-Job Training)</h3>
    <ul>
        <li>Performed UI/UX testing across web systems</li>
        <li>Identified & documented bugs + usability issues</li>
        <li>Reviewed & compared open-source library management platforms</li>
        <li>Assisted in test case creation and validation documentation</li>
    </ul>
</div>


</section>

<section id="contact">
    <div class="glass-card contact-card">
        <h2>Let's Connect</h2>


    <p>Email:
        <a href="mailto:elwoodarellano10b@gmail.com">
            elwoodarellano10b@gmail.com
        </a>
    </p>

    <p>GitHub:
        <a href="https://github.com/Arellano-LC/Elwood-Arellano---Portfolio.git" target="_blank">
            github.com/Arellano-LC
        </a>
    </p>
    <p>LinkedIn:
        <a href="https://www.linkedin.com/in/elwood-arellano-a55080315/" target="_blank">
            linkedin.com/in/elwood-arellano
        </a>
        <p>Contact: +63 965 235 6711</p>
    </p>
    <p>Location: Cagayan De Oro City, Philippines</p>

    <p>
        <a href="https://www.onlinejobs.ph/jobseekers/info/3575041"
           target="_blank"
           class="btn-outline">
           View OnlineJobs.ph Profile
        </a>
    </p>

</div>


</section>

</main>

<footer>
    <p>© 2026 Elwood U. Arellano — Crafted with passion & curiosity</p>
</footer>

@endsection
