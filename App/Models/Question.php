<?php

namespace App\Models;

use Framework\Core\Model;

class Question extends Model
{
    protected static ?string $tableName = "questions";
    protected static ?string $primaryKey = "question_id";

    protected ?int $question_id = null;
    protected ?int $quiz_id = null;
    protected ?string $question_text = null;
    protected ?string $answer_a = null;
    protected ?string $answer_b = null;
    protected ?string $answer_c = null;
    protected ?string $answer_d = null;
    protected ?string $correct_answer = null;

    public function getQuestionId(): ?int
    {
        return $this->question_id;
    }

    public function getQuizId(): ?int
    {
        return $this->quiz_id;
    }

    public function getQuestionText(): ?string
    {
        return $this->question_text;
    }

    public function getAnswerA(): ?string
    {
        return $this->answer_a;
    }

    public function getAnswerB(): ?string
    {
        return $this->answer_b;
    }

    public function getAnswerC(): ?string
    {
        return $this->answer_c;
    }

    public function getAnswerD(): ?string
    {
        return $this->answer_d;
    }

    public function getCorrectAnswer(): ?string
    {
        return $this->correct_answer;
    }
}