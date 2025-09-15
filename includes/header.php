<!-- Header -->
    <style>

        .navbar {
            background-color: #1E1E2F; 
            position: sticky; /* ou fixed */
            top: 0;
            
        }

            /* Sous-menus (dropdown) adaptés au thème de la navbar */
        .navbar .dropdown-menu {
            background-color: #1E1E2F; /* couleur identique au nav (change selon ta navbar) */
            border: none; /* optionnel pour retirer la bordure */
        }

        .navbar .dropdown-menu .dropdown-item {
            color: #EAEAEA; /* texte en blanc */
        }

        .navbar .dropdown-menu .dropdown-item:hover {
            background-color: #ffc107; /* couleur hover qui se marie avec le nav */
            color: #EAEAEA; /* texte lisible sur hover */
        }

    </style>
<header class="">
    <nav class="navbar navbar-expand-lg">
        <div class="container ">
            <a class="navbar-brand" href="index.php">
                <h2>ELvi LA <em>Grace</em></h2>
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" 
                aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ml-auto">
                    
                    <!-- Home -->
                    <li class="nav-item active">
                        <a class="nav-link" href="#" onclick="soumettre('Elvi');">Home
                            <span class="sr-only">(current)</span>
                        </a>
                    </li>

                    <!-- Services avec sous-menu -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="servicesDropdown" 
                           role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Services
                        </a>
                        <div class="dropdown-menu"  aria-labelledby="servicesDropdown">
                            <a class="dropdown-item" href="#" onclick="soumettre('bureautiques');">Bureautiques</a>
                            <a class="dropdown-item" href="#" onclick="soumettre('informatiques');">Informatiques</a>
                            <a class="dropdown-item" href="#" onclick="soumettre('scolaires');">Scolaires</a>
                        </div>
                    </li>

                    <!-- Articles avec sous-menu -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="about.html" id="articlesDropdown" 
                           role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Articles
                        </a>
                        <div class="dropdown-menu" aria-labelledby="articlesDropdown">
                            <a class="dropdown-item" href="#" onclick="soumettre('biscuits');">Biscuits</a>
                            <a class="dropdown-item" href="#" onclick="soumettre('boissons');">Boissons</a>
                            <a class="dropdown-item" href="#" onclick="soumettre('bonbons');">Bonbons</a>
                        </div>
                    </li>

                    <!-- Contact -->
                   
                    <li class="nav-item">
                        <a class="nav-link" href="contact.html">Contact</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
</header>
