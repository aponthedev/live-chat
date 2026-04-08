<?php

namespace App\Http\Controllers\Api;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\ChatConversation;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use stdClass;

class ChatController extends Controller
{
    public function pusherAuthentication($socketId, $channelName)
    {
        $general = gs();
        $pusherSecret = $general->pusher_config->pusher_app_secret ?? "";
        $str = $socketId . ":" . $channelName;
        $hash = hash_hmac('sha256', $str, $pusherSecret);

        return response()->json([
            'auth' => ($general->pusher_config->pusher_app_key ?? "") . ":" . $hash,
        ]);
    }

    public function storeNavigatedUrl(Request $request)
    {
        $visitor = $request->visitor;
        $organization = $visitor->organization;

        $chat = Chat::with('conversations')
            ->where('visitor_id', $visitor->id)
            ->where('organization_id', $visitor->organization_id)
            ->whereDatePlan($organization->pricingPlan->chat_history ?? "")
            ->find($request->chat_id);
        $newChat = false;
        if (!$chat || !$request->active_session || ($chat && showDateTime($chat->created_at, 'Y-m-d') != date('Y-m-d'))) {
            $chat = new Chat();
            $chat->visitor_id = $visitor->id;
            $chat->organization_id = $visitor->organization_id;
            $chat->activity_info = [
                'visited_page_url' => $request->visited_page_url,
                'visited_page_title' => $request->visited_page_title,
                'referer_page_url' => $request->referer_page_url,
            ];
            $chat->save();

            $visitor->session_started_at = now();
            $visitor->save();
            $newChat = true;
        }
        $conversation = new ChatConversation();
        $conversation->organization_id = $visitor->organization_id;
        $conversation->chat_id = $chat->id;
        $conversation->send_by = 'visitor_system';
        $conversation->activity_info = [
            'type' => 'page_visited',
            'visited_page_url' => $request->visited_page_url,
            'visited_page_title' => $request->visited_page_title,
            'referer_page_url' => $request->referer_page_url,
        ];
        $conversation->save();

        $conversation->load('chat', 'user:id,firstname,lastname,image', 'chat.visitor');

        $conversation->last_activity_at = now();

        sendMessage($visitor->uid, $visitor->id, $conversation, $visitor->organization_id);

        if ($newChat && $organization->welcome_message && $organization->welcome_message_status) {
            $welcomeMessage = new ChatConversation();
            $welcomeMessage->organization_id = $visitor->organization_id;
            $welcomeMessage->chat_id = $chat->id;
            $welcomeMessage->send_by = 'system';
            $welcomeMessage->seen = Status::NO;
            $welcomeMessage->show_to_visitor = Status::YES;
            $welcomeMessage->message = $organization->welcome_message;
            $welcomeMessage->save();
            sendMessage($visitor->uid, 0, $welcomeMessage, $visitor->organization_id, 'admin');
        }

        return responseSuccess('store_visited_url', 'data store', ['conversation' => $conversation, 'chat' => $chat]);
    }

    public function storeWidgetVisibility(Request $request)
    {
        $visitor = $request->visitor;

        $chat = Chat::with('conversations')->where('visitor_id', $visitor->id)->where('organization_id', $visitor->organization_id)->find($request->current_chat_id);

        $conversation = new ChatConversation();
        $conversation->organization_id = $visitor->organization_id;
        $conversation->chat_id = $chat->id;
        $conversation->send_by = 'visitor_system';
        $conversation->activity_info = [
            'type' => 'widget_visibility',
            'visibility' => $request->visibility,
        ];
        $conversation->save();

        $conversation->last_activity_at = now();

        $conversation->load('chat', 'user:id,firstname,lastname,image', 'chat.visitor');

        sendMessage($visitor->uid, $visitor->id, $conversation, $visitor->organization_id);

        return response()->json(['success' => true]);
    }

    public function home(Request $request)
    {
        $visitor = $request->visitor;
        $organization = $visitor->organization;

        $html = view('templates.' . activeTemplateName() . '.widget.home', compact('visitor', 'organization'))->render();
        return responseSuccess('home_page', 'Html retrived', ['html' => $html]);
    }

    public function createConversation(Request $request)
    {
        $visitor = $request->visitor;
        $chatId = $request->current_chat_id;
        $chat = $visitor->chats()->whereNotNull('name')->whereNotNUll('email')->first();

        $html = view('templates.' . activeTemplateName() . '.widget.chat.create', compact('visitor', 'chatId', 'chat'))->render();
        return responseSuccess('new_chat_create', 'Html retrived', ['html' => $html]);
    }

    public function storeConversation(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $visitor = $request->visitor;
        $chatId = $request->current_chat_id;
        $chat = Chat::where('visitor_id', $visitor->id)->where('organization_id', $visitor->organization_id)->find($chatId);
        if (!$chat) {
            $chat = new Chat();
            $chat->visitor_id = $visitor->id;
            $chat->organization_id = $visitor->organization_id;
            $chat->join_status = Status::INCOMING_CHAT;
        } else if ($chat->join_status == Status::NO) {
            $chat->join_status = Status::INCOMING_CHAT;
        }

        $chat->name = $request->name;
        $chat->email = $request->email;
        $chat->save();

        $chatId = $chat->id;

        $conversation = new ChatConversation();
        $conversation->organization_id = $visitor->organization_id;
        $conversation->chat_id = $chat->id;
        $conversation->send_by = 'visitor';
        $conversation->activity_info = [
            'type' => 'new_conversation',
            'name' => $request->name,
            'email' => $request->email,
        ];
        $conversation->show_to_visitor = Status::YES;
        $conversation->save();

        $conversation->load('chat', 'user:id,firstname,lastname,image', 'chat.visitor');

        sendMessage($visitor->uid, $visitor->id, $conversation, $visitor->organization_id);

        $conversations = ChatConversation::where('chat_id', $chatId)
            ->visitor()
            ->whereDatePlan($visitor->organization?->pricingPlan?->chat_history ?? "")
            ->orderBy('id', 'asc')
            ->get();

        $html = view('templates.' . activeTemplateName() . '.widget.chat.conversations', compact('visitor', 'chat', 'conversations'))->render();
        return responseSuccess('chat_conversations', 'Html retrived', ['html' => $html]);
    }

    public function conversations(Request $request)
    {
        $visitor = $request->visitor;
        $chat = Chat::where('visitor_id', $visitor->id)->find($request->chat_id);
        ChatConversation::where('chat_id', $chat->id)->where('organization_id', $visitor->organization_id)->visitor()->update(['seen' => Status::YES, 'updated_at' => now()]);

        $conversations = ChatConversation::with('user:id,firstname,lastname,image')
            ->where('organization_id', $visitor->organization_id)
            ->whereDatePlan($visitor->organization?->pricingPlan?->chat_history ?? "")
            ->where('chat_id', $chat->id)
            ->visitor()
            ->orderBy('id', 'asc')
            ->get();

        $html = view('templates.' . activeTemplateName() . '.widget.chat.conversations', compact('visitor', 'chat', 'conversations'))->render();

        return responseSuccess('chat_conversations', 'Html retrived', ['html' => $html]);
    }

    public function conversationStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:1000',
            'image' => ['nullable', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'], true)],
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $visitor = $request->visitor;

        $chat = Chat::where('visitor_id', $visitor->id)->where('organization_id', $visitor->organization_id)->find($request->chat_id);
        if (!$chat) {
            return responseError('validation_error', ['Chat not found']);
        }

        if ($chat->join_status == Status::NO) {
            $chat->join_status = Status::INCOMING_CHAT;
            $chat->save();
        }

        $purifier = new \HTMLPurifier();

        $image = null;
        if ($request->hasFile('image')) {
            try {
                $image = fileUploader($request->image, getFilePath('chats'));
            } catch (\Exception $exp) {
            }
        }

        $conversation = new ChatConversation();
        $conversation->organization_id = $visitor->organization_id;
        $conversation->chat_id = $chat->id;
        $conversation->user_id = 0;
        $conversation->message = htmlspecialchars_decode($purifier->purify($request->message));
        $conversation->seen = Status::YES;
        $conversation->show_to_visitor = Status::YES;
        $conversation->image = $image;
        $conversation->send_by = 'visitor';
        $conversation->save();

        $conversation->load('chat', 'user:id,firstname,lastname,image', 'chat.visitor');

        sendMessage($visitor->uid, $visitor->id, $conversation, $visitor->organization_id);

        return responseSuccess('message_sent', 'Message sent successfully', ['message' => $conversation]);
    }

    public function chats(Request $request)
    {
        $visitor = $request->visitor;

        $chats = Chat::with([
            'conversations' => function ($query) {
                $query->whereIn('send_by', ['admin', 'system', 'visitor'])->whereNotNull('message')->where('show_to_visitor', Status::YES)->orderBy('id', 'desc')->limit(1);
            }
        ])->withCount([
                    'unseenConversations' => function ($query) {
                        $query->visitor();
                    }
                ])
            ->whereHas('conversations', function ($query) {
                $query->visitor();
            })
            ->where('organization_id', $visitor->organization_id)
            ->whereDatePlan($visitor->organization?->pricingPlan?->chat_history ?? "")
            ->where('visitor_id', $visitor->id)
            ->orderBy('id', 'desc')
            ->get();

        $conversationExists = $request->visitor_conversation_exits;
        $currentChatId = $request->current_chat_id;

        $html = view('templates.' . activeTemplateName() . '.widget.chat.lists', compact('visitor', 'chats', 'conversationExists', 'currentChatId'))->render();

        return responseSuccess('chat_lists', 'Html retrived', ['html' => $html]);
    }

    public function messageTyping(Request $request)
    {
        $visitor = $request->visitor;

        $conversation = new stdClass;
        $conversation->id = 0;
        $conversation->send_by = "visitor_system";
        $conversation->chat_id = $request->current_chat_id;
        $conversation->user_id = 0;
        $conversation->message = $request->message;
        $conversation->activity_info = [
            "type" => "typeing_visibility",
            "visibility" => $request->type,
        ];
        $conversation->chat_id = $request->current_chat_id;

        sendMessage($visitor->uid, $visitor->id, $conversation, $visitor->organization_id);
    }
}
