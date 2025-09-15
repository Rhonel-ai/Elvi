<?php


    include_once ("config.php");
    if(!isset($_SESSION))  session_start();
    $_SESSION['config']= isset($_POST['config'])?$_POST['config']:"Elvi";
    $_SESSION['idenreg']= isset($_POST['idenreg'])?$_POST['idenreg']:"" ;
    //echo $_SESSION['config']; print_r($_POST); die();

    switch ($_SESSION['config']) {

          
        case 'Login':
          if($_POST['Username']=='Elvi' && $_POST['password']=='grace'){
            $_SESSION["connectLogin"] = true ;
            $_SESSION['config'] = 'Elvi';
          }else{
            unset( $_SESSION["connectLogin"]);
            info("Paramètres incorrect");
          }
          break;
        
       # code...
       break;

        // ================== TABLE BUREAUTIQUES ==================
    case 'valider_bureautique':
    //print_r($_POST); die();

        if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
          $rekDoub = "SELECT * FROM bureautiques 
                      WHERE nom='" . $_POST['nom'] . "' 
                      AND prix='" . $_POST['prix'] . "' 
                      AND description='" . addslashes($_POST['description']) . "' 
                      AND quantite_entre='" . $_POST['quantite_entre'] . "'
                      AND prix_unitaire_entre='" . $_POST['prix_unitaire_entre'] . "'
                      AND quantite_sortie='" . $_POST['quantite_sortie'] . "'
                      AND prix_unitaire_sortie='" . $_POST['prix_unitaire_sortie'] . "'
                      AND stock_final='" . $_POST['stock_final'] . "'
                      AND id != '" . $_SESSION['idenreg'] . "'";
        } else {
          $rekDoub = "SELECT * FROM bureautiques 
                      WHERE nom='" . $_POST['nom'] . "' 
                      AND prix='" . $_POST['prix'] . "' 
                      AND description='" . addslashes($_POST['description']) . "' 
                      AND quantite_entre='" . $_POST['quantite_entre'] . "'
                      AND prix_unitaire_entre='" . $_POST['prix_unitaire_entre'] . "'
                      AND quantite_sortie='" . $_POST['quantite_sortie'] . "'
                      AND prix_unitaire_sortie='" . $_POST['prix_unitaire_sortie'] . "'
                      AND stock_final='" . $_POST['stock_final'] . "'";
        }

        $doub = doublon($rekDoub);
        if (intval($doub) == 0) {
          if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
            $rekete = "UPDATE bureautiques SET 
                          nom='" . $_POST['nom'] . "', 
                          prix='" . $_POST['prix'] . "', 
                          description='" . addslashes($_POST['description']) . "',
                          quantite_entre='" . $_POST['quantite_entre'] . "',
                          prix_unitaire_entre='" . $_POST['prix_unitaire_entre'] . "',
                          quantite_sortie='" . $_POST['quantite_sortie'] . "',
                          prix_unitaire_sortie='" . $_POST['prix_unitaire_sortie'] . "',
                          stock_final='" . $_POST['stock_final'] . "'
                        WHERE id='" . $_SESSION['idenreg'] . "'";
          } else {
            $rekete = "INSERT INTO bureautiques 
                        (nom, prix, description, quantite_entre, prix_unitaire_entre, quantite_sortie, prix_unitaire_sortie, stock_final) 
                       VALUES 
                        ('" . $_POST['nom'] . "', 
                         '" . $_POST['prix'] . "', 
                         '" . addslashes($_POST['description']) . "',
                         '" . $_POST['quantite_entre'] . "',
                         '" . $_POST['prix_unitaire_entre'] . "',
                         '" . $_POST['quantite_sortie'] . "',
                         '" . $_POST['prix_unitaire_sortie'] . "',
                         '" . $_POST['stock_final'] . "')";
          }
          execute_sql($rekete);
          //die();
          $_SESSION['config'] = 'bureautiques';
        } else {
          info("Doublon d'information");
          $_SESSION['config'] = ($_SESSION['idenreg'] != "" && $_SESSION['idenreg'] > 0) ? 'MODIFbureautiques' : 'Addbureautiques';
          echo "<script>window.history.back();</script>";
        }
        break;

    case 'SUPPRbureautiques':
        $rekete = "DELETE FROM bureautiques WHERE id = '" . $_POST['idenreg'] . "'";
        execute_sql($rekete);
        $_SESSION['config'] = 'bureautiques';
        break;

    // ================== TABLE INFORMATIQUES ==================
    case 'valider_informatique':
        if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
          $rekDoub = "SELECT * FROM informatiques 
                      WHERE nom='" . $_POST['nom'] . "' 
                      AND prix='" . $_POST['prix'] . "' 
                      AND description='" . addslashes($_POST['description']) . "' 
                      AND quantite_entre='" . $_POST['quantite_entre'] . "'
                      AND prix_unitaire_entre='" . $_POST['prix_unitaire_entre'] . "'
                      AND quantite_sortie='" . $_POST['quantite_sortie'] . "'
                      AND prix_unitaire_sortie='" . $_POST['prix_unitaire_sortie'] . "'
                      AND stock_final='" . $_POST['stock_final'] . "'
                      AND id != '" . $_SESSION['idenreg'] . "'";
        } else {
          $rekDoub = "SELECT * FROM informatiques 
                      WHERE nom='" . $_POST['nom'] . "' 
                      AND prix='" . $_POST['prix'] . "' 
                      AND description='" . addslashes($_POST['description']) . "' 
                      AND quantite_entre='" . $_POST['quantite_entre'] . "'
                      AND prix_unitaire_entre='" . $_POST['prix_unitaire_entre'] . "'
                      AND quantite_sortie='" . $_POST['quantite_sortie'] . "'
                      AND prix_unitaire_sortie='" . $_POST['prix_unitaire_sortie'] . "'
                      AND stock_final='" . $_POST['stock_final'] . "'";
        }

        $doub = doublon($rekDoub);
        if (intval($doub) == 0) {
          if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
            $rekete = "UPDATE informatiques SET 
                          nom='" . $_POST['nom'] . "', 
                          prix='" . $_POST['prix'] . "', 
                          description='" . addslashes($_POST['description']) . "',
                          quantite_entre='" . $_POST['quantite_entre'] . "',
                          prix_unitaire_entre='" . $_POST['prix_unitaire_entre'] . "',
                          quantite_sortie='" . $_POST['quantite_sortie'] . "',
                          prix_unitaire_sortie='" . $_POST['prix_unitaire_sortie'] . "',
                          stock_final='" . $_POST['stock_final'] . "'
                        WHERE id='" . $_SESSION['idenreg'] . "'";
          } else {
            $rekete = "INSERT INTO informatiques 
                        (nom, prix, description, quantite_entre, prix_unitaire_entre, quantite_sortie, prix_unitaire_sortie, stock_final) 
                       VALUES 
                        ('" . $_POST['nom'] . "', 
                         '" . $_POST['prix'] . "', 
                         '" . addslashes($_POST['description']) . "',
                         '" . $_POST['quantite_entre'] . "',
                         '" . $_POST['prix_unitaire_entre'] . "',
                         '" . $_POST['quantite_sortie'] . "',
                         '" . $_POST['prix_unitaire_sortie'] . "',
                         '" . $_POST['stock_final'] . "')";
          }
          execute_sql($rekete);
          $_SESSION['config'] = 'informatiques';
        } else {
          info("Doublon d'information");
          $_SESSION['config'] = ($_SESSION['idenreg'] != "" && $_SESSION['idenreg'] > 0) ? 'MODIFinformatiques' : 'Addinformatiques';
          echo "<script>window.history.back();</script>";
        }
        break;

    case 'SUPPRinformatiques':
        $rekete = "DELETE FROM informatiques WHERE id = '" . $_POST['idenreg'] . "'";
        execute_sql($rekete);
        $_SESSION['config'] = 'informatiques';
        break;

    // ================== TABLE BISCUITS ==================
    case 'valider_biscuit':
    // print_r($_POST); die();
        if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
          $rekDoub = "SELECT * FROM biscuits 
                      WHERE nom='" . $_POST['nom'] . "' 
                      AND prix='" . $_POST['prix'] . "' 
                      AND description='" . addslashes($_POST['description']) . "' 
                      AND quantite_entre='" . $_POST['quantite_entre'] . "'
                      AND prix_unitaire_entre='" . $_POST['prix_unitaire_entre'] . "'
                      AND quantite_sortie='" . $_POST['quantite_sortie'] . "'
                      AND prix_unitaire_sortie='" . $_POST['prix_unitaire_sortie'] . "'
                      AND stock_final='" . $_POST['stock_final'] . "'
                      AND id != '" . $_SESSION['idenreg'] . "'";
        } else {
          $rekDoub = "SELECT * FROM biscuits 
                      WHERE nom='" . $_POST['nom'] . "' 
                      AND prix='" . $_POST['prix'] . "' 
                      AND description='" . addslashes($_POST['description']) . "' 
                      AND quantite_entre='" . $_POST['quantite_entre'] . "'
                      AND prix_unitaire_entre='" . $_POST['prix_unitaire_entre'] . "'
                      AND quantite_sortie='" . $_POST['quantite_sortie'] . "'
                      AND prix_unitaire_sortie='" . $_POST['prix_unitaire_sortie'] . "'
                      AND stock_final='" . $_POST['stock_final'] . "'";
        }

        $doub = doublon($rekDoub);
        if (intval($doub) == 0) {
          if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
            $rekete = "UPDATE biscuits SET 
                          nom='" . $_POST['nom'] . "', 
                          prix='" . $_POST['prix'] . "', 
                          description='" . addslashes($_POST['description']) . "',
                          quantite_entre='" . $_POST['quantite_entre'] . "',
                          prix_unitaire_entre='" . $_POST['prix_unitaire_entre'] . "',
                          quantite_sortie='" . $_POST['quantite_sortie'] . "',
                          prix_unitaire_sortie='" . $_POST['prix_unitaire_sortie'] . "',
                          stock_final='" . $_POST['stock_final'] . "'
                        WHERE id='" . $_SESSION['idenreg'] . "'";
          } else {
            $rekete = "INSERT INTO biscuits 
                        (nom, prix, description, quantite_entre, prix_unitaire_entre, quantite_sortie, prix_unitaire_sortie, stock_final) 
                       VALUES 
                        ('" . $_POST['nom'] . "', 
                         '" . $_POST['prix'] . "', 
                         '" . addslashes($_POST['description']) . "',
                         '" . $_POST['quantite_entre'] . "',
                         '" . $_POST['prix_unitaire_entre'] . "',
                         '" . $_POST['quantite_sortie'] . "',
                         '" . $_POST['prix_unitaire_sortie'] . "',
                         '" . $_POST['stock_final'] . "')";
          }
          execute_sql($rekete);
          $_SESSION['config'] = 'biscuits';
          // die();
        } else {
          info("Doublon d'information");
          $_SESSION['config'] = ($_SESSION['idenreg'] != "" && $_SESSION['idenreg'] > 0) ? 'MODIFbiscuits' : 'Addbiscuits';
          echo "<script>window.history.back();</script>";
        }
        break;

    case 'SUPPRbiscuits':
        $rekete = "DELETE FROM biscuits WHERE id = '" . $_POST['idenreg'] . "'";
        execute_sql($rekete);
        $_SESSION['config'] = 'biscuits';
        break;

    // ================== TABLE BONBONS ==================
    case 'valider_bonbon':
        if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
          $rekDoub = "SELECT * FROM bonbons 
                      WHERE nom='" . $_POST['nom'] . "' 
                      AND prix='" . $_POST['prix'] . "' 
                      AND description='" . addslashes($_POST['description']) . "' 
                      AND quantite_entre='" . $_POST['quantite_entre'] . "'
                      AND prix_unitaire_entre='" . $_POST['prix_unitaire_entre'] . "'
                      AND quantite_sortie='" . $_POST['quantite_sortie'] . "'
                      AND prix_unitaire_sortie='" . $_POST['prix_unitaire_sortie'] . "'
                      AND stock_final='" . $_POST['stock_final'] . "'
                      AND id != '" . $_SESSION['idenreg'] . "'";
        } else {
          $rekDoub = "SELECT * FROM bonbons 
                      WHERE nom='" . $_POST['nom'] . "' 
                      AND prix='" . $_POST['prix'] . "' 
                      AND description='" . addslashes($_POST['description']) . "' 
                      AND quantite_entre='" . $_POST['quantite_entre'] . "'
                      AND prix_unitaire_entre='" . $_POST['prix_unitaire_entre'] . "'
                      AND quantite_sortie='" . $_POST['quantite_sortie'] . "'
                      AND prix_unitaire_sortie='" . $_POST['prix_unitaire_sortie'] . "'
                      AND stock_final='" . $_POST['stock_final'] . "'";
        }

        $doub = doublon($rekDoub);
        if (intval($doub) == 0) {
          if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
            $rekete = "UPDATE bonbons SET 
                          nom='" . $_POST['nom'] . "', 
                          prix='" . $_POST['prix'] . "', 
                          description='" . addslashes($_POST['description']) . "',
                          quantite_entre='" . $_POST['quantite_entre'] . "',
                          prix_unitaire_entre='" . $_POST['prix_unitaire_entre'] . "',
                          quantite_sortie='" . $_POST['quantite_sortie'] . "',
                          prix_unitaire_sortie='" . $_POST['prix_unitaire_sortie'] . "',
                          stock_final='" . $_POST['stock_final'] . "'
                        WHERE id='" . $_SESSION['idenreg'] . "'";
          } else {
            $rekete = "INSERT INTO bonbons 
                        (nom, prix, description, quantite_entre, prix_unitaire_entre, quantite_sortie, prix_unitaire_sortie, stock_final) 
                       VALUES 
                        ('" . $_POST['nom'] . "', 
                         '" . $_POST['prix'] . "', 
                         '" . addslashes($_POST['description']) . "',
                         '" . $_POST['quantite_entre'] . "',
                         '" . $_POST['prix_unitaire_entre'] . "',
                         '" . $_POST['quantite_sortie'] . "',
                         '" . $_POST['prix_unitaire_sortie'] . "',
                         '" . $_POST['stock_final'] . "')";
          }
          execute_sql($rekete);
          $_SESSION['config'] = 'bonbons';
        } else {
          info("Doublon d'information");
          $_SESSION['config'] = ($_SESSION['idenreg'] != "" && $_SESSION['idenreg'] > 0) ? 'MODIFbonbons' : 'Addbonbons';
          echo "<script>window.history.back();</script>";
        }
        break;

    case 'SUPPRbonbons':
        $rekete = "DELETE FROM bonbons WHERE id = '" . $_POST['idenreg'] . "'";
        execute_sql($rekete);
        $_SESSION['config'] = 'bonbons';
        break;

    // ================== TABLE BOISSONS ==================
    case 'valider_boisson':
        if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
          $rekDoub = "SELECT * FROM boissons 
                      WHERE nom='" . $_POST['nom'] . "' 
                      AND prix='" . $_POST['prix'] . "' 
                      AND description='" . addslashes($_POST['description']) . "' 
                      AND quantite_entre='" . $_POST['quantite_entre'] . "'
                      AND prix_unitaire_entre='" . $_POST['prix_unitaire_entre'] . "'
                      AND quantite_sortie='" . $_POST['quantite_sortie'] . "'
                      AND prix_unitaire_sortie='" . $_POST['prix_unitaire_sortie'] . "'
                      AND stock_final='" . $_POST['stock_final'] . "'
                      AND id != '" . $_SESSION['idenreg'] . "'";
        } else {
          $rekDoub = "SELECT * FROM boissons 
                      WHERE nom='" . $_POST['nom'] . "' 
                      AND prix='" . $_POST['prix'] . "' 
                      AND description='" . addslashes($_POST['description']) . "' 
                      AND quantite_entre='" . $_POST['quantite_entre'] . "'
                      AND prix_unitaire_entre='" . $_POST['prix_unitaire_entre'] . "'
                      AND quantite_sortie='" . $_POST['quantite_sortie'] . "'
                      AND prix_unitaire_sortie='" . $_POST['prix_unitaire_sortie'] . "'
                      AND stock_final='" . $_POST['stock_final'] . "'";
        }

        $doub = doublon($rekDoub);
        if (intval($doub) == 0) {
          if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
            $rekete = "UPDATE boissons SET 
                          nom='" . $_POST['nom'] . "', 
                          prix='" . $_POST['prix'] . "', 
                          description='" . addslashes($_POST['description']) . "',
                          quantite_entre='" . $_POST['quantite_entre'] . "',
                          prix_unitaire_entre='" . $_POST['prix_unitaire_entre'] . "',
                          quantite_sortie='" . $_POST['quantite_sortie'] . "',
                          prix_unitaire_sortie='" . $_POST['prix_unitaire_sortie'] . "',
                          stock_final='" . $_POST['stock_final'] . "'
                        WHERE id='" . $_SESSION['idenreg'] . "'";
          } else {
            $rekete = "INSERT INTO boissons 
                        (nom, prix, description, quantite_entre, prix_unitaire_entre, quantite_sortie, prix_unitaire_sortie, stock_final) 
                       VALUES 
                        ('" . $_POST['nom'] . "', 
                         '" . $_POST['prix'] . "', 
                         '" . addslashes($_POST['description']) . "',
                         '" . $_POST['quantite_entre'] . "',
                         '" . $_POST['prix_unitaire_entre'] . "',
                         '" . $_POST['quantite_sortie'] . "',
                         '" . $_POST['prix_unitaire_sortie'] . "',
                         '" . $_POST['stock_final'] . "')";
          }
          execute_sql($rekete);
          $_SESSION['config'] = 'boissons';
        } else {
          info("Doublon d'information");
          $_SESSION['config'] = ($_SESSION['idenreg'] != "" && $_SESSION['idenreg'] > 0) ? 'MODIFboissons' : 'Addboissons';
          echo "<script>window.history.back();</script>";
        }
        break;

    case 'SUPPRboissons':
        $rekete = "DELETE FROM boissons WHERE id = '" . $_POST['idenreg'] . "'";
        execute_sql($rekete);
        $_SESSION['config'] = 'boissons';
        break;

    // ================== TABLE SCOLAIRES ==================
    case 'valider_scolaire':
      // print_r($_POST); 
        if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
          $rekDoub = "SELECT * FROM scolaires 
                      WHERE nom='" . $_POST['nom'] . "' 
                      AND prix='" . $_POST['prix'] . "' 
                      AND description='" . addslashes($_POST['description']) . "' 
                      AND quantite_entre='" . $_POST['quantite_entre'] . "'
                      AND prix_unitaire_entre='" . $_POST['prix_unitaire_entre'] . "'
                      AND quantite_sortie='" . $_POST['quantite_sortie'] . "'
                      AND prix_unitaire_sortie='" . $_POST['prix_unitaire_sortie'] . "'
                      AND stock_final='" . $_POST['stock_final'] . "'
                      AND id != '" . $_SESSION['idenreg'] . "'";
        } else {
          $rekDoub = "SELECT * FROM scolaires 
                      WHERE nom='" . $_POST['nom'] . "' 
                      AND prix='" . $_POST['prix'] . "' 
                      AND description='" . addslashes($_POST['description']) . "' 
                      AND quantite_entre='" . $_POST['quantite_entre'] . "'
                      AND prix_unitaire_entre='" . $_POST['prix_unitaire_entre'] . "'
                      AND quantite_sortie='" . $_POST['quantite_sortie'] . "'
                      AND prix_unitaire_sortie='" . $_POST['prix_unitaire_sortie'] . "'
                      AND stock_final='" . $_POST['stock_final'] . "'";
        }

        $doub = doublon($rekDoub);
        if (intval($doub) == 0) {
          if ($_SESSION['idenreg'] != "" && ($_SESSION['idenreg']) > 0) {
            $rekete = "UPDATE scolaires SET 
                          nom='" . $_POST['nom'] . "', 
                          prix='" . $_POST['prix'] . "', 
                          description='" . addslashes($_POST['description']) . "',
                          quantite_entre='" . $_POST['quantite_entre'] . "',
                          prix_unitaire_entre='" . $_POST['prix_unitaire_entre'] . "',
                          quantite_sortie='" . $_POST['quantite_sortie'] . "',
                          prix_unitaire_sortie='" . $_POST['prix_unitaire_sortie'] . "',
                          stock_final='" . $_POST['stock_final'] . "'
                        WHERE id='" . $_SESSION['idenreg'] . "'";
          } else {
            $rekete = "INSERT INTO scolaires 
                        (nom, prix, description, quantite_entre, prix_unitaire_entre, quantite_sortie, prix_unitaire_sortie, stock_final) 
                       VALUES 
                        ('" . $_POST['nom'] . "', 
                         '" . $_POST['prix'] . "', 
                         '" . addslashes($_POST['description']) . "',
                         '" . $_POST['quantite_entre'] . "',
                         '" . $_POST['prix_unitaire_entre'] . "',
                         '" . $_POST['quantite_sortie'] . "',
                         '" . $_POST['prix_unitaire_sortie'] . "',
                         '" . $_POST['stock_final'] . "')";
          }
          execute_sql($rekete);
          // die();
          $_SESSION['config'] = 'scolaires';
        } else {
          info("Doublon d'information");
          $_SESSION['config'] = ($_SESSION['idenreg'] != "" && $_SESSION['idenreg'] > 0) ? 'MODIFscolaires' : 'Addscolaires';
          echo "<script>window.history.back();</script>";
        }
        break;

    case 'SUPPRscolaires':
        $rekete = "DELETE FROM scolaires WHERE id = '" . $_POST['idenreg'] . "'";
        execute_sql($rekete);
        $_SESSION['config'] = 'scolaires';
        break;
  }



?>

<script>
          document.location.href="../index.php";
</script>




