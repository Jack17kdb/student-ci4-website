<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>


<h2>Edit Student</h2>

<form method="post" action="/students/update/<?= $student['id'] ?>">
    <?= csrf_field() ?>

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control"
               value="<?= old('name') ?? esc($student['name'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control"
               value="<?= old('email') ?? esc($student['email'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
        <label>Course</label>
        <input type="text" name="course" class="form-control"
               value="<?= old('course') ?? esc($student['course'] ?? '') ?>" required>
    </div>

    <button class="btn btn-primary">Update</button>
</form>

<?= $this->endSection() ?>
