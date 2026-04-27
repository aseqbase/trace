<?php
$viewData = pop($data, "View");
view(get($viewData, "ViewName")??"message", data: [
    "WindowTitle" => \_::$Joint->Trace->RestrictionName??\_::$Front->FullName,
    "WindowLogo" => MiMFa\Library\Storage::GetUrl(\_::$Front->LogoPath),
    "Title" => \_::$Joint->Trace->RestrictionTitle,
    "Description" => \_::$Joint->Trace->RestrictionContent,
    "Content" => getClientIp(),
    ...($data??[])
]);
?>
