<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AIController;
use App\Http\Controllers\ConversationController;

Route::get('/', fn() => view('atlas'));
Route::get('/atlas', fn() => view('atlas'));

Route::post('/api/chat', [AIController::class, 'chat']);
Route::get('/api/conversations', [ConversationController::class, 'index']);
Route::get('/api/conversations/{id}', [ConversationController::class, 'show']);
Route::delete('/api/conversations/{id}', [ConversationController::class, 'destroy']);
Route::put('/api/conversations/{id}', function($id, \Illuminate\Http\Request $request) {
    \App\Models\Conversation::where('id', $id)->update(['title' => $request->input('title')]);
    return response()->json(['success' => true]);
});

use Illuminate\Http\Request;
use Illuminate\Support\Str;

Route::post('/api/generate-title', function(Request $request) {
    $prompt = $request->input('prompt');

    $response = Http::withToken(env('OPENAI_API_KEY'))->post('https://api.openai.com/v1/chat/completions', [
        'model' => 'gpt-3.5-turbo',
        'messages' => [
            ['role' => 'system', 'content' => 'You are a helpful assistant. Summarize the user’s query into a short, natural chat title of 4–6 words. Example: “Talking about Elon Musk”. Do not include punctuation or quotes.'],
            ['role' => 'user', 'content' => $prompt]
        ],
        'max_tokens' => 12,
        'temperature' => 0.7,
    ]);

    $title = trim($response->json('choices.0.message.content') ?? Str::limit($prompt, 50));

    return response()->json(['title' => $title]);
});
