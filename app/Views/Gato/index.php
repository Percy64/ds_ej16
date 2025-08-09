<h1>gatos</h1>
<a href="<?= BASE_URL ?>/gato/crear">Agregar nueva</a>
<ul>
<?php foreach ($gatos as $p): ?>
    <li>
        <?= $p['nombre'] ?> (<?= $p['email'] ?>) - 
        <a href="<?= BASE_URL ?>/gato/editar/<?= $p['id'] ?>">Editar</a> | 
        <a href="<?= BASE_URL ?>/gato/eliminar/<?= $p['id'] ?>">Eliminar</a>
    </li>
<?php endforeach; ?>
</ul>
