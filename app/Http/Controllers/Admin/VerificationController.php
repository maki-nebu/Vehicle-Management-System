<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Rules\UniqueGlobalActor;
use Illuminate\Support\Facades\Validator;

class VerificationController extends Controller
{
    public function check(Request $request)
    {
        $field = $request->input('field'); // 'email' or 'phone'
        $value = $request->input('value');
        
        if (!$field || !$value) {
            return response()->json(['status' => 'success']); // Ignore empty checks
        }

        $validator = Validator::make([$field => $value], [
            $field => [new UniqueGlobalActor($field)]
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first($field)
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Available'
        ]);
    }
}
