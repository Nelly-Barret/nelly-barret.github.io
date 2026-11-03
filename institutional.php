<?php
require('db.php');
require('utils.php');
require('functions.php');

?>

<!DOCTYPE html>

<html lang="fr">
<?php include 'head.php'; ?>
    
<body>
	<?php include 'navbar.php'; ?>
    
	<main class="main-content">
    <section class="anchor light">
		<h1 class="section-title page-nav-section">Institutional responsabilities</h1>
		<?php $items = get_institutional_responsabilities($conn, true); ?>
		<?php include("institutional-table.php"); ?>
    </section>
	</main>
	<?php include('footer.php'); ?>
</body>
</html>
