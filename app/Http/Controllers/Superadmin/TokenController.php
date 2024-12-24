<?php

namespace App\Http\Controllers\Superadmin;

use App\Models\Token;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TokenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Token $token)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        $token = Token::first(); // Atau sesuaikan dengan logic pengambilan token
        return view('token.edit', [
            'title' => 'Edit Token',
            'token' => $token
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'token' => 'required|string|min:10'
        ]);

        $token = Token::first(); // Atau sesuaikan dengan logic pengambilan token
        $token->update([
            'token' => $request->token
        ]);

        return redirect()->route('token.edit')
            ->with('success', 'Token berhasil diperbarui');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Token $token)
    {
        //
    }
}
