<?php
/*
---------------------------------------------
Universidad Libre - Cali
Programación Web - Corte 3
Autor: Andrés Felipe Martínez Veloza - Código: 2316613
---------------------------------------------
*/

require 'config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$table = 'estudiantes';

//Crear tabla de preferencias si no existe
$ugp_create = "
    CREATE TABLE IF NOT EXISTS user_grid_prefs(
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        table_name VARCHAR(100) NOT NULL,
        columns_json TEXT NOT NULL,
        sort_field VARCHAR(100),
        sort_dir ENUM('ASC','DESC') DEFAULT 'ASC',
        filter_field VARCHAR(100),
        filter_op VARCHAR(10),
        filter_value TEXT,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY(user_id,table_name)
    )";
$pdo->exec($ugp_create);

// Obtener las columnas de la tabla
$colsStmt = $pdo->query("DESCRIBE $table");
$allCols = [];
while ($r = $colsStmt->fetch()) $allCols[] = $r['Field'];

// Obtener preferencias del usuario
$prefStmt = $pdo->prepare("SELECT * FROM user_grid_prefs WHERE user_id=:u AND table_name=:t LIMIT 1");
$prefStmt->execute([':u'=>$user_id, ':t'=>$table]);
$pref = $prefStmt->fetch();

if ($pref) {
    $columns = json_decode($pref['columns_json'], true);
    if (!is_array($columns) || count($columns) == 0) {
        $columns = array_slice($allCols, 0, 6);
    }
} else {
    $columns = array_slice($allCols, 0, 6);
}
$columns = array_values(array_intersect($columns, $allCols));

$where = "1=1";
$params = [];

// Filtro con operador “=”
if ($pref && $pref['filter_field']) {
    $field = $pref['filter_field'];
    $op = $pref['filter_op'];
    $val = $pref['filter_value'];

    // Caso especial para correos
    if ($field === "Correo" && $op === "=") {
        $op = "LIKE";
        $val = '%@' . $val;
    }

    $where = "$field $op :f";
    $params[':f'] = $val;
}

// Ordenamiento del GRID
$order = "";
if ($pref && $pref['sort_field']) {
    $dir = strtoupper($pref['sort_dir']) === 'DESC' ? 'DESC' : 'ASC';
    $order = "ORDER BY {$pref['sort_field']} $dir";
}

// Paginación y opción “Ver todos”
$mostrarTodos = isset($_GET['all']) && $_GET['all'] == 1;
$limit = 10;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Construcción de SQL
$select_cols = implode(",", array_map(fn($c) => "`$c`", $columns));

if ($mostrarTodos) {
    $sql = "SELECT $select_cols FROM $table WHERE $where $order";
} else {
    $sql = "SELECT $select_cols FROM $table WHERE $where $order LIMIT :l OFFSET :o";
}

$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) $stmt->bindValue($k, $v);
if (!$mostrarTodos) {
    $stmt->bindValue(':l', (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(':o', (int)$offset, PDO::PARAM_INT);
}

$stmt->execute();
$rows = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>GRID de estudiantes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#eef2f7; }
.container {
    background:white;
    max-width:1100px;
    padding:25px;
    margin-top:30px;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}
.table thead { background:#0d6efd; color:white; }
h4 span { color:#198754; font-weight:bold; }
</style>
</head>

<body>

<div class="container">

<div class="d-flex justify-content-between align-items-center mb-3">
<h4 class="mb-0">Bienvenido, Andrés Felipe Martínez Veloza (Código: 2316613)</h4>
<div>
<a href="logout.php" class="btn btn-danger btn-sm">Salir</a>
<button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#customModal">⚙ Personalizar</button>
<a href="?all=1" class="btn btn-info btn-sm">Ver todos los registros</a>
</div>
</div>

<table class="table table-hover table-bordered text-center align-middle">
<thead>
<tr>
<?php foreach ($columns as $c): ?>
<th><?= $c ?></th>
<?php endforeach; ?>
</tr>
</thead>

<tbody>
<?php foreach($rows as $row): ?>
<tr>
<?php foreach($columns as $c): ?>
<td><?= htmlspecialchars($row[$c]) ?></td>
<?php endforeach; ?>
</tr>
<?php endforeach; ?>
</tbody>
</table>

</div>

<div class="modal fade" id="customModal">
<div class="modal-dialog modal-dialog-centered modal-lg">
<div class="modal-content shadow">

<div class="modal-header bg-primary text-white">
<h5 class="modal-title">⚙ Personalizar Vista del GRID</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<form method="POST" action="save_prefs.php">
<div class="modal-body">

<div class="row">
<div class="col-md-6">
<label class="fw-bold">Columnas visibles:</label>
<div class="border p-2 rounded" style="max-height:230px;overflow:auto;">
<?php foreach($allCols as $c): ?>
<div>
<input type="checkbox" name="columns[]" value="<?= $c ?>" <?= in_array($c, $columns) ? 'checked':'' ?>>
<?= $c ?>
</div>
<?php endforeach; ?>
</div>
</div>

<div class="col-md-6">
<label class="fw-bold">Ordenar por:</label>
<select name="sort_field" class="form-select mb-2">
<option value="">Sin orden</option>
<?php foreach($allCols as $c): ?>
<option value="<?= $c ?>" <?= ($pref['sort_field'] ?? '') == $c ? 'selected':'' ?>>
<?= $c ?>
</option>
<?php endforeach; ?>
</select>

<select name="sort_dir" class="form-select">
<option value="ASC">Ascendente (A→Z)</option>
<option value="DESC" <?= ($pref['sort_dir'] ?? '')=='DESC'?'selected':'' ?>>Descendente (Z→A)</option>
</select>

<hr>

<label class="fw-bold">Filtrar:</label>
<select name="filter_field" class="form-select mb-2">
<option value="">Sin filtro</option>
<?php foreach($allCols as $c): ?>
<option value="<?= $c ?>" <?= ($pref['filter_field'] ?? '') == $c ? 'selected':'' ?>>
<?= $c ?>
</option>
<?php endforeach; ?>
</select>

<select name="filter_op" class="form-select mb-2">
<option value="=">= (Igual)</option>
<option value="!=">!= (Diferente)</option>
<option value=">">> (Mayor)</option>
<option value="&lt;">< (Menor)</option>
<option value=">=">>= (Mayor o igual)</option>
<option value="<="><= (Menor o igual)</option>
</select>

<input type="text" class="form-control" name="filter_value"
 value="<?= $pref['filter_value'] ?? '' ?>" placeholder="Ingrese valor">

</div>
</div>
</div>

<div class="modal-footer">
<button type="submit" class="btn btn-success">💾 Guardar Cambios</button>
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
</div>

</form>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
