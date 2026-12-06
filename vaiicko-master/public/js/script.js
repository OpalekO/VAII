/**
 * HealthMate interactive exercise manager.
 * Filtering, sorting, volume calculations and set progress are performed with the DOM.
 */
class WorkoutManager {
    constructor(root) {
        this.root = root;
        this.search = root.querySelector("#exercise-search");
        this.workoutFilter = root.querySelector("#workout-filter");
        this.sortSelect = root.querySelector("#exercise-sort");
        this.rows = Array.from(document.querySelectorAll("[data-exercise-row]"));
        this.rows.forEach((row, index) => { row.dataset.originalOrder = String(index); });
        this.sections = Array.from(document.querySelectorAll("[data-workout-section]"));
        this.visibleCount = root.querySelector("#visible-exercises");
        this.volumeValue = root.querySelector("#planned-volume");
        this.completedValue = root.querySelector("#completed-sets");
        this.totalValue = root.querySelector("#total-sets");
        this.progressFill = root.querySelector("#set-progress-fill");
        this.progressLabel = root.querySelector("#set-progress-label");
        this.resetButton = root.querySelector("#reset-set-progress");

        this.createSetControls();
        this.bindEvents();
        this.update();
    }

    createSetControls() {
        this.rows.forEach((row) => {
            const container = row.querySelector("[data-set-progress]");
            const setCount = Number(row.dataset.sets) || 0;
            container.replaceChildren();

            for (let index = 0; index < setCount; index += 1) {
                const label = document.createElement("label");
                label.className = "set-checkbox";
                label.title = `Set ${index + 1} completed`;

                const checkbox = document.createElement("input");
                checkbox.type = "checkbox";
                checkbox.className = "set-complete";
                checkbox.setAttribute("aria-label", `Set ${index + 1} completed`);

                const number = document.createElement("span");
                number.textContent = String(index + 1);
                label.append(checkbox, number);
                container.append(label);
            }
        });
    }

    bindEvents() {
        this.search.addEventListener("input", () => this.update());
        this.workoutFilter.addEventListener("change", () => this.update());
        this.sortSelect.addEventListener("change", () => this.update());

        this.rows.forEach((row) => {
            row.addEventListener("change", (event) => {
                if (event.target.matches(".set-complete")) {
                    this.updateProgress();
                }
            });
        });

        this.resetButton.addEventListener("click", () => {
            this.rows.forEach((row) => {
                row.querySelectorAll(".set-complete").forEach((checkbox) => {
                    checkbox.checked = false;
                });
            });
            this.updateProgress();
        });
    }

    update() {
        const phrase = this.search.value.trim().toLocaleLowerCase();
        const selectedWorkout = this.workoutFilter.value;
        const visibleRows = [];

        this.rows.forEach((row) => {
            const matchesName = row.dataset.name.toLocaleLowerCase().includes(phrase);
            const matchesWorkout = selectedWorkout === "all" ||
                row.dataset.workoutId === selectedWorkout;
            const visible = matchesName && matchesWorkout;

            row.hidden = !visible;
            if (visible) visibleRows.push(row);
        });

        this.sortRows(visibleRows);
        this.sections.forEach((section) => {
            const hasVisibleRows = Array.from(
                section.querySelectorAll("[data-exercise-row]")
            ).some((row) => !row.hidden);
            const isChosenWorkout = selectedWorkout === "all" ||
                section.dataset.workoutId === selectedWorkout;
            section.hidden = !isChosenWorkout || (!hasVisibleRows && phrase !== "");
        });

        this.visibleCount.textContent = String(visibleRows.length);
        const volume = visibleRows.reduce((total, row) => {
            return total + this.getExerciseVolume(row);
        }, 0);
        this.volumeValue.textContent = this.formatNumber(volume);
        this.updateProgress();
    }

    sortRows(rows) {
        const mode = this.sortSelect.value;
        if (mode === "default") {
            rows.sort((first, second) =>
                Number(first.dataset.originalOrder) - Number(second.dataset.originalOrder)
            );
        } else {
            rows.sort((first, second) => {
            if (mode === "name") {
                return first.dataset.name.localeCompare(second.dataset.name);
            }
            if (mode === "weight-desc") {
                return Number(second.dataset.weight) - Number(first.dataset.weight);
            }
            if (mode === "volume-desc") {
                return this.getExerciseVolume(second) - this.getExerciseVolume(first);
            }
            return 0;
            });
        }

        rows.forEach((row) => row.parentElement.appendChild(row));
    }

    getExerciseVolume(row) {
        const sets = Number(row.dataset.sets) || 0;
        const reps = Number(row.dataset.reps) || 0;
        const weight = Number(row.dataset.weight) || 0;
        return sets * reps * weight;
    }

    updateProgress() {
        const checkboxes = this.rows.flatMap((row) =>
            Array.from(row.querySelectorAll(".set-complete"))
        );
        const completed = checkboxes.filter((checkbox) => checkbox.checked).length;
        const total = checkboxes.length;
        const percentage = total === 0 ? 0 : Math.round((completed / total) * 100);

        this.completedValue.textContent = String(completed);
        this.totalValue.textContent = String(total);
        this.progressFill.style.width = `${percentage}%`;
        this.progressLabel.textContent = `${percentage}% of sets completed`;
        this.progressFill.setAttribute("aria-valuenow", String(percentage));
    }

    formatNumber(value) {
        return new Intl.NumberFormat(undefined, {
            maximumFractionDigits: 1
        }).format(value);
    }
}

document.addEventListener("DOMContentLoaded", () => {
    const manager = document.querySelector("[data-workout-manager]");
    if (manager) new WorkoutManager(manager);
});
