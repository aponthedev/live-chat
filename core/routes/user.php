<?php

use Illuminate\Support\Facades\Route;

Route::
    namespace('User\Auth')->name('user.')->middleware('guest')->group(function () {
    Route::controller('LoginController')->group(function () {
        Route::get('/login', 'showLoginForm')->name('login');
        Route::post('/login', 'login');
        Route::get('logout', 'logout')->middleware('auth')->withoutMiddleware('guest')->name('logout');
    });

    Route::controller('RegisterController')->group(function () {
        Route::get('register', 'showRegistrationForm')->name('register');
        Route::post('register', 'register');
        Route::post('check-user', 'checkUser')->name('checkUser')->withoutMiddleware('guest');
    });

    Route::controller('MemberRegisterController')->group(function () {
        Route::get('invitaiton/member/join/{invitationCode}', 'showEmailJoinForm')->name('invitation.member.join');
        Route::post('join/agent', 'joinAgent')->name('join.agent');
    });

    Route::controller('ForgotPasswordController')->prefix('password')->name('password.')->group(function () {
        Route::get('reset', 'showLinkRequestForm')->name('request');
        Route::post('email', 'sendResetCodeEmail')->name('email');
        Route::get('code-verify', 'codeVerify')->name('code.verify');
        Route::post('verify-code', 'verifyCode')->name('verify.code');
    });

    Route::controller('ResetPasswordController')->group(function () {
        Route::post('password/reset', 'reset')->name('password.update');
        Route::get('password/reset/{token}', 'showResetForm')->name('password.reset');
    });

    Route::controller('SocialiteController')->group(function () {
        Route::get('social-login/{provider?}', 'socialLogin')->name('social.login');
        Route::get('social-login/callback/{provider?}', 'callback')->name('social.login.callback');
    });
});

Route::middleware('auth')->name('user.')->group(function () {

    Route::get('suspended', 'User\AuthorizationController@suspended')->name('suspended');
    Route::get('user-data', 'User\UserController@userData')->name('data');
    Route::post('user-data-submit', 'User\UserController@userDataSubmit')->name('data.submit');

    //authorization
    Route::middleware('registration.complete')->namespace('User')->controller('AuthorizationController')->group(function () {
        Route::get('authorization', 'authorizeForm')->name('authorization');
        Route::get('resend-verify/{type}', 'sendVerifyCode')->name('send.verify.code');
        Route::post('verify-email', 'emailVerification')->name('verify.email');
        Route::post('verify-mobile', 'mobileVerification')->name('verify.mobile');
        Route::post('verify-g2fa', 'g2faVerification')->name('2fa.verify');
    });

    Route::controller('User\OrganizationController')->middleware(['check.status', 'organization.step.check', 'role:manager,organizer'])->prefix('organization')->name('organization.')->group(function () {
        Route::get('step/{step}', 'step')->name('step');
        Route::post('step/store/{step}', 'stepStore')->name('step.store');
        Route::get('step/update/{step}', 'stepUpdate')->name('step.update');
        Route::get('edit', 'edit')->name('edit');
        Route::post('update', 'update')->name('update');
    });

    Route::middleware(['check.status', 'registration.complete'])->group(function () {

        Route::namespace('User')->group(function () {

            Route::controller('UserController')->group(function () {
                Route::get('dashboard', 'home')->name('home');
                Route::get('analytics', 'analytics')->name('analytics');
                Route::get('download-attachments/{file_hash}', 'downloadAttachment')->name('download.attachment');

                //2FA
                Route::get('twofactor', 'show2faForm')->name('twofactor');
                Route::post('twofactor/enable', 'create2fa')->name('twofactor.enable');
                Route::post('twofactor/disable', 'disable2fa')->name('twofactor.disable');

                //Report
                Route::any('deposit/history', 'depositHistory')->name('deposit.history')->middleware('role:manager,organizer');
                Route::get('transactions', 'transactions')->name('transactions')->middleware('role:manager,organizer');

                Route::post('add-device-token', 'addDeviceToken')->name('add.device.token');

                //Notification
                Route::get('notifications', 'notifications')->name('notifications');
                Route::get('notification/read/{id}', 'notificationRead')->name('notification.read');
                Route::get('notifications/read-all', 'readAllNotification')->name('notifications.read.all');
                Route::post('notifications/delete-all', 'deleteAllNotification')->name('notifications.delete.all');
                Route::post('notifications/delete-single/{id}', 'deleteSingleNotification')->name('notifications.delete.single');

                Route::get('status/change', 'statusChange')->name('status.change');
                Route::post('visitor/chart', 'visitorSeriesData')->name('visitor.chart');
                Route::post('chat/avg-duration-chart', 'avgChatDurationSeriesData')->name('chat.avg_duration.chart');
                Route::post('chat/missed-chart', 'missedChatSeriesData')->name('chat.missed.chart');
                Route::post('chat/volume-chart', 'chatVolumeSeriesData')->name('chat.volume.chart');
                Route::post('chat/first-response-chart', 'firstResponseSeriesData')->name('chat.first_response.chart');
            });

            //Profile setting
            Route::controller('ProfileController')->group(function () {
                Route::get('profile-setting', 'profile')->name('profile.setting');
                Route::post('profile-setting', 'submitProfile');
                Route::get('change-password', 'changePassword')->name('change.password');
                Route::post('change-password', 'submitPassword');
            });

            // chat
            Route::controller('ChatController')->prefix('chat')->name('chat.')->group(function () {
                Route::get('/', 'chat')->name('list');
                Route::get('my', 'myChat')->name('my');
                Route::get('live', 'liveVisitor')->name('live');
                Route::get('conversation', 'chatConversation')->name('conversation');
                Route::post('conversation/close', 'closeConversation')->name('conversation.close');
                Route::post('conversation/forward', 'chatForward')->name('conversation.forward');
                Route::post('conversation/join', 'joinConversation')->name('conversation.join');
                Route::post('ai/message', 'aiMessage')->name('ai.message');
                Route::post('conversation/store', 'storeConversation')->name('conversation.store');
            });

            Route::controller('OrganizationController')->middleware('role:manager,organizer')->group(function () {
                Route::get('organization/setting', 'organizationSetting')->name('organization.setting');
                Route::get('organization/ai/automation', 'organizationAutomation')->name('organization.ai.automation');
                Route::post('organization/information/store/{id?}', 'informationStore')->name('organization.information.store');
                Route::post('organization/information/status/{id}', 'informationStatus')->name('organization.information.status');
                Route::post('organization/update', 'organizationUpdate')->name('organization.update');

                Route::get('widget/setting', 'widgetSetting')->name('widget.setting');
                Route::post('widget/update', 'widgetUpdate')->name('widget.update');
                Route::post('pricing/plan/subscribe', 'subscribePlan')->name('pricing.plan.subscribe');
            });

            Route::controller('AgentController')->middleware('role:manager,organizer')->prefix('agents')->name('agent.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('invitation/send', 'sendInvitation')->name('invitation.send');
                Route::post('status', 'changeStatus')->name('status');
                Route::post('online/status', 'changeOnlineStatus')->name('online.status');
                Route::get('pending', 'pendingAgent')->name('pending');
                Route::get('check', 'checkAgent')->name('check');
                Route::post('invitation/delete/{id}', 'deleteInvitation')->name('invitation.delete');
            });
        });

        // Payment
        Route::prefix('deposit')->name('deposit.')->middleware('role:manager,organizer')->controller('Gateway\PaymentController')->group(function () {
            Route::post('insert', 'depositInsert')->name('insert');
            Route::get('confirm', 'depositConfirm')->name('confirm');
            Route::get('manual', 'manualDepositConfirm')->name('manual.confirm');
            Route::post('manual', 'manualDepositUpdate')->name('manual.update');
            Route::any('/{planId?}/{planType?}', 'deposit')->name('index');
        });
    });
});
