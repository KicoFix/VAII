<?php

namespace App\Models;

use Framework\Core\Model;

class Quiz extends Model
{
    protected static ?string $tableName = "quizzes";
    protected static ?string $primaryKey = "quiz_id";

    protected ?int $quiz_id = null;
    protected ?string $quiz_name = null;
    protected ?string $quiz_description = null;
    protected ?string $quiz_img = null;

    public function getQuizId(): ?int
    {
        return $this->quiz_id;
    }

    public function getQuizName(): ?string
    {
        return $this->quiz_name;
    }

    public function getQuizDescription(): ?string
    {
        return $this->quiz_description;
    }

    public function getQuizImg(): ?string
    {
        return $this->quiz_img;
    }
}