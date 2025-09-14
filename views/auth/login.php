<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Iniciar sesión</h2>

<?php if(!empty($error)): ?> 
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method = "post" action="index.php?controller=auth&action=loginPost">
    <div class="mb-3">
        <label> Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Contraseña</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Iniciar sesión</button>
</form>

<p class="mt-3">¿No tienes cuenta? <a href="index.php?controller=auth&action=register">Regístrate</a></p>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
<?php
$hash = '$2y$10$OEwSHMRMKT77lWaB2wJYq.4UZKL.YeDNMZwo5r/mGvLD6o4vkAoz2';
var_dump(password_verify('123456', $hash));

