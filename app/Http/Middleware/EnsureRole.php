<?php namespace App\Http\Middleware; use Closure; use Illuminate\Http\Request;
class EnsureRole{public function handle(Request $r,Closure $n,...$roles){if(!$r->user()||!$r->user()->hasRole(...$roles))abort(403,'Your role cannot access this module.');return $n($r);}}
