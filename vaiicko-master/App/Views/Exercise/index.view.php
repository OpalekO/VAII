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

<section class="panel workout-tools" data-workout-manager>
    <div class="panel-heading">
        <div>
            <h2>Workout explorer</h2>
            <p class="muted">Search, filter and sort exercises. Track completed sets for this browser session.</p>
        </div>
    </div>
    <div class="workout-filters">
        <label class="form-field">
            <span>Search exercise</span>
            <input type="search" id="exercise-search" placeholder="e.g. Bench press" autocomplete="off">
        </label>
        <label class="form-field">
            <span>Workout</span>
            <select id="workout-filter">
                <option value="all">All workouts</option>
                <?php foreach ($workouts as $filterWorkout): ?>
                    <option value="<?= (int) $filterWorkout->id ?>"><?= htmlspecialchars($filterWorkout->name ?? '') ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="form-field">
            <span>Sort by</span>
            <select id="exercise-sort">
                <option value="default">Original order</option>
                <option value="name">Name (A–Z)</option>
                <option value="weight-desc">Weight (highest)</option>
                <option value="volume-desc">Training volume (highest)</option>
            </select>
        </label>
    </div>
    <div class="stats-grid interactive-stats">
        <article class="stat-card">
            <p class="stat-label">Visible exercises</p>
            <p class="stat-value" id="visible-exercises">0</p>
        </article>
        <article class="stat-card">
            <p class="stat-label">Planned volume</p>
            <p class="stat-value"><span id="planned-volume">0</span> <span class="stat-unit">kg</span></p>
        </article>
        <article class="stat-card">
            <p class="stat-label">Sets completed</p>
            <p class="stat-value"><span id="completed-sets">0</span> <span class="stat-unit">/ <span id="total-sets">0</span></span></p>
        </article>
    </div>
    <div class="progress-track" aria-label="Workout completion">
        <div class="progress-fill" id="set-progress-fill"></div>
    </div>
    <p class="muted progress-label" id="set-progress-label">0% of sets completed</p>
    <button class="button button-secondary" type="button" id="reset-set-progress">Reset completed sets</button>
</section>

<?php if (empty($workouts)): ?>
    <section class="panel">
        <h2>You need a workout first</h2>
        <p class="muted">Create a workout before adding exercises. Every exercise must belong to a workout.</p>
        <a class="button button-primary" href="<?= htmlspecialchars($link->url('home.workout')) ?>">Create a workout</a>
    </section>
<?php else: ?>
    <?php foreach ($workouts as $workout): ?>
        <section class="panel workout-section" data-workout-section data-workout-id="<?= (int) $workout->id ?>">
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
                                <th>Set progress</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($relatedExercises as $exercise): ?>
                                <tr data-exercise-row
                                    data-name="<?= htmlspecialchars($exercise->name ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    data-workout-id="<?= (int) $workout->id ?>"
                                    data-sets="<?= max(0, (int) ($exercise->setCount ?? 0)) ?>"
                                    data-reps="<?= max(0, (int) ($exercise->reps ?? 0)) ?>"
                                    data-weight="<?= max(0, (float) ($exercise->weight ?? 0)) ?>">
                                    <td><?= htmlspecialchars($exercise->name ?? '') ?></td>
                                    <td><?= htmlspecialchars((string) ($exercise->setCount ?? '')) ?></td>
                                    <td><?= htmlspecialchars((string) ($exercise->reps ?? '')) ?></td>
                                    <td><?= htmlspecialchars(number_format((float) ($exercise->weight ?? 0), 2, '.', '')) ?></td>
                                    <td><div class="set-progress-controls" data-set-progress></div></td>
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
