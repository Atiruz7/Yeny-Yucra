<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Database;

final class CourseController
{
    public function index(): void
    {
        $courses = Database::all('SELECT * FROM courses WHERE active = 1 ORDER BY id DESC');
        view('courses/index', ['courses' => $courses]);
    }

    public function show(string $id): void
    {
        $course = Database::first(
            'SELECT * FROM courses WHERE id = :id AND active = 1',
            ['id' => (int) $id]
        );

        if ($course === null) {
            http_response_code(404);
            view('errors/404', [], 'public');
            return;
        }

        $others = Database::all(
            'SELECT * FROM courses WHERE active = 1 AND id != :id ORDER BY id DESC LIMIT 3',
            ['id' => (int) $id]
        );

        view('courses/show', ['course' => $course, 'others' => $others]);
    }
}
