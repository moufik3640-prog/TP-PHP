<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/config/database.php';

$allowed = ['id', 'nom', 'prenom', 'email', 'filiere', 'created_at'];
$sort = in_array($_GET['sort'] ?? '', $allowed, true) ? $_GET['sort'] : 'id';
$dir  = (($_GET['dir'] ?? 'asc') === 'desc') ? 'DESC' : 'ASC';
$q    = trim($_GET['q'] ?? '');

$sql = 'SELECT * FROM etudiants';
$params = [];
if ($q !== '') {
    $sql .= ' WHERE nom LIKE :q1 OR prenom LIKE :q2 OR email LIKE :q3 OR filiere LIKE :q4';
    $like = '%' . $q . '%';
    $params = [':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like];
}
$sql .= " ORDER BY $sort $dir"; // $sort et $dir proviennent d'une liste blanche

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

$pageTitle = 'Liste des étudiants';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
    <h1>Liste des étudiants</h1>
    <span class="badge"><?= count($students) ?> résultat(s)</span>
</div>

<form method="get" class="search">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Rechercher (nom, prénom, e-mail, filière)…">
    <input type="hidden" name="sort" value="<?= e($sort) ?>">
    <input type="hidden" name="dir" value="<?= e(strtolower($dir)) ?>">
    <button class="btn btn--primary" type="submit">Rechercher</button>
    <?php if ($q !== ''): ?><a class="btn btn--ghost" href="index.php">Réinitialiser</a><?php endif; ?>
</form>

<div class="card table-wrap">
<?php if (!$students): ?>
    <p class="empty">Aucun étudiant trouvé. <a href="add.php">Ajouter le premier</a>.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th><?= sort_link('id', '#', $sort, $dir, $q) ?></th>
                <th><?= sort_link('nom', 'Nom', $sort, $dir, $q) ?></th>
                <th><?= sort_link('prenom', 'Prénom', $sort, $dir, $q) ?></th>
                <th><?= sort_link('email', 'E-mail', $sort, $dir, $q) ?></th>
                <th>Téléphone</th>
                <th><?= sort_link('filiere', 'Filière', $sort, $dir, $q) ?></th>
                <th class="right">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($students as $s): ?>
            <tr>
                <td><?= (int) $s['id'] ?></td>
                <td><?= e($s['nom']) ?></td>
                <td><?= e($s['prenom']) ?></td>
                <td><?= e($s['email']) ?></td>
                <td><?= e($s['telephone'] ?: '—') ?></td>
                <td><span class="tag"><?= e($s['filiere']) ?></span></td>
                <td class="right actions">
                    <a class="btn btn--sm btn--ghost" href="edit.php?id=<?= (int) $s['id'] ?>">Modifier</a>
                    <a class="btn btn--sm btn--danger" href="delete.php?id=<?= (int) $s['id'] ?>">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
