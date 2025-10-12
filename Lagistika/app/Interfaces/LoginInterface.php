<?php

namespace App\Interfaces;

use App\Http\Requests\AuthRequest;
use Illuminate\Http\Request;

interface LoginInterface
{

    public function login(Request $request);
    
    public function register(AuthRequest $request);
    
}