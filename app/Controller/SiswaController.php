<?php

namespace Kuncoro\FuzzyLogicNilai\Controller;

use Exception;
use Kuncoro\FuzzyLogicNilai\App\View;
use Kuncoro\FuzzyLogicNilai\Service\SiswaService;

class SiswaController extends Controller
{
    private SiswaService $service;

    public function __construct(SiswaService $service)
    {
        $this->service = $service;
    }

    public function index(): void
    {
        $siswas = $this->service->getAll();

        View::render(
            'siswa/index',
            (object) [
                'siswas' => $siswas,
            ],
        );
    }

    public function create(): void
    {
        View::render('siswa/create');
    }

    public function store(): void
    {
        try {
            $this->service->create($_POST['nama'], (int) $_POST['absen'], $_POST['mata_pelajaran'], (int) $_POST['nilai']);

            header('Location: /siswa');

            exit();
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
    }

    public function edit(int $id): void
    {
        $siswa = $this->service->getById($id);

        View::render(
            'siswa/edit',
            (object) [
                'siswa' => $siswa,
            ],
        );
    }

    public function update(int $id): void
    {
        $this->service->update($id, $_POST['nama'], (int) $_POST['absen']);

        header('Location: /siswa/index');

        exit();
    }

    public function delete(int $id): void
    {
        $this->service->delete($id);

        header('Location: /siswa/index');

        exit();
    }
}
