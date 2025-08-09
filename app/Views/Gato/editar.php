<h1>Editar gato</h1>
<form action="<?= BASE_URL ?>/gato/actualizar/<?= $gato['id'] ?>" method="POST">
    Nombre: <input name="nombre" value="<?= $gato['nombre'] ?>"><br>
    Email: <input name="email" value="<?= $gato['email'] ?>"><br>
    <button type="submit">Actualizar</button>
</form>
