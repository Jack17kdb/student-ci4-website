<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2>Student Details</h2>

<ul class="list-group">
    <li class="list-group-item"><strong>Name:</strong> <?= esc($student['name']) ?></li>
    <li class="list-group-item"><strong>Email:</strong> <?= esc($student['email']) ?></li>
    <li class="list-group-item"><strong>Course:</strong> <?= esc($student['course']) ?></li>
</ul>

<a href="/students" class="btn btn-secondary mt-3">Back</a>

<?= $this->endSection() ?>
