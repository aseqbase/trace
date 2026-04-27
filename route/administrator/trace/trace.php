<?php
auth(\_::$User->SuperAccess);
$data = $data ?? [];
$routeHandler = function ($data) {
    return \MiMFa\Library\Revise::ToString(\_::$Joint->Trace);
};
(new Router())
    ->Get(function () use ($routeHandler) {
        (\_::$Front->AdminView)($routeHandler, [
            "Image" => "person-walking",
            "Title" => "'Trace' Configurations"
        ]);
    })
    ->Default(fn() => response($routeHandler($data)))
    ->Handle();