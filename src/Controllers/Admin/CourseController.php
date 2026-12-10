<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Auth;
use App\Database;
use App\Upload;

final class CourseController
{
    public function index(): void
    {
        Auth::require();
        $courses = Database::all('SELECT * FROM courses ORDER BY id DESC');

        view('admin/courses/index', [
            'pageTitle' => 'Cursos',
            'courses' => $courses,
        ], 'admin');
    }

    public function create(): void
    {
        Auth::require();
        view('admin/courses/form', [
            'pageTitle' => 'Nuevo curso',
            'course' => null,
            'action' => '/admin/courses',
        ], 'admin');
    }

    public function store(): void
    {
        Auth::require();
        csrf_verify();

        $title = trim((string) ($_POST['title'] ?? ''));
        if ($title === '') {
            flash('error', 'El título del curso es obligatorio.');
            redirect('/admin/courses/create');
        }

        try {
            $image = Upload::store('image', 'courses', 'image');
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('/admin/courses/create');
        }

        Database::execute(
            'INSERT INTO courses (title, price, description, image, active) VALUES (:title, :price, :description, :image, :active)',
            [
                'title' => $title,
                'price' => $this->price($_POST['price'] ?? ''),
                'description' => trim((string) ($_POST['description'] ?? '')),
                'image' => $image,
                'active' => isset($_POST['active']) ? 1 : 0,
            ]
        );

        flash('success', 'Curso creado correctamente.');
        redirect('/admin/courses');
    }

    public function edit(string $id): void
    {
        Auth::require();
        $course = Database::first('SELECT * FROM courses WHERE id = :id', ['id' => (int) $id]);
        if ($course === null) {
            flash('error', 'Curso no encontrado.');
            redirect('/admin/courses');
        }

        view('admin/courses/form', [
            'pageTitle' => 'Editar curso',
            'course' => $course,
            'action' => '/admin/courses/' . (int) $id,
        ], 'admin');
    }

    public function update(string $id): void
    {
        Auth::require();
        csrf_verify();

        $course = Database::first('SELECT * FROM courses WHERE id = :id', ['id' => (int) $id]);
        if ($course === null) {
            flash('error', 'Curso no encontrado.');
            redirect('/admin/courses');
        }

        $title = trim((string) ($_POST['title'] ?? ''));
        if ($title === '') {
            flash('error', 'El título del curso es obligatorio.');
            redirect('/admin/courses/' . (int) $id . '/edit');
        }

        try {
            $image = Upload::store('image', 'courses', 'image') ?? $course['image'];
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('/admin/courses/' . (int) $id . '/edit');
        }

        if ($image !== $course['image'] && $course['image']) {
            Upload::delete($course['image']);
        }

        Database::execute(
            'UPDATE courses SET title = :title, price = :price, description = :description, image = :image, active = :active WHERE id = :id',
            [
                'title' => $title,
                'price' => $this->price($_POST['price'] ?? ''),
                'description' => trim((string) ($_POST['description'] ?? '')),
                'image' => $image,
                'active' => isset($_POST['active']) ? 1 : 0,
                'id' => (int) $id,
            ]
        );

        flash('success', 'Curso actualizado correctamente.');
        redirect('/admin/courses');
    }

    public function destroy(string $id): void
    {
        Auth::require();
        csrf_verify();

        $course = Database::first('SELECT * FROM courses WHERE id = :id', ['id' => (int) $id]);
        if ($course !== null) {
            Upload::delete($course['image']);
            Database::execute('DELETE FROM courses WHERE id = :id', ['id' => (int) $id]);
            flash('success', 'Curso eliminado.');
        }

        redirect('/admin/courses');
    }

    private function price(mixed $value): ?float
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        $clean = preg_replace('/[^0-9.,]/', '', $value) ?? '';
        $clean = str_replace(',', '.', $clean);
        $number = (float) $clean;
        return $number > 0 ? $number : null;
    }
}
