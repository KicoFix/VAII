<?php

namespace App\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class AdminController
 *
 * This controller manages admin-related actions within the application.It extends the base controller functionality
 * provided by BaseController.
 *
 * @package App\Controllers
 */
class AdminController extends BaseController
{
    /**
     * Authorizes actions in this controller.
     *
     * This method checks if the user is logged in, allowing or denying access to specific actions based
     * on the authentication state.
     *
     * @param string $action The name of the action to authorize.
     * @return bool Returns true if the user is logged in; false otherwise.
     */
    public function authorize(Request $request, string $action): bool
    {
        if (!$this->user->isLoggedIn()) {
            return false;
        }

        $identity = $this->user->getIdentity();
        if (!$identity instanceof \App\Models\User) {
            return false;
        }

        if (!$identity->isAdmin()) {
            header('Location: ' . $this->url('home.index'));
            exit;
        }
        return true;
    }

    /**
     * Displays the index page of the admin panel.
     *
     * This action requires authorization. It returns an HTML response for the admin dashboard or main page.
     *
     * @return Response Returns a response object containing the rendered HTML.
     */
    public function index(Request $request): Response
    {
        $quizzes = Quiz::getAll();
        $questions = Question::getAll();

        $selectedQuizId = (int) $request->value('quiz_id');

        if ($selectedQuizId > 0) {
            $questions = array_filter($questions, function ($question) use ($selectedQuizId) {
                return $question->getQuizId() === $selectedQuizId;
            });
        }

        return $this->html([
            "quizzes" => $quizzes,
            "questions" => $questions,
            "selectedQuizId" => $selectedQuizId
        ]);
    }

    //toto je pre quizy
    public function createquiz(Request $request): Response
    {
        $error = null;
        $success = null;

        if ($request->isPost()) {
            $name = trim((string) $request->post('quiz_name'));
            $description = trim((string) $request->post('quiz_description'));
            $image = trim((string) $request->post('quiz_img'));

            if ($name === '' || $description === '' || $image === '') {
                $error = "Vyplň názov, popis aj obrázok kvízu.";
            } else {
                $quiz = new Quiz();
                $quiz->setFromRequest($request, [
                    "quiz_name",
                    "quiz_description",
                    "quiz_img"
                ]);

                $quiz->save();

                $success = "Kvíz bol úspešne uložený.";
            }
        }

        return $this->html([
            "error" => $error,
            "success" => $success
        ]);
    }

    public function editquiz(Request $request): Response
    {
        $id = (int) $request->value('id');

        $quiz = Quiz::getOne($id);

        if ($quiz === null) {
            return $this->html();
        }

        $error = null;

        if ($request->isPost()) {
            $name = trim((string) $request->post('quiz_name'));
            $description = trim((string) $request->post('quiz_description'));
            $image = trim((string) $request->post('quiz_img'));

            if ($name === '' || $description === '' || $image === '') {
                $error = "Vyplň názov, popis aj obrazok kvízu.";
            } else {
                $quiz->setFromRequest($request, [
                    "quiz_name",
                    "quiz_description",
                    "quiz_img"
                ]);

                $quiz->save();

                return $this->html([
                    "quiz" => $quiz,
                    "error" => null,
                    "success" => "Kvíz bol úspešne upravený."
                ]);
            }
        }

        return $this->html([
            "quiz" => $quiz,
            "error" => $error
        ]);
    }

    public function deletequiz(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect(
                $this->url('admin.index')
            );
        }

        $id = (int) $request->value('id');

        if ($id <= 0) {
            return $this->redirect(
                $this->url('admin.index')
            );
        }

        $quiz = Quiz::getOne($id);

        if ($quiz !== null) {
            $quiz->delete();
        }

        return $this->redirect(
            $this->url('admin.index')
        );
    }


    //toto je pre questions
    public function createquestion(Request $request): Response
    {
        $quizzes = Quiz::getAll();

        $error = null;
        $success = null;

        if ($request->isPost()) {
            $questionText = trim((string) $request->post('question_text'));

            if ($questionText === '') {
                $error = "Vyplň text otázky.";
            } else {
                $question = new Question();

                $question->setFromRequest($request, [
                    "quiz_id",
                    "question_text",
                    "answer_a",
                    "answer_b",
                    "answer_c",
                    "answer_d",
                    "correct_answer"
                ]);

                $question->save();

                $success = "Otázka bola úspešne pridaná.";
            }
        }

        return $this->html([
            "quizzes" => $quizzes,
            "error" => $error,
            "success" => $success
        ]);
    }

    public function editquestion(Request $request): Response
    {
        $id = (int) $request->value('id');

        $question = Question::getOne($id);
        $quizzes = Quiz::getAll();

        if ($question === null) {
            return $this->redirect($this->url('admin.index'));
        }

        $error = null;

        if ($request->isPost()) {
            $questionText = trim((string) $request->post('question_text'));

            if ($questionText === '') {
                $error = "Vyplň text otázky.";
            } else {
                $question->setFromRequest($request, [
                    "quiz_id",
                    "question_text",
                    "answer_a",
                    "answer_b",
                    "answer_c",
                    "answer_d",
                    "correct_answer"
                ]);

                $question->save();

                return $this->html([
                    "question" => $question,
                    "quizzes" => $quizzes,
                    "error" => null,
                    "success" => "Otázka bola úspešne upravená."
                ]);
            }
        }

        return $this->html([
            "question" => $question,
            "quizzes" => $quizzes,
            "error" => $error
        ]);
    }

    public function deletequestion(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect(
                $this->url('admin.index')
            );
        }

        $id = (int) $request->value('id');

        if ($id <= 0) {
            return $this->redirect(
                $this->url('admin.index')
            );
        }

        $question = Question::getOne($id);

        if ($question !== null) {
            $question->delete();
        }

        return $this->redirect(
            $this->url('admin.index')
        );
    }
}
