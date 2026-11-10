<!DOCTYPE html>

<html lang="fr">
<?php include 'head.php'; ?>
    
<body>
	<div class="d-flex" style="min-height: 100vh">
		<?php include 'navbar.php'; ?>

		<div class="flex-grow-1">
			<?php include 'header-button.php'; ?>
			<main class="p-4 my-main">
				<h1 class="section-title">Beyond research</h1>
				<p class="personal-intro">Outside of research and teaching, I enjoy spending time with my partner, riding my motorbike, solving puzzles, and discovering the world through cooking recipes.</p>

				<div class="personal-grid">
					<table style="width:100%">
						<tr>
							<td style="width:33%"><b>A new chapter</b></td>
							<td style="width:33%"><b>On the road</b></td>
							<!-- <td style="width:33%"><b>Puzzle time</b></td> -->
						</tr>
						<tr>
							<td style="width:33%"><p>In 2025, I got engaged with my partner.</p></td>
							<td style="width:33%"><p>One of my favourite ways to disconnect from work is riding my motorcycle in the beautiful countryside around Lyon.</p></td>
							<!-- <td style="width:33%"><p>Solving puzzles is also an activity I enjoy, particularly during winters.</p></td> -->
						</tr>
						<tr>
							<td style="width:45%"><img src="./img/pacs.jpg" width="18%" style="border-radius: 15px"></td>
							<td style="width:45%"><img src="./img/moto.jpg" width="30%" style="border-radius: 15px"></td>
							<!-- <td style="width:33%"><img src="./img/puzzle-3.jpeg" width="68%" style="border-radius: 15px"></td> -->
						</tr>
					</table>
				</div>

				<h1 class="section-title">What I'm reading</h1>

				<p>A few books that I particularly enjoyed:</p>

				<div class="book-list">
					<div class="book">
						<div>
							<b>📖 The Confidence Code</b> by Katty Kay &amp; Claire Shipman
							<p class="description">I really liked the extensive scientific and social aspect of the book, showing how our DNA, our environment, the society and ourselves impact the confidence.</p>
						</div>
					</div>

					<div class="book">
						<div>
							<b>📖 Deep Work</b> by Cal Newport
							<p class="description">I appreciated the numerous pratical advices proposed by the authors to install deep work habits in a shallow, distracted modern world.</p>
						</div>
					</div>
				</div>

				<!-- <div class="row">
					<h1 class="section-title">Things I used to do</h1>
					Some former activities I enjoyed doing during my high school and university years:
					<div class="col-sm-12">
						<ul>
							<li>Member of the <a href="https://aml.univ-lyon1.fr/">AML</a> (Computer Science students in Lyon) association during my university years. I also participated to the events they organized: Nuit de l'Info, running to get funds for breast cancer research, and many more!</li>
							<li>Team leader of my group for the <a href="https://www.nuitdelinfo.com/" target="_blank">Nuit de l'Info</a> events, where the goal is to develop, in one night, a software on a given topic.</li>
							<li>Volunteer gymnastics coach for 7 years in my hometown for a group of 22 young gymnasts.</li>
						</ul>
					</div>
				</div> -->
			</main>
			<?php include('footer.php'); ?>
		</div>
	</div>
</body>
</html>