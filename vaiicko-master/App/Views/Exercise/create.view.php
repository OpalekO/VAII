<header class="page-header">
    <div>
        <p class="eyebrow">TRAINING LOG</p>
        <h1>Add exercise</h1>
        <p class="muted">Save an exercise and connect it to a workout.</p>
    </div>
    <a class="button button-secondary" href="<?= htmlspecialchars($link->url('exercise.index')) ?>">Back to exercises</a>
</header>

<section class="panel workout-form-panel">
    <?php if (!empty($error)): ?>
        <p class="stat-caption"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if (empty($workouts)): ?>
        <p class="muted">There are no workouts yet. Create a workout first.</p>
        <a class="button button-primary" href="<?= htmlspecialchars($link->url('home.workout')) ?>">Create workout</a>
    <?php else: ?>
        <form action="<?= htmlspecialchars($link->url('exercise.create')) ?>" method="post">
            <div class="form-grid">
                <label class="form-field">
                    <span>Exercise name</span>
                    <input type="text" name="name" placeholder="e.g. Bench press" required>
                </label>
                <label class="form-field">
                    <span>Workout</span>
                    <select name="workoutId" required>
                        <?php foreach ($workouts as $workout): ?>
                            <option value="<?= (int) $workout->id ?>" <?= (string) ($selectedWorkoutId ?? 0) === (string) $workout->id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($workout->name ?? '') ?> — <?= htmlspecialchars($workout->date ?? '') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="form-field">
                    <span>Sets</span>
                    <input type="number" name="setCount" min="1" value="3" required>
                </label>
                <label class="form-field">
                    <span>Reps per set</span>
                    <input type="number" name="reps" min="1" value="10" required>
                </label>
                <label class="form-field">
                    <span>Weight (kg)</span>
                    <input type="number" name="weight" min="0" step="0.25" value="0" required>
                </label>
            </div>
            <div class="form-actions">
                <a class="button button-secondary" href="<?= htmlspecialchars($link->url('exercise.index')) ?>">Cancel</a>
                <button class="button button-primary" type="submit">Save exercise</button>
            </div>
        </form>
    <?php endif; ?>
</section>
