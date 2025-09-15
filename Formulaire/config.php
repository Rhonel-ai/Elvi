<?php

    // Informations de connexion

    $host = 'localhost';
    $dbname = 'elvi';
    $username = 'root';
    $password = '';

    try {

        // Connexion à la base de données avec PDO
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        //echo "Connexion réussie" . "<br></br>";

    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }

    // Fonction pour exécuter une requête SQL sécurisée

    function execute_sql($sql, $params = [])
    {
        global $pdo;
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            // Vérifier si la requête est un SELECT

            if (strpos(strtolower($sql), 'select') !== false) {
                //echo $sql;die();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } else {
                return true; // Pour INSERT, UPDATE, DELETE
            }
        } catch (PDOException $e) {
            die("Erreur SQL : Une erreur est survenue lors du traitement." . $e);
        }
    }

    // Fonction de validation et nettoyage des entrées utilisateur

    // function nettoyer_input($data) {
    //     return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    // }


    function tableauhtml($t, $liste_entete, $liste_colonne,$num = true,$class = "",$btn = "",$liste_sousentete = "",$responsive = true ){  // <-- Nouveau paramètre    
  
        $th = explode('|', $liste_entete);
        $tc = explode('|', $liste_colonne);

        // Vérif cohérence entêtes / colonnes
        if (count($th) != count($tc)) {
            ?>
            <script>alert("Le nombre de colonnes d'entête doit être égal au nombre de colonnes de données !")</script>
            <?php
        } else {
            echo '<div class="card-body">';

            // Si responsive = true → on ajoute le wrapper Bootstrap
            if ($responsive) {
                echo '<div class="table-responsive">';
            }

            echo '<table id="example1" class="table table-bordered table-striped ' . $class . '">';
            echo '<thead>';

            // ===== Première ligne d'entête =====
            echo "<tr>";
            if ($num == true) {
                echo "<th rowspan='" . ($liste_sousentete != "" ? 2 : 1) . "'>N°</th>";
            }
            foreach ($th as $e) {
                if ($liste_sousentete != "") {
                    echo "<th colspan='1'>" . $e . "</th>"; 
                } else {
                    echo "<th>" . $e . "</th>";
                }
            }
            if ($btn != '') {
                echo "<th rowspan='" . ($liste_sousentete != "" ? 2 : 1) . "'>Boutons</th>";
            }
            echo "</tr>";

            // ===== Deuxième ligne (sous-entêtes libres) =====
            if ($liste_sousentete != "") {
                $sous = explode('|', $liste_sousentete);
                echo "<tr>";
                foreach ($sous as $e) {
                    echo "<th>" . $e . "</th>";
                }
                echo "</tr>";
            }

            echo "</thead>";
            echo "<tbody>";

            foreach ($t as $i => $v) {
                echo "<tr>";
                if ($num == true) {
                    echo "<td>" . ($i + 1) . "</td>";
                }
                foreach ($tc as $e) {
                    echo "<td>" . $v[$e] . "</td>";
                }
                if ($btn != '') {
                    echo "<td>";
                    if (strpos($btn, 'modifier') !== false) {
                        ?>
                        <a href="#" class="btn btn-warning btn-sm" 
                            onclick="modifier('<?php echo $v['id'] ?>');" 
                            style="margin:0 2px;" 
                            title="Modifier">
                            <i class="fa fa-edit"></i>
                        </a>
                        <?php
                    }
                    if (strpos($btn, 'supprimer') !== false) {
                        ?>
                        <a href="#" class="btn btn-danger btn-sm" 
                            onclick="supprimer('<?php echo $v['id'] ?>');" 
                            style="margin:0 2px;" 
                            title="Supprimer">
                            <i class="fa fa-remove"></i>
                        </a>
                        <?php
                    }
                    echo "</td>";
                }
                echo "</tr>";
            }

            echo "</tbody>";
            echo "</table>";

            // Fermeture du wrapper responsive si activé
            if ($responsive) {
                echo '</div>';
            }

            echo '</div>';
        }
}




    function doublon($sql)
    {
        $result = execute_sql($sql);

        $n = count($result);
        //  die(count($result));
        if ($n > 0) {
            return 1;
        } else {
            return 0;
        }
    }

    function info($msg)
    {
        ?>
        <script>alert('<?php echo addslashes($msg) ?>');</script>

        <?php
    }

    function chargerCombo($rekete, $idtable, $colonne, $idcombo, $choixdefaut = "Choisir...", $largeur = "210", $onchange = "", $idencours = "", $multiple = "", $idtabloRet = "")
    {
        $affich = "";
        $onch = "";
        $largeur = ($largeur == '') ? '100%' : $largeur . 'px';

        if ($onchange != '')
            $onch = "onchange =" . $onchange; //."'";
        if ($multiple == "") {
            $affich .= "<select class='form-control select2' id='" . $idcombo . "' name='" . $idcombo . "' " . $onch . " style=' width:" . $largeur . ";' >";
        } else {
            $affich .= "<select class='form-control select2' multiple='" . $multiple . "' id='" . $idcombo . "'  name='" . $idtabloRet . "' " . $onch . " style='height: 30px; width: " . $largeur . "px;' >";
        }
        $affich .= "<option value='0'>--" . $choixdefaut . "--</option>";
        $result = execute_sql($rekete);

        if (sizeof($result) > 0) {
            foreach ($result as $list) {

                $depinit = "";
                if ($multiple == "") {
                    if ($list[$idtable] == $idencours) {
                        $depinit = 'selected=selected';
                    }
                } else {
                    if (in_array($list[$idtable], $idencours)) {
                        $depinit = 'selected=selected';
                    }
                }

                $affich .= "<option " . $depinit . " value=" . $list[$idtable] . ">";
                $affich .= $list[$colonne] . "</option>";
            }
        }
        $affich .= "</select>";
        return $affich;
    }

    function onchangeCombo($confchange)
    {
        $conf = 'Acceuil';
        switch ($confchange) {
            case 'changeAnnescoPaiement':
                $conf = 'paiement';
                $_SESSION['valChang']['idannesco'] = $_POST['idannesco'];
                $_SESSION['valChang']['idclasseannesco'] = $_POST['idclasseannesco'];
                break;
            case 'changeRolePermission':
                $conf = 'rolepermission';
                $_SESSION['valChang']['idprofil'] = $_POST['idprofil'];            
                break;
            case 'changeRolePermissions':
                $conf = 'rolepermissionMaj';
                $_SESSION['valChang']['idprofil'] = $_POST['idprofil'];            
                break;
        }
        return $conf;
    }

?>