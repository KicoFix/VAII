<?php

namespace App\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class HomeController
 * Handles actions related to the home page and other public actions.
 *
 * This controller includes actions that are accessible to all users, including a default landing page and a contact
 * page. It provides a mechanism for authorizing actions based on user permissions.
 *
 * @package App\Controllers
 */
class HomeController extends BaseController
{
    /**
     * Authorizes controller actions based on the specified action name.
     *
     * In this implementation, all actions are authorized unconditionally.
     *
     * @param string $action The action name to authorize.
     * @return bool Returns true, allowing all actions.
     */
    public function authorize(Request $request, string $action): bool
    {
        if ($action === 'quiz') {
            return $this->user->isLoggedIn();
        }

        return true;
    }

    /**
     * Displays the default home page.
     *
     * This action serves the main HTML view of the home page.
     *
     * @return Response The response object containing the rendered HTML for the home page.
     */
    public function index(Request $request): Response
    {
        $quizzes = Quiz::getAll();

        return $this->html([
            'quizzes' => $quizzes
        ]);
    }

    /**
     * Displays the quiz page.
     *
     * This action serves the HTML view for the quiz page, which is accessible to all users without any
     * authorization.
     *
     * @return Response The response object containing the rendered HTML for the quiz page.
     */
    public function quiz(Request $request): Response
    {
        $quizId = (int) $request->value('id');

        $quiz = Quiz::getOne($quizId);

        if ($quiz === null) {
            return $this->redirect($this->url('home.index'));
        }

        $questions = Question::getAll(
            'quiz_id = ?',
            [$quizId],
            'Rand()'
        );

        return $this->html([
            'quiz' => $quiz,
            'questions' => $questions
        ]);
    }
}
