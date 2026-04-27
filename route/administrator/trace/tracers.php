<?php
use MiMFa\Library\Convert;
use MiMFa\Library\Struct;
use MiMFa\Module\Table;
auth(\_::$Joint->Shop->SellingAccess);
$data = $data??[];
$routeHandler = function ($data) {
    module("Table");
    $module = new Table("Trace");
    $module->IncludeColumns = ["Id", "Pattern", "Method", 'Task',  "Numbers", 'Track',  'Status', 'Access', 'UpdateTime'];
    $module->FilterColumns = ["Status", "Access", "Task", "Method"];
    $module->AllowServerSide = true;
    $module->Updatable = true;
    $module->UpdateAccess = \_::$User->SuperAccess;
    $superAccess = \_::$User->HasAccess(\_::$User->SuperAccess);
    $module->CellsValues = [
        "Task"=>fn($v)=>Struct::Span($v?:\_::$Joint->Trace->DefaultTask, null,["Style"=>"background-color:".\_::$Joint->Trace->GetTaskColor($v).";", "class"=>"task"])
    ];
    $module->CellsTypes = [
        "Id" => $superAccess ? "disabled" : false,
        "UserId"=> [""=>"All users",  ...table("User")->SelectPairs("Id","Signature")],
        "UserGroup"=> [""=>"All user groups",  ...table("UserGroup")->SelectPairs("Id","Name")],
        "Task" => \_::$Joint->Trace->GetTasks(),
        "Track" => "bool",
        "UpdateTime" => function ($t, $v) {
            $std = new stdClass();
            $std->Type = \_::$User->HasAccess(\_::$User->SuperAccess) ? "calendar" : "hidden";
            $std->Value = Convert::ToDateTimeString();
            return $std;
        },
        "CreateTime" => function ($t, $v) {
            return \_::$User->HasAccess(\_::$User->SuperAccess) ? "calendar" : (isValid($v) ? "hidden" : false);
        },
        "MetaData" => "json"
    ];
    pod($module, $data);
    return  Struct::Style("
    .{$module->MainClass} .task {
        padding: 4px var(--size-0);
        color:var(--color-white);
    }
    ").$module->ToString();
};

(new Router())
    ->Get(function () use ($routeHandler) {
        (\_::$Front->AdminView)($routeHandler, [
            "Image" => "list",
            "Title" => "'Tracers' Management"
        ]);
    })
    ->Default(fn() => response($routeHandler($data)))
    ->Handle();