<body>
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <div class="logo">
                <span class="logo-text">N P</span>
                <span class="logo-accent">I A</span>
            </div>
            <div class="nav-menu">
                <a class="nav-link" href="#home">Home</a>
                <a class="nav-link" href="#programs">Programs</a>
                <a class="nav-link" href="#contact">Contact</a>
                <a class="nav-link" href="/Mart/pages/story.php">Story</a>
                <button class="btn btn-warm btn-sm"><a class="nav-link" href="/Mart/pages/enroll.php">Enroll Now</a></button>
            </div>
        </div>
    </nav>
    
    <section id="home" class="hero">
        <?php include("pages/goal.php"); ?>
    </section>

    <section class="stats-section">
        <?php include("pages/start.php"); ?>
    </section>

    <section id="programs" class="programs-section">
        <?php include("pages/program.php"); ?>
    </section>

    <section id="contact" class="contact-section">
        <?php include("pages/contact.php"); ?>
    </section>

    <?php include("component/footer.php"); ?>
</body>