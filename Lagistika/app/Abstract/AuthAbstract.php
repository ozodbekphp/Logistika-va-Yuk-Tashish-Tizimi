<?php


namespace App\Abstract;

use Illuminate\Support\Facades\Auth;

abstract class AuthAbstract
{
     protected $user;

    public function __construct()
    {
        $this->user = Auth::guard('sanctum')->user();

        if (!$this->user) {
            abort(response()->json([
                'message' => "Uzr Siz ro'yxatdan o'tmagan ekansiz!"
            ], 401));
        }

        if(auth('sanctum')->user()->role !== 1)
        {
            abort(response()->json(["message" => "Siz Admin emas ekansiz"]));
        }
    }

    abstract protected function index();
}
