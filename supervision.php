<?php
require('./utils/db.php');
require('./utils/utils.php');
require('./utils/functions.php');

try {
	$SQL_COUNT_BACHELOR_STUDENTS = "SELECT COUNT(DISTINCT person_id) AS nb_bachelors FROM supervision WHERE level LIKE '%Bachelor%';"; // count the distinct number of people
	$nb_bachelors = $conn->query($SQL_COUNT_BACHELOR_STUDENTS);
	$nb_bachelor = $nb_bachelors->fetch_assoc(); // fetch the first (and only) row with the count

	$SQL_COUNT_MASTER_STUDENTS = "SELECT COUNT(DISTINCT person_id) AS nb_masters FROM supervision WHERE level LIKE '%Master%' OR level LIKE '%Engineer%';"; // count the distinct number of people
	$nb_masters = $conn->query($SQL_COUNT_MASTER_STUDENTS);
	$nb_master = $nb_masters->fetch_assoc(); // fetch the first (and only) row with the count

	$SQL_COUNT_PHD_STUDENTS = "SELECT COUNT(DISTINCT person_id) AS nb_phds FROM supervision WHERE level LIKE '%PhD%';"; // count the distinct number of people
	$nb_phds = $conn->query($SQL_COUNT_PHD_STUDENTS);
	$nb_phd = $nb_phds->fetch_assoc(); // fetch the first (and only) row with the count
} catch (Exception $e) {
	var_dump($e);
}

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
				<h1 class="section-title">Summary</h1>
				I supervise student projects and theses in the areas of heterogeneous data management, data integration, data exploration and their applications, notably sustainable cities. So far, I had the pleasure to co-supervise <b><?= $nb_phd["nb_phds"]; ?> PhD</b> student<?= $nb_phd["nb_phds"] > 1 ? "s" : ""; ?>, <b><?= $nb_bachelor["nb_bachelors"]; ?> Bachelor</b> and <b><?= $nb_master["nb_masters"]; ?> Master/Engineer</b> students.<br/><br/>

				<div class="alert alert-info" role="alert">
				I'm always happy to hear from motivated students, so <b>feel free to reach out!</b><br/>
				<b>Research areas for supervising you</b>: heterogeneous data management, data integration, data exploration, data lakes and lakehouses.
				</div>
				<div class="alert alert-success" role="alert">
				<b>Academic research is about the journey, not only the outcome</b>: I encourage students —and everyone else— to value authentic, human-written, imperfect work, rather than relying on AI-generated content that may appear polished but lack a human touch.
				</div>

				<h1 class="section-title">Student supervision</h1>
				<b>Legend:</b> <i class="fa-solid fa-file-pdf"></i> PDF supervision report, <i class="fa-solid fa-file-powerpoint"></i> PDF defense slides

				<!-- PhD -->
				<h2 class="subsection-title">PhD students</h2>
				<?php $items = get_phd_students($conn); ?>
				<?php include("./items/supervision-table.php"); ?>

				<!-- Engineer -->
				<h2 class="subsection-title">Team engineers</h2>
				<?php $items = get_team_engineers($conn); ?>
				<?php include("./items/supervision-table.php"); ?>

				<!-- Engineer -->
				<h2 class="subsection-title">Engineer students</h2>
				<?php $items = get_engineer_students($conn); ?>
				<?php include("./items/supervision-table.php"); ?>

				<!-- Master -->
				<h2 class="subsection-title">Master students</h2>
				<?php $items = get_master_students($conn); ?>
				<?php include("./items/supervision-table.php"); ?>

				<!-- Bachelor -->
				<h2 class="subsection-title">Bachelor students</h2>
				<?php $items = get_bachelor_students($conn); ?>
				<?php include("./items/supervision-table.php"); ?>
			</main>
			<?php include('footer.php'); ?>
		</div>
	</div>
</body>
</html>