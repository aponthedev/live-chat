<?php

namespace App\Http\Controllers\User;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\ChatConversation;
use App\Models\ChatUser;
use App\Models\ForwardChat;
use App\Models\User;
use App\Models\Visitor;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use stdClass;

class ChatController extends Controller {
    public function chat() {
        $pageTitle = 'Chat List';
        $organization = myOrganization();
        $chats     = Chat::with(['conversations' => function ($query) {
            $query->visitor();
        }, 'chatUsers'])
            ->searchable(['visitor:uid', 'visitor:visitor_ip', 'name'])
            ->filter(['status', 'chatUsers:user_id', 'visitor:country'])
            ->where('organization_id', $organization->id)
            ->dateFilter()
            ->whereDatePlan()
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());
        $agents = User::where('organization_id', $organization->id)->active()->get();
        $countries = json_decode(file_get_contents(resource_path('views/partials/country.json')));
        return view('Template::user.chat.list', compact('pageTitle', 'chats', 'agents', 'countries'));
    }

    public function myChat() {
        $pageTitle = 'Chat List';
        $chats     = Chat::with(['conversations' => function ($query) {
            $query->visitor();
        }, 'chatUsers'])
            ->whereHas('chatUsers', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->searchable(['visitor:uid', 'visitor:visitor_ip', 'name'])
            ->filter(['status', 'visitor:country'])
            ->where('organization_id', organizationId())
            ->dateFilter()
            ->whereDatePlan()
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());
        $agents = User::where('organization_id', organizationId())->active()->get();
        $countries = json_decode(file_get_contents(resource_path('views/partials/country.json')));
        return view('Template::user.chat.list', compact('pageTitle', 'chats', 'agents', 'countries'));
    }

    public function liveVisitor() {
        $pageTitle      = "Live Visitor";
        $activeVisitors = Visitor::where('organization_id', organizationId())
            ->where('last_activity_at', '>', now()->subMinutes(10))
            ->whereHas('chats', fn($q) => $q->active())
            ->with(['chats' => fn($q) => $q->active()])
            ->orderBy('session_started_at', 'desc')
            ->get();

        $idleVisitors = Visitor::where('organization_id', organizationId())
            ->whereBetween('last_activity_at', [now()->subMinutes(30), now()->subMinutes(10)])
            ->whereHas('chats', fn($q) => $q->active())
            ->with(['chats' => fn($q) => $q->active()])
            ->orderBy('session_started_at', 'desc')
            ->get();

        return view('Template::user.chat.visitor', compact('pageTitle', 'activeVisitors', 'idleVisitors'));
    }

    public function chatConversation() {
        $pageTitle      = 'Chat Conversation';
        $user           = auth()->user();
        $agents         = User::where('organization_id', $user->organization_id)->active()->get();
        $activeChatIds  = ChatUser::where('user_id', $user->id)->active()->pluck('chat_id')->toArray();
        $sessionChatIds = activeSessionChatIds('add', request()->chat_id);
        $activeChatIds  = array_unique(array_merge($activeChatIds, $sessionChatIds));
        $organization   = myOrganization();

        $chats = Chat::with([
            'chatUsers',
            'conversations' => function ($query) {
                $query->orderBy('id')->get();
            },
            'visitor',
            'visitor.chats:visitor_id,email',
        ])
        ->where('organization_id', $user->organization_id)
        ->whereDatePlan()
        ->whereIn('id', $activeChatIds)
        ->get();

        return view('Template::user.chat.conversation', compact('pageTitle', 'agents', 'user', 'chats', 'organization'));
    }

    public function joinConversation(Request $request) {
        $validator = Validator::make($request->all(), [
            'chat_id' => 'required|exists:chats,id',
            'user_id' => 'nullable|exists:users,id',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $chat = Chat::with('chatUsers')->where('organization_id', organizationId())->find($request->chat_id);
        if (!$chat) {
            return responseError('validation_error', ['error', 'Chat not found']);
        }

        $user      = auth()->user();
        $refUserId = Status::NO;
        if (!$user->isAgent()) {
            $exists = User::where('organization_id', $user->organization_id)->active()->where('id', $request->user_id)->exists();
            if (!$exists) {
                return responseError('validation_error', 'Agent not found!');
            }
            $userId    = $request->user_id;
            $refUserId = $user->id;
        } else {
            $userId = $user->id;
        }

        $chatUser = $chat->chatUsers()->where(function ($query) use ($userId) {
            $query->where('user_id', $userId)->orWhere('ref_user_id', $userId);
        })->first();

        if (!$chatUser) {
            $chatUser              = new ChatUser();
            $chatUser->chat_id     = $chat->id;
            $chatUser->user_id     = $userId;
            $chatUser->ref_user_id = $refUserId;
            $chatUser->status      = Status::YES;
        } else {
            $chatUser->status = Status::YES;
        }

        $chatUser->save();

        $forward = ForwardChat::where('chat_id', $chat->id)->where('user_id', $userId)->inactive()->first();
        if ($forward) {
            $forward->status = Status::YES;
            $forward->save();
        }

        $chat->join_status = Status::YES;
        $chat->save();

        $message                  = new stdClass();
        $message->chat_id         = $chat->id;
        $message->user_id         = $userId;
        $message->message         = "";
        $message->seen            = Status::NO;
        $message->show_to_visitor = Status::NO;
        $message->activity_info   = (object) [
            'type'    => 'join',
            'message' => 'Agent joined the chat',
        ];
        $message->send_by = 'admin';

        sendMessage($chat->visitor?->uid, $userId, $message, $chat->organization_id, 'admin');
        return responseSuccess('joined', 'Join successfully', ['join' => true]);
    }

    public function storeConversation(Request $request) {
        $validator = Validator::make($request->all(), [
            'chat_id' => 'required|exists:chats,id',
            'message' => 'required|string',
            'image'   => ['nullable', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'], true)],
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $user = auth()->user();

        $chat     = Chat::with('chatUsers')->where('organization_id', $user->organization_id)->find($request->chat_id);
        $chatUser = $chat ? $chat->chatUsers()->where(function ($query) use ($user) {
            $query->where('user_id', $user->id)->orWhere('ref_user_id', $user->id);
        })->first() : [];

        if (!$chat || !$chatUser) {
            return responseError('validation_error', ['Chat not found']);
        }

        $image = null;
        if ($request->hasFile('image')) {
            try {
                $image = fileUploader($request->image, getFilePath('chats'));
            } catch (\Exception $exp) {
            }
        }

        $purifier = new \HTMLPurifier();

        $activity = NULL;
        $userId   = $chatUser->user_id;
        if ($chatUser->ref_user_id && $chatUser->ref_user_id == $user->id) {
            $activity = ["user_type" => "admin_as_agent"];
        } else {
            $userId = $user->id;
        }

        $conversation                  = new ChatConversation();
        $conversation->organization_id = $user->organization_id;
        $conversation->chat_id         = $chat->id;
        $conversation->user_id         = $userId;
        $conversation->message         = htmlspecialchars_decode($purifier->purify($request->message));
        $conversation->seen            = Status::NO;
        $conversation->show_to_visitor = Status::YES;
        $conversation->activity_info   = $activity;
        $conversation->image           = $image;
        $conversation->send_by         = 'admin';
        $conversation->save();

        $visitor = $chat->visitor;
        $conversation->load('chat', 'user:id,firstname,lastname,image', 'chat.visitor');

        sendMessage($visitor->uid, $conversation->user_id, $conversation, $visitor->organization_id, 'admin');

        return responseSuccess('message_sent', 'Message sent successfully', ['message' => $conversation]);
    }

    public function chatForward(Request $request) {
        $validator = Validator::make($request->all(), [
            'chat_id' => 'required|exists:chats,id',
            'user_id' => 'required|exists:users,id',
            'note'    => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $user = auth()->user();

        $chat     = Chat::with('chatUsers')->where('organization_id', $user->organization_id)->find($request->chat_id);
        $chatUser = $chat ? $chat->chatUsers()->where(function ($query) use ($user) {
            $query->where('user_id', $user->id)->orWhere('ref_user_id', $user->id);
        })->first() : [];

        $exists = ForwardChat::where('chat_id', $chat->id)->where('user_id', $request->user_id)->exists();
        if ($exists) {
            return responseError('validation_error', ['Chat already forwarded']);
        }

        if (!$chat || !$chatUser) {
            return responseError('validation_error', ['Chat not found']);
        }

        $purifier = new \HTMLPurifier();
        $userId   = $chatUser->user_id;

        $forward             = new ForwardChat();
        $forward->chat_id    = $chat->id;
        $forward->user_id    = $request->user_id;
        $forward->forward_by = $user->id;
        $forward->save();

        $activity = [
            "type"          => "forward",
            "note"          => htmlspecialchars_decode($purifier->purify($request->note)),
            "forward_to"    => $forward->user?->fullname,
            "forward_by"    => $forward->forwarded?->fullname,
            "forward_by_id" => $forward->forward_by,
            "user_id"       => $forward->user_id,
        ];

        if ($chatUser->ref_user_id && $chatUser->ref_user_id == $user->id) {
            $activity['user_type'] = "admin_as_agent";
        } else {
            $userId = $user->id;
        }

        $conversation                  = new ChatConversation();
        $conversation->organization_id = $user->organization_id;
        $conversation->chat_id         = $chat->id;
        $conversation->user_id         = $userId;
        $conversation->message         = null;
        $conversation->seen            = Status::NO;
        $conversation->show_to_visitor = Status::YES;
        $conversation->activity_info   = $activity;
        $conversation->send_by         = 'admin';
        $conversation->save();

        $visitor = $chat->visitor;
        $conversation->load('chat', 'user:id,firstname,lastname,image', 'chat.visitor');

        sendMessage($visitor->uid, $conversation->user_id, $conversation, $visitor->organization_id, 'admin');

        return responseSuccess('message_sent', 'Message sent successfully', ['message' => $conversation]);
    }

    public function closeConversation() {
        $chatId = request()->chat_id;
        if ($chatId) {
            $chatUser = ChatUser::where('chat_id', $chatId)->where('user_id', auth()->id())->first();
            if ($chatUser) {
                $chatUser->status = Status::NO;
                $chatUser->save();

                $activeAgent = ChatUser::where('chat_id', $chatId)->active()->exists();
                if (!$activeAgent) {
                    $chat              = Chat::find($chatId);
                    $chat->join_status = Status::NO;
                    $chat->save();
                }
            }
            activeSessionChatIds('remove', $chatId);
        }
    }

    public function aiMessage(Request $request) {
        $message = $request->message;
        $mode    = $request->mode;
        $organization = myOrganization();

        if ($organization->ai_credit == 0) {
            return responseError('ai_credit_insufficient', ['AI credit is insufficient'], [
                'status'  => false,
                'message' => 'Your credit is insufficient to generate AI reply. Please upgrade your plan.',
                'credit'  => $organization->ai_credit,
            ]);
        }

        $message = trim((string) $message);

        if (!$message) {
            return responseError('empty_message', ['Empty message'], [
                'status'  => false,
                'message' => 'Message cannot be empty.',
                'credit'  => $organization->ai_credit,
            ]);
        }

        // Base system instruction
        $baseInstruction = "
            You are a professional customer support agent.
            Always respond politely and briefly.
            Do not mention subject.
            Do not mention name.
            Always keep the reply concise and to the point.";


            $prompt = $baseInstruction . "

            Rewrite the following message professionally without changing its meaning:

            Message:
            \"{$message}\"
            ";

        $aiProvider = gs('ai_provider') ?: 'gemini';
        $openAiModel = gs('openai_model') ?: 'gpt-4.1-mini';

        try {
            if ($aiProvider === 'openai') {
                $response = Http::withToken(gs('openai_api_key'))
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->connectTimeout(15)
                    ->timeout(30)
                    ->retry(2, 1000)
                    ->post('https://api.openai.com/v1/chat/completions', [
                        'model' => $openAiModel,
                        'messages' => [
                            [
                                'role' => 'user',
                                'content' => $prompt,
                            ],
                        ],
                    ]);
            } else {
                $response = Http::withHeaders([
                    'x-goog-api-key' => gs('gemini_api_key'),
                    'Content-Type'   => 'application/json',
                ])
                    ->connectTimeout(15)
                    ->timeout(30)
                    ->retry(2, 1000)
                    ->post(
                        'https://generativelanguage.googleapis.com/v1beta/models/gemini-3-pro-preview:generateContent',
                        [
                            'contents' => [
                                [
                                    'role'  => 'user',
                                    'parts' => [
                                        ['text' => $prompt],
                                    ],
                                ],
                            ],
                        ]
                    );
            }
        } catch (\Throwable $th) {
            info('AI request failed', [
                'provider' => $aiProvider,
                'message' => $th->getMessage(),
            ]);

            return responseError('ai_request_failed', ['AI request failed'], [
                'status'  => false,
                'message' => 'AI request failed. Please try again.',
                'credit'  => $organization->ai_credit,
            ]);
        }

        info('AI Full Response', [
            'organization_id' => $organization->id,
            'provider'        => $aiProvider,
            'model'           => $aiProvider === 'openai' ? $openAiModel : 'gemini-3-pro-preview',
            'mode'            => $mode,
            'request_prompt'  => $prompt,
            'response_body'   => $response->json(),
        ]);

        if ($response->failed()) {
            return responseError('failed_ai_request', ['AI request failed'], [
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
                'credit'  => $organization->ai_credit,
            ]);
        }

        $totalTokenCount = $aiProvider === 'openai'
            ? (int) data_get($response->json(), 'usage.total_tokens', 0)
            : (int) data_get($response->json(), 'usageMetadata.totalTokenCount', 0);

        if($organization->ai_credit != -1) {
            $organization->ai_credit = max(0, $organization->ai_credit - $totalTokenCount);
            $organization->save();
        }

        $aiMessage = $aiProvider === 'openai'
            ? trim((string) data_get($response->json(), 'choices.0.message.content', ''))
            : trim((string) data_get($response->json(), 'candidates.0.content.parts.0.text', ''));

        if (!$aiMessage) {
            return responseError('ai_empty_response', ['AI did not return valid response'], [
                'status'  => false,
                'message' => 'AI did not return valid response.',
                'credit'  => $organization->ai_credit,
            ]);
        }

        return responseSuccess('ai_response_generated', 'AI response generated successfully', [
            'status'  => true,
            'message' => $aiMessage,
            'credit'  => $organization->ai_credit,
        ]);
    }
}
