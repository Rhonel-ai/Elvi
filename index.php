<!DOCTYPE html>
<html lang="fr">

    <head>

      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <meta name="description" content="">
      <meta name="author" content="">
      <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    
      <title>Elvi La Grace (ELG)</title>
    
      <!-- Bootstrap core CSS -->
      <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

        <style>

            .elvi{

                color: white;
                margin: 5px;
                padding: 15px; 
                margin-top:15px;
                border:solid; 
                border-radius: 8px;  
                width: 175%; /* largeur minimale des colonnes */

            }

            #example1 {
                background: #2C2C3A;
                border-radius: 12px;
                overflow: hidden;
            }

            #example1 thead {
                background: linear-gradient(90deg, #0a0f2c, #004085);
                color: white;
                font-weight: bold;
                text-transform: uppercase;
            }

            #example1 tbody tr:hover {
                background-color: #0a0f2c;
                cursor: pointer;
            }
            #example1 td, #example1 th {
                padding: 20px;
                vertical-align: middle;
            }
            
        </style>

      <?php  include("includes/css.php");?>

        <?php

             if (!isset($_SESSION))
                session_start();
             if(!isset($_SESSION["connectLogin"]))
             header("Location:Login/index.php");
            
            include_once("Formulaire/config.php");

            $config = isset($_SESSION['config']) ? $_SESSION['config'] : "Elvi";
            $idenreg = isset($_SESSION['idenreg']) ? $_SESSION['idenreg'] : "";
            //info($idenreg);
        ?>

    </head>

    <body style="background-color: #2C2C3A;" class="<?php echo ($config !== "Elvi") ? "with-fixed-nav" : ""; ?>">
        
        <?php

            include("includes/preloader.php");
            include("includes/header.php");
        
        ?>
            
        <main>
            
            <form action="Formulaire/traitement.php" id="formPrincipal" name="formPrincipal" method="post">
                    <input type="hidden" id="config" name="config" value="<?php echo $config; ?>">
                    <input type="hidden" id="idenreg" name="idenreg" value="<?php echo $idenreg; ?>">
                    <input type="hidden" id="confChange" name="confChange" value="">

                    <?php
                        switch ($config) {

                            case 'bureautiques':
                                include_once './Formulaire/bureautiques.php';
                                break;
                            case 'Addbureautiques':
                            case 'MODIFbureautiques':
                                 include_once './Formulaire/formBureautiques.php';
                                break;

                            case 'Elvi':
                                include './includes/banner.php';
                                break;

                            case 'scolaires':
                                include_once './Formulaire/scolaires.php';
                                break;
                            case 'Addscolaires':
                            case 'MODIFscolaires':
                                 include_once './Formulaire/formScolaires.php';
                                break;

                            case 'informatiques':
                                include_once './Formulaire/informatiques.php';
                                break;
                            case 'Addinformatiques':
                            case 'MODIFinformatiques':
                                 include_once './Formulaire/formInformatiques.php';
                                break;

                            case 'boissons':
                                include_once './Formulaire/boissons.php';
                                break;
                            case 'Addboissons':
                            case 'MODIFboissons':
                                 include_once './Formulaire/formBoissons.php';
                                break;

                            case 'bonbons':
                                include_once './Formulaire/bonbons.php';
                                break;
                            case 'Addbonbons':
                            case 'MODIFbonbons':
                                 include_once './Formulaire/formBonbons.php';
                                break;

                            case 'biscuits':
                                include_once './Formulaire/biscuits.php';
                                break;
                            case 'Addbiscuits':
                            case 'MODIFbiscuits':
                                 include_once './Formulaire/formBiscuits.php';
                                break;

                            
                            default:
                                # code...
                                break;
                        }
                    ?>

            </form>

        </main>

        <?php  include("includes/js.php");?>

        <script>

            function soumettre(conf) {
                   //alert (conf);
                document.getElementById('config').value = conf;
                document.getElementById('formPrincipal').submit();
            }


            function nouveau(conf) {  //alert('Salut' + conf);
                document.getElementById('idenreg').value = "";
                soumettre(conf);
            }

            function modifier(i) {
                //  alert(i);
                var conf = 'MODIF' + document.getElementById('config').value;
                document.getElementById('idenreg').value = i;
                soumettre(conf);
            }

            function supprimer(i) {
                if (confirm("Voulez vous vraiment supprimer cet enrégistrement ?") === true) {
                    var conf = 'SUPPR' + document.getElementById('config').value;
                    // alert(conf + ' ' +i);
                    document.getElementById('idenreg').value = i;
                    soumettre(conf);
                }
            }

            function onChangeCombo(confChange) {
                document.getElementById('confChange').value = confChange;
                soumettre('onChangeCombo');

            }

            function controleVide(champs, labels) {
                var tch = champs.split('|');
                var tlab = labels.split('|');
                if (tch.length !== tlab.length) {
                    alert("Les paramètres ne concordent pas");
                } else {
                    var n = tch.length;
                        for (let i = 0; i < n; i++) {
                            if (document.getElementById(tch[i]).value === '' | document.getElementById(tch[i]).value === '0') {
                                alert(tlab[i] + " ne peut pas être vide");
                                document.getElementById(tch[i]).focus();
                                return false;
                            }
                        }
                    }
                return true;
            }

            window.addEventListener("load", function() {
                if (document.body.classList.contains("with-fixed-nav")) {
                    let nav = document.querySelector(".navbar");
                    let main = document.querySelector("main");
                    if (nav && main) {
                        main.style.paddingTop = nav.offsetHeight + "px";
                    }
                }
            });

        </script>
        
    </body>

</html>
