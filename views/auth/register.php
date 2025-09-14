
<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Registro de usuario</h2>

<?php if(!empty($error)): ?>
    <div class="alert alert-danger"><?=htmlspecialchars($error) ?> </div>
<?php endif; ?>

<form method="post" action="index.php?controller=auth&action=registerPost">
    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    
    <div class="mb-3">
        <label>Contraseña</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label >Rol</label>
        <select name="rol" class="form-select">
            <option value="estudiante">Estudiante</option>
            <option value="profesor">Profesor</option>
        </select>
    </div>
    <button class="btn btn-success">Registrarse</button>
</form>

<p class="mt-3">¿Ya tienes cuenta? <a href="index.php?controller=auth&action=login">Inicia sesión</a></p>

<?php require __DIR__ . '/../layouts/footer.php'; ?>