<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Detalle de Actividad</h2>

<p><strong>Titulo:</strong> <?= htmlspecialchars($evento['titulo']) ?></p>
<p><strong>Descripcion:</strong> <?= htmlspecialchars($evento['descripcion']) ?></p>
<p><strong>Inicio:</strong> <?= $evento['start_datetime'] ?></p>
<p><strong>Fin:</strong> <?= $evento['end_datetime'] ?></p>
<p><strong>Todo el dia:</strong> <?= $evento['all_day'] ? 'Sí' : 'No' ?></p>

<?php if(isset($_SESSION['usuario']) && $_SESSION['usuario'] ['rol'] === 'admin'): ?> 
 <a href="index.php?controller=evento&action=edit&id=<?= $evento['id'] ?>"  class="btn btn-warning">Editar</a>

 <form method="post" action="index.php?controller=evento&action=delete" style="display:inline-block;" onsubmit="return confirm('¿Eliminar evento?');">
    <input type="hidden" name="id" value="<?= $evento['id'] ?>">
    <button class="btn btn-danger">Eliminar</button>
 </form>

 <?php endif; ?>

 <?php require __DIR__ . '/../layouts/footer.php'; ?>

