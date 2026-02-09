<?= $this->extend("layouts/main") ?>
<?= $this->section("content") ?>

<div class="d-flex justify-content-between mb-3">
    <h2>Students</h2>
    <a href="/students/create" class="btn btn-primary">Add Student</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($students as $student): ?>
            <tr>
                <td><?= esc($student['id']) ?></td>
                <td><?= esc($student['name']) ?></td>
                <td><?= esc($student['email']) ?></td>
                <td><?= esc($student['course']) ?></td>
                <td>
                    <a href="/students/<?= $student['id'] ?>" class="btn btn-sm btn-info">View</a>
                    <a href="/students/edit/<?= $student['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="/students/delete/<?= $student['id'] ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Delete this student?')">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?= $pager->links() ?>

<?= $this->endSection() ?>
