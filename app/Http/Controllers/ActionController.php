<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use ReflectionClass;

class ActionController extends Controller
{
    protected Request $request;
    protected $delegateController;
    protected string $callType = '';
    protected string $actionName = '';
    protected string $className = '';

    public function index(string $apiGroup, string $controllerName, string $actionName, string $callType = '', Request $request)
    {
        $this->request   = $request;
        $this->callType  = $callType;
        $this->actionName = $actionName;

        // Resolve delegate: App\Http\Controllers\ActionControllers\{ControllerName}Controller
        $this->className = 'App\\Http\\Controllers\\ActionControllers\\' . $controllerName . 'Controller';
        $this->delegateController = app($this->className);

        return $request->isMethod('get')
            ? $this->doGetAction($apiGroup)
            : $this->doPostAction($apiGroup);
    }

    protected function doGetAction(string $apiGroup)
    {
        if ($this->requestIsEmpty()) {
            return [$this->delegateController, $this->actionName]();
        }

        if ($this->callType === 'keyval') {
            $values = $this->reflectParamValues($apiGroup);
            return [$this->delegateController, $this->actionName](...$values);
        }

        // ordered GET uses the **keys** (for ?1&2&3)
        return [$this->delegateController, $this->actionName](...array_keys($this->request->all()));
    }

    protected function doPostAction(string $apiGroup)
    {
        if ($this->requestIsEmpty()) {
            return [$this->delegateController, $this->actionName]();
        }

        if ($this->callType === 'keyval') {
            $values = $this->reflectParamValues($apiGroup);
            return [$this->delegateController, $this->actionName](...$values);
        }

        // ordered POST uses the **values**
        return [$this->delegateController, $this->actionName](...array_values($this->request->all()));
    }

    /** return true if empty payload */
    protected function requestIsEmpty(): bool
    {
        return empty($this->request->all());
    }

    /** Map named params to method signature order + append $apiGroup */
    protected function reflectParamValues(string $apiGroup): array
    {
        $params = $this->request->all();
        $params['apiGroup'] = $apiGroup;

        $args = $this->getArgsOfFunction();
        $toPass = [];
        foreach ($args as $arg) {
            if (!array_key_exists($arg, $params)) {
                // you can choose to throw or pass null; throwing is safer
                throw new \InvalidArgumentException("Missing parameter '$arg'");
            }
            $toPass[] = $params[$arg];
        }
        return $toPass;
    }

    /** Get parameter names of the target method */
    protected function getArgsOfFunction(): array
    {
        $r = new ReflectionClass($this->className);
        $args = $r->getMethod($this->actionName)->getParameters();
        return array_map(fn($p) => $p->getName(), $args);
    }
}
