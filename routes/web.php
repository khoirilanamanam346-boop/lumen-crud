<?php
/** @var \Laravel\Lumen\Routing\Router $router */

$router->group(['middleware' => App\Http\Middleware\WebAuth::class], function () use ($router) {
    $router->get('login', 'AuthController@form');
    $router->post('login', 'AuthController@login');
    $router->post('logout', 'AuthController@logout');

    $router->get('/', 'EmployeeController@index');
    $router->get('employees/create', 'EmployeeController@create');
    $router->post('employees', 'EmployeeController@store');
    $router->get('employees/{id:[0-9]+}', 'EmployeeController@show');
    $router->get('employees/{id:[0-9]+}/edit', 'EmployeeController@edit');
    $router->post('employees/{id:[0-9]+}/update', 'EmployeeController@update');
    $router->post('employees/{id:[0-9]+}/delete', 'EmployeeController@destroy');
});
