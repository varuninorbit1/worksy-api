<?php
/**
 * Created by PhpStorm.
 * User: Varun
 * Date: 5/30/2020
 * Time: 7:28 PM
 */

namespace App\Http\Controllers\ActionControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SomeActionController extends Controller
{
    // ~/api/conact/SomeAction/first
    /**
     * SomeActionController constructor.
     */
    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function first(){
        return 'from first in some action controller';
    }

    /*
     *  ~/api/conact/SomeAction/multiply
     *              ~SomeAction/multiply?0=1&1=7   --> 7
     *                         /multiply/keyval?x=1&y=2   --> 3
     * */
    public function multiply($x,$y){
        return $x*$y;
    }

    public function sum($x,$y){
        return $x+$y;
    }

    /*      URL ~/SomeAction/request?a=1&b
            -->

            {
                "a": "1",
                "b": null
            }
     */
    public function request(){
       return ["message" => "Saved successfully"];
    }
}
