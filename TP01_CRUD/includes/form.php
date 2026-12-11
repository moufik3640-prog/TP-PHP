<form method="post" class="card form" novalidate>
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

    <div class="form__row">
        <div class="field <?= isset($errors['nom']) ? 'field--error' : '' ?>">
            <label for="nom">Nom *</label>
            <input type="text" id="nom" name="nom" value="<?= e($data['nom']) ?>" maxlength="60" required>
            <?php if (isset($errors['nom'])): ?><small class="error"><?= e($errors['nom']) ?></small><?php endif; ?>
        </div>
        <div class="field <?= isset($errors['prenom']) ? 'field--error' : '' ?>">
            <label for="prenom">Prénom *</label>
            <input type="text" id="prenom" name="prenom" value="<?= e($data['prenom']) ?>" maxlength="60" required>
            <?php if (isset($errors['prenom'])): ?><small class="error"><?= e($errors['prenom']) ?></small><?php endif; ?>
        </div>
    </div>

    <div class="field <?= isset($errors['email']) ? 'field--error' : '' ?>">
        <label for="email">E-mail *</label>
        <input type="email" id="email" name="email" value="<?= e($data['email']) ?>" maxlength="120" required>
        <?php if (isset($errors['email'])): ?><small class="error"><?= e($errors['email']) ?></small><?php endif; ?>
    </div>

    <div class="form__row">
        <div class="field <?= isset($errors['telephone']) ? 'field--error' : '' ?>">
            <label for="telephone">Téléphone</label>
            <input type="text" id="telephone" name="telephone" value="<?= e($data['telephone']) ?>" maxlength="20">
            <?php if (isset($errors['telephone'])): ?><small class="error"><?= e($errors['telephone']) ?></small><?php endif; ?>
        </div>
        <div class="field <?= isset($errors['filiere']) ? 'field--error' : '' ?>">
            <label for="filiere">Filière *</label>
            <select id="filiere" name="filiere" required>
                <option value="">— Choisir —</option>
                <?php foreach (FILIERES as $f): ?>
                    <option value="<?= e($f) ?>" <?= $data['filiere'] === $f ? 'selected' : '' ?>><?= e($f) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['filiere'])): ?><small class="error"><?= e($errors['filiere']) ?></small><?php endif; ?>
        </div>
    </div>

    <div class="form__actions">
        <a class="btn btn--ghost" href="index.php">Annuler</a>
        <button type="submit" class="btn btn--primary"><?= e($submitLabel) ?></button>
    </div>
</form>
