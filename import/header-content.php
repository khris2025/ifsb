
<!-- =========================================================
     BOOTSTRAP 5 NAVIGATION
     ========================================================= -->

<!-- Bootstrap CSS -->
<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
>

<style>
/* =========================================================
   NAVBAR
   ========================================================= */

#site-navbar {
    position: relative;
    z-index: 1050;
    background: #ffffff;
    width: 100%;
}

#site-navbar .navbar-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 30px;
}

#site-navbar .navbar {
    min-height: 80px;
    padding: 0;
}

#site-navbar .navbar-brand img {
    max-height: 70px;
    width: auto;
}

#site-navbar .navbar-nav {
    align-items: center;
    gap: 28px;
}

#site-navbar .nav-link {
    color: #19191A;
    font-size: 15px;
    font-weight: 500;
    padding: 30px 5px;
    transition: color 0.2s ease;
}

#site-navbar .nav-link:hover,
#site-navbar .nav-link:focus {
    color: #555;
}


/* =========================================================
   DESKTOP DROPDOWN / MEGA MENU
   ========================================================= */

#site-navbar .dropdown-menu {
    margin-top: 0;
}

#site-navbar .mega-menu {
    width: 700px;
    max-width: 90vw;
    padding: 35px;
    border: 0;
    border-radius: 0;
    background: #ffffff;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.12);
}

#site-navbar .mega-menu-heading {
    margin-bottom: 15px;
    color: #777;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

#site-navbar .mega-menu-link {
    display: block;
    padding: 15px;
    color: #19191A;
    text-decoration: none;
    border-radius: 8px;
    transition:
        background-color 0.2s ease,
        transform 0.2s ease;
}

#site-navbar .mega-menu-link:hover {
    color: #19191A;
    background: #f6f6f6;
    transform: translateY(-1px);
}

#site-navbar .mega-menu-link strong {
    display: block;
    margin-bottom: 5px;
    font-size: 16px;
    font-weight: 600;
    line-height: 1.4;
}

#site-navbar .mega-menu-link span {
    display: block;
    color: #777;
    font-size: 14px;
    line-height: 1.5;
}


/* =========================================================
   NAVBAR TOGGLER
   ========================================================= */

#site-navbar .navbar-toggler {
    padding: 8px;
    border: 0;
    border-radius: 0;
}

#site-navbar .navbar-toggler:focus {
    box-shadow: none;
}

#site-navbar .navbar-toggler-icon {
    width: 28px;
    height: 28px;
}


/* =========================================================
   MOBILE OFFCANVAS
   ========================================================= */

#mobileNavigation {
    width: min(430px, 90vw);
    border-left: 1px solid #eeeeee;
}

#mobileNavigation .offcanvas-header {
    padding: 25px;
    border-bottom: 1px solid #eeeeee;
}

#mobileNavigation .offcanvas-title {
    color: #19191A;
    font-size: 20px;
    font-weight: 600;
}

#mobileNavigation .offcanvas-body {
    padding: 0 25px 30px;
}


/* =========================================================
   MOBILE ACCORDION
   ========================================================= */

#mobileMenuAccordion {
    border-top: 0;
}

#mobileMenuAccordion .accordion-item {
    border-left: 0;
    border-right: 0;
    border-top: 0;
    border-bottom: 1px solid #eeeeee;
}

#mobileMenuAccordion .accordion-button {
    padding: 22px 0;
    color: #19191A;
    background: transparent;
    font-size: 18px;
    font-weight: 500;
    box-shadow: none;
}

#mobileMenuAccordion .accordion-button:not(.collapsed) {
    color: #19191A;
    background: transparent;
    box-shadow: none;
}

#mobileMenuAccordion .accordion-button:focus {
    box-shadow: none;
}

#mobileMenuAccordion .accordion-body {
    padding: 0 0 25px;
}


/* =========================================================
   MOBILE SECTION HEADINGS
   ========================================================= */

.mobile-menu-section-title {
    margin-top: 15px;
    margin-bottom: 10px;
    color: #777;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}


/* =========================================================
   MOBILE MENU LINKS
   ========================================================= */

.mobile-menu-link {
    display: block;
    padding: 12px 0;
    color: #19191A;
    text-decoration: none;
}

.mobile-menu-link:hover {
    color: #555;
}

.mobile-menu-link strong {
    display: block;
    margin-bottom: 4px;
    font-size: 16px;
    font-weight: 600;
    line-height: 1.4;
}

.mobile-menu-link span {
    display: block;
    color: #777;
    font-size: 14px;
    line-height: 1.5;
}


/* =========================================================
   MOBILE BREAKPOINT
   ========================================================= */

@media (max-width: 991.98px) {

    #site-navbar .navbar-container {
        padding: 0 20px;
    }

    #site-navbar .navbar {
        min-height: 70px;
    }

    #site-navbar .navbar-brand img {
        max-height: 70px;
    }

}


/* =========================================================
   DESKTOP ONLY
   ========================================================= */

@media (min-width: 992px) {

    #site-navbar .navbar-toggler {
        display: none;
    }

    /*
     * Open dropdown on hover on desktop.
     * The click behavior still works because Bootstrap
     * controls the dropdown.
     */
    #site-navbar .nav-item.dropdown:hover > .dropdown-menu {
        display: block;
    }

}


/* =========================================================
   SMALL MOBILE
   ========================================================= */

@media (max-width: 575.98px) {

    #mobileNavigation {
        width: 92vw;
    }

    #mobileNavigation .offcanvas-header {
        padding: 20px;
    }

    #mobileNavigation .offcanvas-body {
        padding: 0 20px 25px;
    }

}
</style>


<!-- =========================================================
     NAVIGATION
     ========================================================= -->

<header id="site-navbar">

    <div class="navbar-container">

        <nav class="navbar navbar-expand-lg">

            <!-- =================================================
                 LOGO
                 ================================================= -->

            <a
                class="navbar-brand"
                href="index.php"
                aria-label="Home">

                <!-- CHANGE THIS TO YOUR ACTUAL LOGO -->
                <img
                    src="logo/logo.png"
                    alt="Logo">

            </a>


            <!-- =================================================
                 DESKTOP NAVIGATION
                 ================================================= -->

            <div
                class="collapse navbar-collapse"
                id="desktopNavigation">

                <ul class="navbar-nav mx-auto">


                    <!-- =========================================
                         PRODUCTS
                         ========================================= -->

                    <li class="nav-item dropdown">

                        <a
                            class="nav-link dropdown-toggle"
                            href="#"
                            id="productsDropdown"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                            Products

                        </a>


                        <div
                            class="dropdown-menu mega-menu"
                            aria-labelledby="productsDropdown">

                            <div class="row g-4">


                                <!-- Institutions -->

                                <div class="col-md-6">

                                    <div class="mega-menu-heading">
                                        Institutions
                                    </div>


                                    <a
                                        href="crystal-expert-for-law-enforcement.php"
                                        class="mega-menu-link">

                                        <strong>
                                            Law Enforcement
                                        </strong>

                                        <span>
                                            Trace funds and suspects,
                                            build cases
                                        </span>

                                    </a>

                                </div>


                                <!-- Solutions -->

                                <div class="col-md-6">

                                    <div class="mega-menu-heading">
                                        Solutions
                                    </div>


                                    <a
                                        href="crypto-investigation-tool.php"
                                        class="mega-menu-link">

                                        <strong>
                                            International Financial
                                            Security Bureau (IFSB)
                                            for Investigations
                                        </strong>

                                        <span>
                                            Manage crime risks fast
                                        </span>

                                    </a>

                                </div>

                            </div>

                        </div>

                    </li>


                    <!-- =========================================
                         SERVICES
                         ========================================= -->

                    <li class="nav-item dropdown">

                        <a
                            class="nav-link dropdown-toggle"
                            href="#"
                            id="servicesDropdown"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                            Services

                        </a>


                        <div
                            class="dropdown-menu mega-menu"
                            aria-labelledby="servicesDropdown">

                            <div class="row g-4">


                                <div class="col-md-6">

                                    <div class="mega-menu-heading">
                                        Government
                                    </div>


                                    <a
                                        href="professional-crypto-investigations-service.php"
                                        class="mega-menu-link">

                                        <strong>
                                            Investigative Services
                                        </strong>

                                        <span>
                                            Expert help for your
                                            investigations
                                        </span>

                                    </a>

                                </div>

                            </div>

                        </div>

                    </li>


                    <!-- =========================================
                         COMPANY
                         ========================================= -->

                    <li class="nav-item dropdown">

                        <a
                            class="nav-link dropdown-toggle"
                            href="#"
                            id="companyDropdown"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                            Company

                        </a>


                        <div
                            class="dropdown-menu mega-menu"
                            aria-labelledby="companyDropdown">

                            <div class="row g-4">


                                <div class="col-md-6">

                                    <div class="mega-menu-heading">
                                        Explore
                                    </div>


                                    <a
                                        href="contact-us.php"
                                        class="mega-menu-link">

                                        <strong>
                                            Contact Us
                                        </strong>

                                        <span>
                                            Reach out with product
                                            or media enquiries
                                        </span>

                                    </a>

                                </div>

                            </div>

                        </div>

                    </li>

                </ul>

            </div>


            <!-- =================================================
                 MOBILE HAMBURGER
                 ================================================= -->

            <button
                class="navbar-toggler ms-auto"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#mobileNavigation"
                aria-controls="mobileNavigation"
                aria-label="Open menu">

                <span class="navbar-toggler-icon"></span>

            </button>

        </nav>

    </div>

</header>


<!-- =========================================================
     MOBILE OFFCANVAS MENU
     ================================================= -->

<div
    class="offcanvas offcanvas-end"
    tabindex="-1"
    id="mobileNavigation"
    aria-labelledby="mobileNavigationLabel">


    <!-- =====================================================
         MOBILE HEADER
         ===================================================== -->

    <div class="offcanvas-header">

        <h5
            class="offcanvas-title"
            id="mobileNavigationLabel">

            Menu

        </h5>


        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="offcanvas"
            aria-label="Close">
        </button>

    </div>


    <!-- =====================================================
         MOBILE BODY
         ===================================================== -->

    <div class="offcanvas-body">

        <div
            class="accordion accordion-flush"
            id="mobileMenuAccordion">


            <!-- =============================================
                 PRODUCTS
                 ============================================= -->

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button
                        class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#mobileProducts"
                        aria-expanded="false"
                        aria-controls="mobileProducts">

                        Products

                    </button>

                </h2>


                <div
                    id="mobileProducts"
                    class="accordion-collapse collapse"
                    data-bs-parent="#mobileMenuAccordion">

                    <div class="accordion-body">


                        <div class="mobile-menu-section-title">
                            Institutions
                        </div>


                        <a
                            href="crystal-expert-for-law-enforcement.php"
                            class="mobile-menu-link">

                            <strong>
                                Law Enforcement
                            </strong>

                            <span>
                                Trace funds and suspects,
                                build cases
                            </span>

                        </a>


                        <div class="mobile-menu-section-title">
                            Solutions
                        </div>


                        <a
                            href="crypto-investigation-tool.php"
                            class="mobile-menu-link">

                            <strong>
                                International Financial
                                Security Bureau (IFSB)
                                for Investigations
                            </strong>

                            <span>
                                Manage crime risks fast
                            </span>

                        </a>

                    </div>

                </div>

            </div>


            <!-- =============================================
                 SERVICES
                 ============================================= -->

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button
                        class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#mobileServices"
                        aria-expanded="false"
                        aria-controls="mobileServices">

                        Services

                    </button>

                </h2>


                <div
                    id="mobileServices"
                    class="accordion-collapse collapse"
                    data-bs-parent="#mobileMenuAccordion">

                    <div class="accordion-body">


                        <div class="mobile-menu-section-title">
                            Government
                        </div>


                        <a
                            href="professional-crypto-investigations-service.php"
                            class="mobile-menu-link">

                            <strong>
                                Investigative Services
                            </strong>

                            <span>
                                Expert help for your investigations
                            </span>

                        </a>

                    </div>

                </div>

            </div>


            <!-- =============================================
                 COMPANY
                 ============================================= -->

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button
                        class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#mobileCompany"
                        aria-expanded="false"
                        aria-controls="mobileCompany">

                        Company

                    </button>

                </h2>


                <div
                    id="mobileCompany"
                    class="accordion-collapse collapse"
                    data-bs-parent="#mobileMenuAccordion">

                    <div class="accordion-body">


                        <div class="mobile-menu-section-title">
                            Explore
                        </div>


                        <a
                            href="contact-us.php"
                            class="mobile-menu-link">

                            <strong>
                                Contact Us
                            </strong>

                            <span>
                                Reach out with product
                                or media enquiries
                            </span>

                        </a>

                    </div>

                </div>

            </div>


        </div>

    </div>

</div>

<div class="scam-alert-banner"> <div class="scam-alert-inner"> <span class="scam-alert-icon">⚠</span> <span class="scam-alert-text"> <strong>Be alert for scammers impersonating IFSB</strong>, especially those offering scam recovery and recruiting services. </span> </div> </div>
<style>
    .scam-alert-banner { width: 100%; background: #FFFD53; color: #19191A; padding: 15px 20px; text-align: center; } .scam-alert-inner { max-width: 1400px; margin: 0 auto; display: flex; align-items: center; justify-content: center; gap: 10px; font-size: 17px; line-height: 1.5; } .scam-alert-icon { color: #19191A; font-size: 20px; line-height: 1; flex-shrink: 0; } .scam-alert-text { color: #19191A; } .scam-alert-text strong { color: #19191A; font-weight: 700; } /* Mobile */ @media (max-width: 767.98px) { .scam-alert-banner { padding: 12px 15px; } .scam-alert-inner { font-size: 14px; gap: 7px; } .scam-alert-icon { font-size: 17px; } }
</style>

<!-- =========================================================
     BOOTSTRAP JAVASCRIPT
     ========================================================= -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

