<?php
    $idenreg = isset($_SESSION['idenreg']) ? $_SESSION['idenreg'] : '';
    $config = isset($_SESSION['config']) ? $_SESSION['config'] : '';
    $rekete = "SELECT * from scolaires WHERE id = '" . $idenreg . "' ";
    $scol = execute_sql($rekete);

    if ($config === 'MODIFscolaires' && count($scol) > 0) {
        $scol = $scol[0];
        $nom = $scol['nom'];
        $prix = $scol['prix'];
        $description = $scol['description'];

        // Ajout des colonnes manquantes
        $prix_unitaire_entre  = $scol['prix_unitaire_entre'];
        $prix_unitaire_sortie = $scol['prix_unitaire_sortie'];
        $montant_entre        = $scol['montant_entre'];
        $montant_sortie       = $scol['montant_sortie'];
        $quantite_entre       = $scol['quantite_entre'];
        $quantite_sortie      = $scol['quantite_sortie'];
        $stock_final          = $scol['stock_final'];

    } else {
        $nom = $prix = $description = '';
        $prix_unitaire_entre = $prix_unitaire_sortie = '';
        $montant_entre = $montant_sortie = '';
        $quantite_entre = $quantite_sortie = '';
        $stock_final = '';
    }
?>

<div class="container mt-5 text-white table-responsive">
    <h3 class="mb-4  text-decoration-underline"><u>Formulaire des produits bureautiques</u></h3>
    <div class="elvi">

        <!-- Première ligne -->
        <div class="row g-3 mb-3">
            <!-- Nom -->
            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label><strong>Nom (*)</strong></label>
                    <input type="text" name="nom" id="nom" class="form-control"
                        onkeyup="enMajuscule('nom',1);" value="<?php echo $nom; ?>">
                </div>
            </div>

            <!-- Prix -->
            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label><strong>Prix (*)</strong></label>
                    <input type="number" step="0.01" min="0" name="prix" id="prix" class="form-control" required
                        onkeyup="typenumerique(this);" value="<?php echo $prix; ?>">
                </div>
            </div>

            <!-- Description -->
            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label><strong>Description</strong></label>
                    <textarea name="description" id="description" class="form-control" rows="4"
                        onkeyup="enMajuscule('description',1);"><?php echo $description; ?></textarea>
                </div>
            </div>
        </div>

        <!-- Deuxième ligne -->
        <div class="row g-3 mb-3">
            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label><strong>Prix unitaire entrée</strong></label>
                    <input type="number" step="0.01" min="0" name="prix_unitaire_entre" id="prix_unitaire_entre"
                        class="form-control" value="<?php echo $prix_unitaire_entre; ?>">
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label><strong>Prix unitaire sortie</strong></label>
                    <input type="number" step="0.01" min="0" name="prix_unitaire_sortie" id="prix_unitaire_sortie"
                        class="form-control" value="<?php echo $prix_unitaire_sortie; ?>">
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label><strong>Quantité entrée</strong></label>
                    <input type="number" min="0" name="quantite_entre" id="quantite_entre"
                        class="form-control" value="<?php echo $quantite_entre; ?>">
                </div>
            </div>
        </div>

        <!-- Troisième ligne -->
        <div class="row g-3 mb-3">
            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label><strong>Quantité sortie</strong></label>
                    <input type="number" min="0" name="quantite_sortie" id="quantite_sortie"
                        class="form-control" value="<?php echo $quantite_sortie; ?>">
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label><strong>Montant entrée</strong></label>
                    <input type="number" step="0.01" min="0" name="montant_entre" id="montant_entre"
                        class="form-control" value="<?php echo $montant_entre; ?>">
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label><strong>Montant sortie</strong></label>
                    <input type="number" step="0.01" min="0" name="montant_sortie" id="montant_sortie"
                        class="form-control" value="<?php echo $montant_sortie; ?>">
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label><strong>Stock Final</strong></label>
                    <input type="number" step="0.01" min="0" name="stock_final" id="stock_final"
                        class="form-control" value="<?php echo $stock_final; ?>">
                </div>
            </div>
        </div>

        <!-- Boutons -->
        <div class="d-flex flex-wrap gap-2 mt-4">
            <input type="button" onClick="valider();" class="btn btn-primary" value="Enregistrer">
            <a href="index.php" class="btn btn-secondary">Annuler</a>
            <a href="#" class="btn btn-light" onClick="retour();">Retour</a>
        </div>

    </div>
</div>

<?php include("includes/footer.php"); ?>

<script>
    function retour() {
        document.getElementById('config').value = 'scolaires';
        document.getElementById('formPrincipal').submit();
    }
    function valider() {
        if (controleVide('nom|prix|description|prix_unitaire_entre|prix_unitaire_sortie|quantite_entre|quantite_sortie|montant_entre|montant_sortie', 'Le nom |Le prix |La description |Le prix unitaire entrée |Le prix unitaire sortie |La quantité entrée |La quantité sortie |Le montant entrée |Le montant sortie')) {
            soumettre('valider_scolaire');
        }
    }
</script>




