<?php
require('./utils/db.php');
require('./utils/utils.php');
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
				<h1 class="section-title">Recurring courses</h1>
				<?php $items = get_recurrent_courses($conn); ?>
				<?php include("./items/teaching-table.php"); ?>

				<h1 class="section-title">Guest Lectures</h1>
				<?php $items = get_guest_courses($conn); ?>
				<?php include("./items/teaching-table.php"); ?>

				<h1 class="section-title">Teaching service</h1>
				<?php $items = get_teaching_service($conn); ?>
				<?php include("./items/teaching-table.php"); ?>
			</main>
			<?php include('footer.php'); ?>
		</div>
	</div>
</body>
</html>