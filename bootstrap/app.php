<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Kuncoro\FuzzyLogicNilai\App\Router;
use Kuncoro\FuzzyLogicNilai\Config\Database;
use Kuncoro\FuzzyLogicNilai\Repository\SiswaRepository;
use Kuncoro\FuzzyLogicNilai\Repository\NilaiRepository;
use Kuncoro\FuzzyLogicNilai\Repository\HasilRepository;
use Kuncoro\FuzzyLogicNilai\Service\SiswaService;
use Kuncoro\FuzzyLogicNilai\Service\FuzzyService;
use Kuncoro\FuzzyLogicNilai\Controller\SiswaController;
use Kuncoro\FuzzyLogicNilai\Controller\HasilController;

/**
 * DATABASE CONNECTION
 */
$pdo = Database::getConnection();

/**
 * REPOSITORY
 */
$siswaRepository = new SiswaRepository($pdo);
$nilaiRepository = new NilaiRepository($pdo);
$hasilRepository = new HasilRepository($pdo);

/**
 * SERVICE
 */
$siswaService = new SiswaService($siswaRepository, $nilaiRepository);
$fuzzyService = new FuzzyService($siswaRepository, $nilaiRepository, $hasilRepository);

/**
 * CONTROLLER
 */
$siswaController = new SiswaController($siswaService);
$hasilController = new HasilController($fuzzyService);

/**
 * ROUTES
 */
// halaman list siswa
Router::add('GET', '/siswa', $siswaController, 'index');
// halaman form tambah siswa
Router::add('GET', '/siswa/create', $siswaController, 'create');
// proses simpan siswa
Router::add('POST', '/siswa/store', $siswaController, 'store');
// halaman edit siswa
Router::add('GET', '/siswa/edit/([0-9]+)', $siswaController, 'edit');
// proses update siswa
Router::add('POST', '/siswa/update/([0-9]+)', $siswaController, 'update');
// proses delete siswa
Router::add('POST', '/siswa/delete/([0-9]+)', $siswaController, 'delete');

// halaman hasil fuzzy
Router::add('GET', '/hasil', $hasilController, 'index');

/**
 * RUN ROUTER
 */
Router::run();