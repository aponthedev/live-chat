<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
 */

Route::namespace('Api')->name('api.')->group(function () {
    
    Route::controller('ChatController')->name('chat.')->prefix('chat')->middleware('chat.widget.check')->group(function () {
        Route::post('pusher/auth/{socketId}/{channelName}', "pusherAuthentication");
        Route::post('navigate/store/url', 'storeNavigatedUrl')->name('navigate.store');
        Route::post('widget/visibility/store', 'storeWidgetVisibility')->name('widget.visibility.store');

        Route::name('widget.')->prefix('widget')->group(function () {
            Route::post('home', "home")->name('home');
            Route::post('conversation/create', "createConversation")->name('conversation.create');
            Route::post('conversation/store', "storeConversation")->name('conversation.store');
            Route::get('conversations', "conversations")->name('conversations');
            Route::post('conversation/message', "conversationStore")->name('conversation.message');
            Route::post('conversation/typing', "messageTyping")->name('conversation.typing');
            Route::get('chats', "chats")->name('chats');
        });
    });

});
