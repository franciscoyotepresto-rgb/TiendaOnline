<?php
require_once '../config.php';
requireCliente();
?>
<?php include 'header_cliente.php'; ?>

<section class="hero">

<h2>Bienvenido, <?php echo $_SESSION['user_nombre']; ?></h2>
<p>Desde este panel puedes gestionar tu perfil y consultar tus pedidos.</p>

<ul>
    <li><a href="perfil.php">Editar mi perfil</a></li>
    <li><a href="pedidos.php">Ver mis pedidos</a></li>
</ul>

</section>

<?php include 'footer_cliente.php'; ?>