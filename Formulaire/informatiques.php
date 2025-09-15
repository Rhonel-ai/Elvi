<div class="container mt-5 d-flex justify-self-center table-responsive">
    <div class="col-lg-10" style="color: white;">
        <div class="row mb-3 align-items-center">
            <div class="col-md-10" >
                <u><h3 style="color: white;">Liste des produits - informatiques</h3></u>
            </div>
            <div class="col-md-2 text-end">
                <button type="button" onclick="nouveau('Addinformatiques');" class="btn btn-primary">NOUVEAU</button>
            </div>
        </div>

        <div class="elvi">
            <div class="row mb-3">
                <?php
                    $Rekete = "SELECT * FROM informatiques ORDER BY nom";
                    $Resulta = execute_sql($Rekete);

                    // === Ligne principale (comme dans la fiche de stock) ===
                    $entete = "DESIGNATIONS|PRIX|DESCRIPTIONS|PRIX ENTRÉES|PRIX SORTIES|MONTANT ENTRÉES|MONTANT SORTIES|ENTRÉES|SORTIES|STOCK FINAL|DATE";

                    // === Colonnes de données correspondantes ===
                    $colonne = "nom|prix|description|prix_unitaire_entre|prix_unitaire_sortie|montant_entre|montant_sortie|quantite_entre|quantite_sortie|stock_final|date_operation";

                    // === Sous-colonnes regroupées ===
                    $sousentete = "Nom|Prix articles|Description articles|Prix Entrée|Prix Sortie|Montant Entrée|Montant Sortie|Quantité Entrée|Quantité Sortie|Stock Final|Date Opération";

                    $class = 'class="table table-bordered table-striped"';
                    $btn = 'modifier|supprimer';

                    tableauhtml($Resulta, $entete, $colonne, true, $class, $btn, $sousentete);
                ?>
            </div>
        </div>
    </div>
</div>
