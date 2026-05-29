<?php
 

 

if (!isset($router)) {
    die('Router belum diinisialisasi');
}

 

 
$router->get(
    '/',
    'HomeController@index'
);

$router->get(
    '/simulasi',
    'HomeController@simulasi'
);

$router->post(
    '/simulasi/hitung',
    'HomeController@hitungSkor'
);

$router->get(
    '/kredit',
    'HomeController@kredit'
);

$router->get(
    '/insight',
    'HomeController@insight'
);

$router->get(
    '/bantuan',
    'HomeController@bantuan'
);

 

$router->get(
    '/auth/login',
    'AuthController@loginForm'
);

$router->post(
    '/auth/login',
    'AuthController@login'
);

$router->get(
    '/auth/register',
    'AuthController@registerForm'
);

$router->post(
    '/auth/register',
    'AuthController@register'
);

$router->get(
    '/auth/logout',
    'AuthController@logout'
);

 

$router->get(
    '/dashboard',
    'UserController@dashboard'
);

$router->get(
    '/ajukan',
    'ApplicationController@form'
);

$router->post(
    '/ajukan/submit',
    'ApplicationController@submit'
);

$router->get(
    '/riwayat',
    'ApplicationController@riwayat'
);

 
$router->get(
    '/hasil/{id}',
    'ApplicationController@hasil'
);

$router->get(
    '/profil',
    'UserController@profil'
);

$router->get(
    '/insight-saya',
    'ApplicationController@insightSaya'
);

$router->post(
    '/api/simulasi-skor',
    'ApplicationController@apiSimulasiPeningkatan'
);

 

$router->get(
    '/admin',
    'AdminController@dashboard'
);

 
$router->get(
    '/admin/nasabah',
    'AdminController@nasabah'
);

$router->get(
    '/admin/nasabah/{id}',
    'AdminController@detailNasabah'
);

 
$router->get(
    '/admin/kredit',
    'AdminController@kredit'
);

 
$router->get(
    '/admin/data-management',
    'AdminController@aplikasi'
);

$router->post(
    '/admin/aplikasi/update',
    'AdminController@updateStatus'
);

 
$router->get(
    '/admin/credit-scoring',
    'AdminController@model'
);

 
$router->get(
    '/admin/analitik',
    'AdminController@analitik'
);

 
$router->get(
    '/admin/dataset',
    'AdminController@dataset'
);

$router->post(
    '/admin/dataset/import',
    'AdminController@importDataset'
);

 
$router->get(
    '/admin/crm',
    'AdminController@crm'
);

$router->post(
    '/admin/crm/send',
    'AdminController@sendCrm'
);

 
$router->get(
    '/admin/laporan',
    'AdminController@laporan'
);

 
$router->get(
    '/admin/pengguna',
    'AdminController@pengguna'
);

 
$router->get(
    '/admin/pengaturan',
    'AdminController@pengaturan'
);

 
$router->get(
    '/admin/log',
    'AdminController@log'
);

$router->post(
    '/admin/dss-labeling',
    'AdminController@runDssLabeling'
);

 
$router->get(
    '/admin/recommendation',
    'AdminController@insightAi'
);

$router->get(
    '/admin/simulasi',
    'AdminController@simulasi'
);

$router->get(
    '/admin/classification',
    'AdminController@segmentasi'
);

$router->get(
    '/admin/follow-up',
    'AdminController@followUp'
);

$router->get(
    '/admin/approval-monitoring',
    'AdminController@approvalMonitoring'
);

$router->get(
    '/admin/risk-analysis',
    'AdminController@riskAlert'
);

$router->get(
    '/admin/export',
    'AdminController@export'
);

$router->post(
    '/admin/export/download',
    'AdminController@downloadExport'
);

 

$router->get(
    '/api/stats',
    'ApiController@stats'
);

$router->get(
    '/api/chart-data',
    'ApiController@chartData'
);

$router->post(
    '/api/whatif',
    'ApiController@whatIf'
);