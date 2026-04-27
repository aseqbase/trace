<?php
use MiMFa\Library\Convert;
use MiMFa\Library\Struct;
use MiMFa\Module\Table;
auth(\_::$Joint->Shop->SellingAccess);
$data = $data??[];
$routeHandler = function ($data) {
    module("Table");
    $module = new Table("Trace_Track");
    $module->IncludeColumns = ["User"=>"UserId", "UserId", "ClientIp", "ClientCode", "Task", "Path", "Method", 'CreateTime'];
    $module->FilterColumns = ["Status", "Access", "UserId", "ClientIp", "ClientCode", "Task", "Path", "Method"];
    $module->AllowServerSide = true;
    $module->Updatable = true;
    $module->ClearAccess =
    $module->UpdateAccess = \_::$User->SuperAccess;
    $superAccess = \_::$User->HasAccess(\_::$User->SuperAccess);
    $users = table("User")->SelectPairs("Id","Signature");
    $module->CellsValues = [
        "User"=>fn($v)=>$v?Struct::Link($users[$v]??"Unknown", \_::$Address->UserRootUrlPath.$v):$v,
        "Task"=>fn($v)=>Struct::Span($v?:\_::$Joint->Trace->DefaultTask, null,["Style"=>"background-color:".\_::$Joint->Trace->GetTaskColor($v).";", "class"=>"task"])
    ];
    $module->CellsTypes = [
        "Id" => $superAccess ? "disabled" : false,
        "Request" => "json",
        "Task" => \_::$Joint->Trace->GetTasks(),
        "CreateTime" => function ($t, $v) {
            return \_::$User->HasAccess(\_::$User->SuperAccess) ? "calendar" : (isValid($v) ? "hidden" : false);
        },
        "MetaData" => "json"
    ];
    pod($module, $data);
    return Struct::Style("
    .{$module->MainClass} .task {
        padding: 4px var(--size-0);
        color:var(--color-white);
    }
    ").$module->ToString();
};

(new Router())
    ->Get(function () use ($routeHandler) {
        (\_::$Front->AdminView)($routeHandler, [
            "Image" => "route",
            "Title" => "'Tracks' Management",
            "Description"=>"To manage all recorded tracks"
        ]);
    })
    ->Default(fn() => response($routeHandler($data)))
    ->Handle();