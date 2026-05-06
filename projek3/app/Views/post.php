<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>MyBlog</title>

	<link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>" />
</head>

<body>

	<?= $this->include('layouts/navbar'); ?>

	<div class="p-5 mb-4 bg-light rounded-3">
		<div class="container py-5">
			<h1 class="display-5 fw-bold">Blog</h1>
		</div>
	</div>

	<div class="container">
		<div class="row">

			<?php foreach ($posts as $post) : ?>

				<div class="col-md-12 my-2 card">
					<div class="card-body">

						<h5 class="h5">
							<a href="/post/<?= $post['slug'] ?>">
								<?= $post['title'] ?>
							</a>
						</h5>

						<p><?= substr($post['content'], 0, 120) ?>...</p>

						<!-- 🔥 TANGGAL ACARA -->
						<p>
							<strong>📅 Acara:</strong>
							<?php if (!empty($post['tanggal_acara'])) : ?>
								<?= date('d F Y H:i', strtotime($post['tanggal_acara'])) ?>
							<?php else : ?>
								<span class="text-muted">Belum ditentukan</span>
							<?php endif; ?>
						</p>

						<!-- 🕒 WAKTU POST -->
						<p>
							<small class="text-muted">
								Diposting: 
								<?= date('d-m-Y H:i', strtotime($post['created_at'])) ?>
							</small>
						</p>

						<!-- 🔥 BONUS: LABEL HARI INI -->
						<?php
						if (!empty($post['tanggal_acara']) &&
							date('Y-m-d') == date('Y-m-d', strtotime($post['tanggal_acara']))) {
							echo "<span class='badge bg-danger'>🔥 Hari ini</span>";
						}
						?>

					</div>
				</div>

			<?php endforeach ?>

		</div>
	</div>

	<div class="container py-4">
		<footer class="pt-3 mt-4 text-muted border-top">
			<div class="container">
				&copy; <?= date('Y') ?>
			</div>
		</footer>
	</div>

	<script src="<?= base_url('js/jquery.min.js') ?>"></script>
	<script src="<?= base_url('js/bootstrap.min.js') ?>"></script>

</body>
</html>