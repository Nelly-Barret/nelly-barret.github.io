<?php
require('./utils/db.php');
require('./utils/functions.php');
?>

<!DOCTYPE html>

<html lang="fr">
<?php include 'head.php'; ?>
    
<body>
	<div class="d-flex" style="min-height: 100vh">
		<?php include 'navbar.php'; ?>

		<div class="flex-grow-1">
			<?php include 'header-button.php'; ?>
			<main class="p-4 my-main">
				<h1 class="section-title">Invited talks</h1>
				<?php $items = get_invited_talks($conn); ?>
				<?php include("./items/dissemination-table.php"); ?>

				<h1 class="section-title">Panels</h1>
				<?php $items = get_panels($conn); ?>
				<?php include("./items/dissemination-table.php"); ?>

				<h1 class="section-title">Vulgarization talks</h1>
				<?php $items = get_vulgarization($conn); ?>
				<?php include("./items/dissemination-table.php"); ?>

				<h1 class="section-title">Female empowerment talks</h1>
				<?php $items = get_female_talks($conn); ?>
				<?php include("./items/dissemination-table.php"); ?>
			</main>
			<?php include('footer.php'); ?>
		</div>
	</div>
</body>
</html>