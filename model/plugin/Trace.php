<?php
namespace MiMFa\Plugin;
use MiMFa\Library\Convert;

class Trace extends \MiMFa\Library\Revise
{
    /**
     * @field bool
     * @category Track
     */
    public $IsActive = true;

    /**
     * @field text
     * @category Track
     */
    public $DefaultTask = "Trace";
    /**
     * @field text
     * @category Track
     */
    public $TraceTask = "Trace";
    /**
     * @field text
     * @category Track
     */
    public $BlackListTask = "BlackList";
    /**
     * @field text
     * @category Track
     */
    public $WhiteListTask = "WhiteList";
    /**
     * @field text
     * @category Track
     */
    public $BlockedTask = "Blocked";
    /**
     * The default view name to show when blocked
     * @field text
     * @category Track
     */
    public $BlockedRouteName = "403";
    /**
     * The status of all server blocked response: 400, 404, 500, etc.
     * @field text
     * @category Track
     */
    public $BlockedStatus = null;

    /**
     * Active restriction response for the all requests
     * @var bool
     * @category Restrict
     */
    public $IsActiveRestriction = false;
    /**
     * Default window title to show when restricted
     * @field text
     * @category Restrict
     */
    public $RestrictionName = null;
    /**
     * Default title to show when restricted
     * @field text
     * @category Restrict
     */
    public $RestrictionTitle = "You are Restricted";
    /**
     * Default message to show when restricted
     * @field content
     * @category Restrict
     */
    public $RestrictionContent = "Unfortunately, you have no access to the site now!<br>Please try a few minutes later...";
    /**
     * The status of all server restricted response: 400, 404, 500, etc.
     * @field text
     * @category Restrict
     */
    public $RestrictionStatus = null;
    /**
     * A url to assign when restricted
     * @field path
     * @category Restrict
     */
    public $RestrictionAsignUrl = null;
    /**
     * Default route name to show when restricted
     * @field text
     * @category Restrict
     */
    public $RestrictionRouteName = "trace/restrict";


    public function CheckTracks()
    {
        $t = 0;
        if ($this->IsActive) {
            if ($this->IsActiveRestriction) {
                if ($this->RestrictionAsignUrl) return load($this->RestrictionAsignUrl);
                route($this->RestrictionRouteName, alternative: "403");
                return finalize($this->RestrictionStatus);
            }
            foreach (table("Trace")->Select("*", authCondition(true, true)) as $key => $trace) {
                $trace["Task"] = $trace["Task"] ?: $this->DefaultTask;
                $validPath = $this->ValidPath($trace);
                $validUser = $this->ValidUser($trace);
                switch ($trace["Task"]) {
                    case $this->WhiteListTask:
                        if ($validPath !== false && $validUser !== false) {
                            $this->SetTrace($trace);
                            $t++;
                        } else {
                            $trace["Task"] = $this->BlockedTask;
                            $this->SetTrace($trace);
                            $t++;
                            route($this->BlockedRouteName, alternative: "403");
                            finalize($this->BlockedStatus);
                        }
                        break;
                    case $this->BlackListTask:
                        if ($validPath !== false && $validUser !== false) {
                            $this->SetTrace($trace);
                            $t++;
                            route($this->BlockedRouteName, alternative: "403");
                            finalize($this->BlockedStatus);
                        }
                        break;
                    default:
                        $this->SetTrace($trace);
                        $t++;
                        break;
                }
            }
        }
        return $t;
    }

    public function SetTrace($trace)
    {
        table("Trace")->Set([
            "Id" => $trace["Id"],
            "Numbers" => ($trace["Numbers"] ?? 0) + 1,
            "UpdateTime" => Convert::ToDateTimeString()
        ]);
        if ($trace["Track"])
            table("Trace_Track")->Insert([
                "TraceId" => $trace["Id"],
                "UserId" => \_::$User->Id,
                "ClientIp" => getClientIp(),
                "ClientCode" => getClientCode(),
                "Task" => $trace["Task"],
                "Path" => \_::$Address->UrlPath,
                "Request" => received(),
                "Method" => getMethodName()
            ]);
    }
    public function ValidPath($trace)
    {
        if ($trace["Pattern"]) {
            if (isPattern($trace["Pattern"])) {
                if (!preg_match($trace["Pattern"], \_::$Address->UrlRequest))
                    return false;
            } elseif (!preg_match("/" . preg_quote($trace["Pattern"]) . "/i", \_::$Address->UrlRequest))
                return false;
        }
        if ($trace["Method"] && $trace["Method"] !== getMethodName())
            return false;

        return true;
    }
    public function ValidUser($trace)
    {
        $find = null;

        if ($trace["UserId"]) {
            if ($trace["UserId"] === \_::$User->Id)
                return true;
            $find = false;
        }
        if ($trace["UserGroupId"]) {
            if ($trace["UserGroupId"] === \_::$User->GroupId)
                return true;
            $find = false;
        }

        if ($trace["ClientIp"]) {
            if (isPattern($trace["ClientIp"])) {
                if (preg_match($trace["ClientIp"], getClientIp()))
                    return true;
            } elseif (preg_match("/" . preg_quote($trace["ClientIp"]) . "/i", getClientIp()))
                return true;
            $find = false;
        }
        if ($trace["ClientCode"]) {
            if (isPattern($trace["ClientCode"])) {
                if (preg_match($trace["ClientCode"], getClientCode()))
                    return true;
            } elseif (preg_match("/" . preg_quote($trace["ClientCode"]) . "/i", getClientCode()))
                return true;
            $find = false;
        }

        return $find;
    }

    public function GetTasks()
    {
        return [
            "" => "Default ({$this->DefaultTask})",
            $this->TraceTask => $this->TraceTask,
            $this->BlackListTask => $this->BlackListTask,
            $this->WhiteListTask => $this->WhiteListTask,
        ];
    }
    public function GetTaskColor($task)
    {
        switch ($task ?: $this->DefaultTask) {
            case $this->BlockedTask:
                return "var(--color-yellow)";
            case $this->BlackListTask:
                return "var(--color-red)";
            case $this->WhiteListTask:
                return "var(--color-green)";
            case $this->TraceTask:
                return "var(--color-gray)";
            default:
                return "inherit";
        }
    }

}