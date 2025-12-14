<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Login::index');

// Menampilkan form login
$routes->get('/login', 'Login::index');

// Memproses data login 
$routes->post('/login', 'Login::attemptLogin'); 

// Rute untuk logout 
$routes->get('/logout', 'Login::logout');

// Dashboard setelah login (Router Utama)
// Tetap pakai 'auth' karena semua role boleh masuk ke sini
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);

// --- GRUP RUTE ADMIN ---
// --- PERBAIKAN: Ganti 'auth' menjadi 'admin' ---
$routes->group('admin', ['filter' => 'admin'], static function ($routes) {

    // Rute: /admin/dashboard
    $routes->get('dashboard', 'Admin\\Dashboard::index');

    // --- Rute CRUD Mahasiswa ---
    $routes->get('mahasiswa', 'Admin\\MahasiswaController::index'); 
    $routes->get('mahasiswa/create', 'Admin\\MahasiswaController::create');
    $routes->post('mahasiswa/save', 'Admin\\MahasiswaController::save');
    $routes->get('mahasiswa/edit/(:segment)', 'Admin\\MahasiswaController::edit/$1');
    $routes->post('mahasiswa/update/(:segment)', 'Admin\\MahasiswaController::update/$1');
    $routes->get('mahasiswa/delete/(:segment)', 'Admin\\MahasiswaController::delete/$1');

    // --- Rute CRUD Dosen ---
    $routes->get('dosen', 'Admin\\DosenController::index');
    $routes->get('dosen/create', 'Admin\\DosenController::create');
    $routes->post('dosen/save', 'Admin\\DosenController::save');
    $routes->get('dosen/edit/(:segment)', 'Admin\\DosenController::edit/$1');
    $routes->post('dosen/update/(:segment)', 'Admin\\DosenController::update/$1');
    $routes->get('dosen/delete/(:segment)', 'Admin\\DosenController::delete/$1');

    // --- Rute CRUD Ruangan ---
    $routes->get('ruangan', 'Admin\\RuanganController::index');
    $routes->get('ruangan/create', 'Admin\\RuanganController::create');
    $routes->post('ruangan/save', 'Admin\\RuanganController::save');
    $routes->get('ruangan/edit/(:segment)', 'Admin\\RuanganController::edit/$1');
    $routes->post('ruangan/update/(:segment)', 'Admin\\RuanganController::update/$1');
    $routes->get('ruangan/delete/(:segment)', 'Admin\\RuanganController::delete/$1');
    
    // --- Rute CRUD Mata Kuliah (BARU) ---
    $routes->get('matakuliah', 'Admin\\MataKuliahController::index');
    $routes->get('matakuliah/create', 'Admin\\MataKuliahController::create');
    $routes->post('matakuliah/save', 'Admin\\MataKuliahController::save');
    $routes->get('matakuliah/edit/(:segment)', 'Admin\\MataKuliahController::edit/$1');
    $routes->post('matakuliah/update/(:segment)', 'Admin\\MataKuliahController::update/$1');
    $routes->get('matakuliah/delete/(:segment)', 'Admin\\MataKuliahController::delete/$1');

    // --- Rute CRUD Jadwal ---
    $routes->get('jadwal', 'Admin\\JadwalController::index'); 
    $routes->get('jadwal/create', 'Admin\\JadwalController::create');
    $routes->post('jadwal/save', 'Admin\\JadwalController::save');
    $routes->get('jadwal/edit/(:segment)', 'Admin\\JadwalController::edit/$1');
    $routes->post('jadwal/update/(:segment)', 'Admin\\JadwalController::update/$1');
    $routes->get('jadwal/delete/(:segment)', 'Admin\\JadwalController::delete/$1');
    
    // --- Rute CRUD User ---
    $routes->get('user', 'Admin\\UserController::index');
    $routes->get('user/create', 'Admin\\UserController::create');
    $routes->post('user/save', 'Admin\\UserController::save');
    $routes->get('user/edit/(:segment)', 'Admin\\UserController::edit/$1');
    $routes->post('user/update/(:segment)', 'Admin\\UserController::update/$1');
    $routes->get('user/delete/(:segment)', 'Admin\\UserController::delete/$1');
});

// --- GRUP RUTE MAHASISWA ---
// --- PERBAIKAN: Ganti 'auth' menjadi 'mahasiswa' ---
$routes->group('mahasiswa', ['filter' => 'mahasiswa'], static function ($routes) {
    
    // Rute: /mahasiswa/dashboard
    $routes->get('dashboard', 'Mahasiswa\\DashboardController::index');
    
    // --- Rute KRS (Kartu Rencana Studi) ---
    $routes->get('krs', 'Mahasiswa\\KrsController::index');
    $routes->get('krs/ambil/(:segment)', 'Mahasiswa\\KrsController::ambil/$1');

    // --- Rute KHS (Kartu Hasil Studi) ---
    $routes->get('khs', 'Mahasiswa\\KhsController::index');
});

// --- GRUP RUTE DOSEN ---
// --- PERBAIKAN: Ganti 'auth' menjadi 'dosen' ---
$routes->group('dosen', ['filter' => 'dosen'], static function ($routes) {
    
    // Rute: /dosen/dashboard
    $routes->get('dashboard', 'Dosen\\DashboardController::index');

    // --- Rute Jadwal & Nilai ---
    $routes->get('jadwal', 'Dosen\\JadwalController::index');
    $routes->get('nilai/kelas/(:segment)', 'Dosen\\NilaiController::index/$1');
    $routes->post('nilai/save', 'Dosen\\NilaiController::save');
});