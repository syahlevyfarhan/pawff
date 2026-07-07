<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyBlog</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>" />
</head>

<body>

    <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url() ?>">MyBlog</a>

            <div class="collapse navbar-collapse justify-content-between">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('admin/post') ?>">Blog</a>
                    </li>
                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="<?= base_url('admin/post/new') ?>" class="btn btn-primary mr-3">New Post</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container py-5">
            <h1 class="display-5 fw-bold">Blog > Admin</h1>
        </div>
    </div>

    <!-- 🔥 FORM CREATE -->
    <div class="container">

        <!-- ⚠️ FIX: ACTION HARUS KE ROUTE -->
        <form action="<?= base_url('admin/post/new') ?>" method="post">

            <div class="form-group mb-2">
                <label>Title</label>
                <input type="text" name="title" class="form-control"
                    placeholder="Post title" required>
            </div>

            <!-- 🔥 TAMBAHAN FITUR TANGGAL -->
            <div class="form-group mb-2">
                <label>Tanggal Acara</label>
                <input type="datetime-local" name="tanggal_acara" class="form-control">
            </div>

            <div class="form-group mb-2">
                <label>Content</label>
                <textarea name="content" class="form-control" rows="5"
                    placeholder="Write a great post!"></textarea>
            </div>

            <div class="form-group mt-3">
                <button type="submit" name="status" value="published"
                    class="btn btn-primary">Publish</button>

                <button type="submit" name="status" value="draft"
                    class="btn btn-secondary">Save to Draft</button>
            </div>

        </form>

    </div>

    <div class="container py-4">
        <footer class="pt-3 mt-4 text-muted border-top">
            <div class="container">
                &copy; <?= date('Y') ?>
            </div>
        </footer>
    </div>

    <script src="<?= base_url('js/jquery.min.js') ?>"></script>
    <script src="<?= base_url('js/bootstrap.bundle.min.js') ?>"></script>

</body>
</html>