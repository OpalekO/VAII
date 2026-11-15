<?php
/** @var \\App\\Models\\Exercise $exercise */
/** @var \\App\\Models\\Workout[] $workouts */
?>
<header class="page-header">
    <div>
        <p class="eyebrow">TRAINING LOG</p>
        <h1>Edit exercise</h1>
        <p class="muted">Update the exercise details or move it to another workout.</p>
    </div>
    <a class="button button-secondary" href="<?= htmlspecialchars($link->url('exercise.index')) ?>">Back to exercises</a>
</header>

<section class="panel workout-form-panel">
    <?php if (!empty($error)): ?>
        <p class="stat-caption"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form action="<?= htmlspecialchars($link->url('exercise.edit', ['id' => (int) $exercise->id])) ?>" method="post">
        <div class="form-grid">
            <label class="form-field">
                <span>Exercise name</span>
                <input type="text" name="name" value="<?= htmlspecialchars($exercise->name ?? '') ?>" required>
            </label>
            <label class="form-field">
                <span>Workout</span>
                <select name="workoutId" required>
                    <?php foreach ($workouts as $workout): ?>
                        <option value="<?= (int) $workout->id ?>" <?= (int) $exercise->workoutId === (int) $workout->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($workout->name ?? '') ?> — <?= htmlspecialchars($workout->date ?? '') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="form-field">
                <span>Sets</span>
                <input type="number" name="setCount" min="1" value="<?= htmlspecialchars((string) ($exercise->setCount ?? 1)) ?>" required>
            </label>
            <label class="form-field">
                <span>Reps per set</span>
                <input type="number" name="reps" min="1" value="<?= htmlspecialchars((string) ($exercise->reps ?? 1)) ?>" required>
            </label>
            <label class="form-field">
                <span>Weight (kg)</span>
                <input type="number" name="weight" min="0" step="0.25" value="<?= htmlspecialchars((string) ($exercise->weight ?? 0)) ?>" required>
            </label>
        </div>
        <div class="form-actions">
            <a class="button button-secondary" href="<?= htmlspecialchars($link->url('exercise.index')) ?>">Cancel</a>
            <button class="button button-primary" type="submit">Save changes</button>
        </div>
    </form>
</section>
