<section class="gestion-table carte">
<h2>Carte</h2>

<!-- En-têtes UNE FOIS -->
<div class="carte-ligne entetes" style="display:flex;gap:8px;">
    <h3 class="colonne">Plat</h3>
    <h3 class="colonne">Description</h3>
    <h3 class="colonne">Prix</h3>
    <h3 class="colonne">Catégorie</h3>
    <h3 class="colonne">Ordre</h3>
    <h3 class="colonne">Actions</h3>
</div>

<!-- Boucle des plats -->
<?php foreach ($carte as $plat): ?>
    <form class="gestion-form carte-form" id="form-carte-<?= $plat['id'] ?>" method="POST" action="admin_gestion_carte.php" style="display:flex;align-items:center;gap:8px;width:100%;">
        
        <div class="colonne">
            <textarea class="gestion-input" name="nouveau_nom" style="min-width:120px;"><?= htmlspecialchars($plat['nom']) ?></textarea>
        </div>
        
        <div class="colonne-description">
            <div class="description-text-area">
                <?php
                if (!empty($plat['descriptions'])) {
                    foreach ($plat['descriptions'] as $desc) {
                        echo '<textarea class="gestion-input" name="descriptions[]" style="min-width:120px;">' . htmlspecialchars($desc['description']) . '</textarea>';
                        echo '<input type="hidden" name="description_ids[]" value="' . (int)$desc['id'] . '">';
                    }
                } else {
                    echo '<textarea class="gestion-input" name="descriptions[]" style="min-width:120px;"></textarea>';
                }
                ?>
            </div>
            <button type="button" class="mini-btn add-description" title="Ajouter une description">+</button>
        </div>

        <div class="colonne">
            <input class="gestion-input" type="text" name="nouveau_prix" value="<?= htmlspecialchars(number_format($plat['prix'], 2, '.', '')) ?>" style="width:80px;">
        </div>

        <div class="colonne">
            <select class="gestion-input" name="nouvelle_categorie">
                <option value="plats" <?= $plat['categorie'] === 'plats' ? 'selected' : '' ?>>Plat</option>
                <option value="tartes_flambees" <?= $plat['categorie'] === 'tartes_flambees' ? 'selected' : '' ?>>Tarte flambée</option>
                <option value="desserts" <?= $plat['categorie'] === 'desserts' ? 'selected' : '' ?>>Dessert</option>
            </select>
        </div>

        <div class="colonne">
            <input class="gestion-input" type="number" name="nouvel_ordre" value="<?= (int)$plat['ordre'] ?>" style="width:60px;">
            <input type="hidden" name="id" value="<?= $plat['id'] ?>">
        </div>

        <div class="colonne">
            <button class="mini-btn" type="submit" name="action" value="modifier" title="Modifier">&#9998;</button>
            <?php if ($plat['visible']): ?>
                <button class="mini-btn hide" type="button" name="action" value="masquer" title="Masquer">&#128683;</button>
            <?php else: ?>
                <button class="mini-btn show" type="button" name="action" value="afficher" title="Afficher">&#128065;</button>
            <?php endif; ?>
            <button class="mini-btn delete" type="submit" name="action" value="supprimer" title="Supprimer">&#10006;</button>
        </div>

    </form>
<?php endforeach; ?>
</section>