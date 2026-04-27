<?php
plugin("Trace");
\_::$Joint->Trace = new MiMFa\Plugin\Trace();

\_::$Joint->Trace->CheckTracks();

if (\_::$User->HasAccess(\_::$User->AdminAccess) && isset(\_::$Front->AdminMenus["Administrator"])) {
    \_::$Front->AdminMenus["Administrator-Trace"] =
        array(
            "Name" => "TRACE",
            "Path" => "/administrator/trace/trace",
            "Access" => \_::$User->SuperAccess,
            "Image" => "person-walking",
            "Items" => [
                array("Name" => "TRACERS", "Path" => "/administrator/trace/tracers", "Access" => \_::$User->SuperAccess, "Description" => "To manage all tracers", "Image"=>"list"),
                array("Name" => "TRACKS", "Path" => "/administrator/trace/tracks", "Access" => \_::$User->SuperAccess, "Description" => "To manage all recorded tracks", "Image"=>"route"),
                array("Name" => "CONFIGURATIONS", "Path" => "/administrator/trace/trace", "Access" => \_::$User->SuperAccess, "Description" => "To manage the Trace plugin", "Image"=>"cog"),
            ]
        );
}