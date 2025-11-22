<?php
/** @var \Laravel\Lumen\Routing\Router $router */

$router->get('/', function () {
    return "Lumen API berjalan 🚀";
});

$router->get('/lingkaran', function () {
    return view('lingkaran'); 
});

$router->post('/api/lingkaran', function (\Illuminate\Http\Request $request) use ($router) {

    $this->validate($request, [
        'jari' => 'required|numeric'
    ]);

    $r = $request->jari;
    $luas = 3.14 * $r * $r;

    return response()->json([
        'luas' => $luas   // <-- lebih aman tanpa spasi
    ]);
});


