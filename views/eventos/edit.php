<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Editar Actividad</h2>

<form method="post">
    <div class="mb-3">
        <label for="">Titulo</label>
        <input type="text" name="titulo" class="form-control" value="<?= htmlspecialchars($evento['titulo']) ?>" required>
    </div>
    <div class="mb-3">
        <label for="">Descripcion</label>
        <textarea name="descripcion" class="form-control"  ><?= htmlspecialchars($evento['descripcion']) ?></textarea>
    </div>

    <div class="mb-3">
        <label for="">Fecha Inicio</label>
        <input type="datetime-local" name="start_datetime" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($evento['start_datetime'])) ?>" required>
    </div>
    <div class="mb-3">
        <label for="">Fecha fin</label>
        <input type="datetime-local" name="end_datetime" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($evento['end_datetime'])) ?>" required>
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" name="all_day" class="form-check-input" id="all_day" <?= $evento['all_day'] ? 'checked' : '' ?>>
        <label class="form-check-label" for="all_day"> Todo el dia</label>
    </div> 
    <button class="btn btn-primary" type="submit">Actualizar</button>
</form>

<?php require __DIR__ . '/../layouts/footer.php'; ?>