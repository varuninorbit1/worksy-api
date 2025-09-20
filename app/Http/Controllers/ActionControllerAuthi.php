<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ActionControllerAuthi extends ActionController
{
    /**
     * Route entrypoint for authenticated action controllers.
     *
     * URL shape (example):
     *   /api/authi/{apiGroup}/{controllerName}/{actionName}/{callType?}
     *
     * Examples:
     *   GET  /api/authi/default/SomeAction/sum?7&2
     *   GET  /api/authi/default/SomeAction/sum/keyval?x=7&y=2
     *   POST /api/authi/default/Orders/create/keyval
     *
     * @param  string   $apiGroup
     * @param  string   $controllerName
     * @param  string   $actionName
     * @param  string   $callType        Optional ("keyval" to enable named-params mode)
     * @param  Request  $request
     * @return mixed
     */
    public function index(
        string $apiGroup,
        string $controllerName,
        string $actionName,
        string $callType = '',
        Request $request
    ) {
        $this->request    = $request;
        $this->callType   = $callType;
        $this->actionName = $actionName;

        // Delegate controller: App\Http\Controllers\ActionControllers\{ControllerName}ControllerAuthi
        $this->className = 'App\\Http\\Controllers\\ActionControllers\\' . $controllerName . 'ControllerAuthi';
        $this->delegateController = app($this->className);

        // Dispatch based on HTTP method
        return $request->isMethod('get')
            ? $this->doGetAction($apiGroup)
            : $this->doPostAction($apiGroup);
    }
}
