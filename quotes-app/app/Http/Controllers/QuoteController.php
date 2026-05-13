<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class QuoteController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'quotes' => 'required|array',
            'quotes.*.quote' => 'required|string',
            'quotes.*.author' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $quotes = $request->input('quotes');
        $savedCount = 0;

        foreach ($quotes as $quoteData) {
            Quote::create([
                'quote' => $quoteData['quote'],
                'author' => $quoteData['author'],
            ]);
            $savedCount++;
        }

        return response()->json([
            'status' => 'success',
            'message' => "Successfully saved $savedCount quotes",
        ], 201);
    }

    public function index()
    {
        $quotes = Quote::orderBy('created_at', 'desc')->get();
        return response()->json($quotes);
    }

}
