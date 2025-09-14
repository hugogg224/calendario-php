<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Crear Actividad</h2>

<form method="post">
    <div class="mb-3">
        <label for="">Titulo</label>
        <input type="text" name="titulo" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="">Descripción</label>
        <textarea name="descripcion" class="form-control"></textarea>
    </div>
    <div class="mb-3">
        <label for="">Fecha inicio</label>
        <input type="datetime-local" name="start_datetime" class="form-control" value="<?= $fecha ? $fecha . 'T08:00' : '' ?>" required>
    </div>
    <div class="mb-3">
        <label for="">Fecha fin</label>
        <input type="datetime-local" name="end_datetime" class="form-control" value="<?= $fecha ? $fecha . 'T09:00' : '' ?>" required>
    </div>
    <div class="form-check mb-3">
        <input type="checkbox" name="all_day" class="form-check-input" id="all_day">
        <label for="all_day" class="form-check-label">Todo el dia</label>
    </div>
    <button class="form-check-label" type="submit">Guardar</button>
</form>

<?php require __DIR__ . '/../layouts/footer.php'; ?>