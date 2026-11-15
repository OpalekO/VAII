<header class="page-header">
    <div>
        <p class="eyebrow">TRAINING LOG</p>
        <h1>Exercises</h1>
        <p class="muted">Manage exercises and the workouts they belong to.</p>
    </div>
    <div class="form-actions">
        <a class="button button-secondary" href="<?= htmlspecialchars($link->url('home.workout')) ?>">Workouts</a>
        <a class="button button-primary" href="<?= htmlspecialchars($link->url('exercise.create')) ?>">Add exercise</a>
    </div>
</header>

<?php if (empty($workouts)): ?>
    <section class="panel">
        <h2>You need a workout first</h2>
        <p class="muted">Create a workout before adding exercises. Every exercise must belong to a workout.</p>
        <a class="button button-primary" href="<?= htmlspecialchars($link->url('home.workout')) ?>">Create a workout</a>
    </section>
<?php else: ?>
    <?php foreach ($workouts as $workout): ?>
        <section class="panel">
            <div class="panel-heading">
                <div>
                    <h2><?= htmlspecialchars($workout->name ?? '') ?></h2>
                    <p class="muted">
                        <?= htmlspecialchars($workout->date ?? '') ?>
                        · <?= htmlspecialchars((string) ($workout->duration ?? '')) ?> minutes
                        · <?= htmlspecialchars($workout->type ?? '') ?>
                    </p>
                </div>
                <span class="pill">Workout #<?= (int) $workout->id ?></span>
            </div>

            <?php $relatedExercises = $exercisesByWorkout[$workout->id] ?? []; ?>
            <?php if (empty($relatedExercises)): ?>
                <p class="muted">No exercises assigned to this workout yet.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="exercise-table">
                        <thead>
                            <tr>
                                <th>Exercise</th>
                                <th>Sets</th>
                                <th>Reps</th>
                                <th>Weight (kg)</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($relatedExercises as $exercise): ?>
                                <tr>
                                    <td><?= htmlspecialchars($exercise->name ?? '') ?></td>
                                    <td><?= htmlspecialchars((string) ($exercise->setCount ?? '')) ?></td>
                                    <td><?= htmlspecialchars((string) ($exercise->reps ?? '')) ?></td>
                                    <td><?= htmlspecialchars(number_format((float) ($exercise->weight ?? 0), 2, '.', '')) ?></td>
                                    <td>
                                        <a class="button button-secondary" href="<?= htmlspecialchars($link->url('exercise.edit', ['id' => (int) $exercise->id])) ?>">Edit</a>
                                        <form action="<?= htmlspecialchars($link->url('exercise.delete')) ?>" method="post" onsubmit="return confirm('Delete this exercise?');">
                                            <input type="hidden" name="id" value="<?= (int) $exercise->id ?>">
                                            <button class="button button-secondary" type="submit">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
            <div class="form-actions">
                <a class="text-link" href="<?= htmlspecialchars($link->url('exercise.create', ['workoutId' => (int) $workout->id])) ?>">Add exercise to this workout</a>
            </div>
        </section>
    <?php endforeach; ?>
<?php endif; ?>
