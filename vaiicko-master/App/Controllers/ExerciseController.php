<?php

namespace App\Controllers;

use App\Models\Exercise;
use App\Models\Workout;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class ExerciseController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
    }

    public function index(Request $request): Response
    {
        // Load workouts and their related exercises using the Vaííčko ORM relationship API.
        $workouts = Workout::getAll('userId = ?', [$this->user->getIdentity()->getId()], 'date DESC, id DESC');
        $exercisesByWorkout = [];

        foreach ($workouts as $workout) {
            $exercisesByWorkout[$workout->id] = $workout->getAllRelated(Exercise::class, 'workoutId');
        }

        return $this->html([
            'workouts' => $workouts,
            'exercisesByWorkout' => $exercisesByWorkout
        ]);
    }

    public function create(Request $request): Response
    {
        $workouts = Workout::getAll('userId = ?', [$this->user->getIdentity()->getId()], 'date DESC, id DESC');

        if ($request->isPost()) {
            $workoutId = (int) $request->post('workoutId');
            $workout = Workout::getOne($workoutId);

            if ($workout !== null && (int) $workout->userId === $this->user->getIdentity()->getId() && trim((string) $request->post('name')) !== '') {
                $exercise = new Exercise();
                $exercise->setFromRequest($request);
                $exercise->workoutId = $workout->id;
                $exercise->save();

                return $this->redirect($this->url('exercise.index'));
            }

            return $this->html([
                'workouts' => $workouts,
                'selectedWorkoutId' => $workoutId,
                'error' => 'Enter an exercise name and select a valid workout.'
            ], 'create');
        }

        return $this->html([
            'workouts' => $workouts,
            'selectedWorkoutId' => (int) $request->get('workoutId'),
            'error' => null
        ], 'create');
    }

    public function edit(Request $request): Response
    {
        $id = (int) $request->get('id');
        $exercise = Exercise::getOne($id);
        if ($exercise !== null) {
            $parentWorkout = Workout::getOne((int) $exercise->workoutId);
            if ($parentWorkout === null || (int) $parentWorkout->userId !== $this->user->getIdentity()->getId()) {
                $exercise = null;
            }
        }

        if ($exercise === null) {
            return $this->redirect($this->url('exercise.index'));
        }

        $workouts = Workout::getAll('userId = ?', [$this->user->getIdentity()->getId()], 'date DESC, id DESC');

        if ($request->isPost()) {
            $workoutId = (int) $request->post('workoutId');
            $workout = Workout::getOne($workoutId);

            if ($workout !== null && (int) $workout->userId === $this->user->getIdentity()->getId() && trim((string) $request->post('name')) !== '') {
                $exercise->setFromRequest($request);
                $exercise->workoutId = $workout->id;
                $exercise->save();

                return $this->redirect($this->url('exercise.index'));
            }

            return $this->html([
                'exercise' => $exercise,
                'workouts' => $workouts,
                'selectedWorkoutId' => $workoutId,
                'error' => 'Enter an exercise name and select a valid workout.'
            ], 'edit');
        }

        return $this->html([
            'exercise' => $exercise,
            'workouts' => $workouts,
            'selectedWorkoutId' => (int) $request->get('workoutId'),
            'error' => null
        ], 'edit');
    }

    public function delete(Request $request): Response
    {
        if ($request->isPost()) {
            $id = (int) $request->post('id');
            $exercise = Exercise::getOne($id);
            if ($exercise !== null) {
                $parentWorkout = Workout::getOne((int) $exercise->workoutId);
                if ($parentWorkout === null || (int) $parentWorkout->userId !== $this->user->getIdentity()->getId()) {
                    $exercise = null;
                }
            }

            if ($exercise !== null) {
                $exercise->delete();
            }
        }

        return $this->redirect($this->url('exercise.index'));
    }
}
