<?php

namespace Kuncoro\FuzzyLogicNilai\Controller;

use Kuncoro\FuzzyLogicNilai\App\View;
use Kuncoro\FuzzyLogicNilai\Service\FuzzyService;

class HasilController extends Controller
{
    private FuzzyService $service;

    public function __construct(FuzzyService $service)
    {
        $this->service = $service;
    }

    public function index(): void
    {
        $this->service->prosesSemuaSiswa();
        $hasil = $this->service->getAll();

        View::render(
            'hasil/index',
            (object) [
                'hasil' => $hasil,
            ],
        );
    }
}
