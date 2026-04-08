Pusher.logToConsole = false;

const PUSHER_APP_KEY = window.atob(window.my_pusher.app_key);
const PUSHER_CLUSTER = window.atob(window.my_pusher.app_cluster);
const BASE_URL = my_pusher.base_url;
const PUSHER_CSRF_TOKEN = my_pusher.csrf_token;
const PUSHER_ORGANIZATION_ID = my_pusher.organization_id || "";
const PUSHER_USER_ID = my_pusher.user_id || "";
const PUSHER_VISITOR_UID = my_pusher.visitor_uid || "";

let auth = {
  "X-CSRF-TOKEN": PUSHER_CSRF_TOKEN,
};
if (PUSHER_VISITOR_UID.length > 0) {  
  auth = {
    "X-Visitor-UID": PUSHER_VISITOR_UID,
  };
}

var pusher = new Pusher(PUSHER_APP_KEY, {
  cluster: PUSHER_CLUSTER,
  auth: {
    headers: auth,
  },
  organizationId: PUSHER_ORGANIZATION_ID,
  userId: PUSHER_USER_ID,
  visitorId: PUSHER_VISITOR_UID
});

const pusherConnection = (channelName, eventName, callback) => {
  pusher.connection.bind("connected", () => {
    const SOCKET_ID = pusher.connection.socket_id;
    const CHANNEL_NAME = `private-${channelName}`;
    pusher.config.authEndpoint = `${BASE_URL}/pusher/auth/${SOCKET_ID}/${CHANNEL_NAME}`;
    let channel = pusher.subscribe(CHANNEL_NAME);
    
    channel.bind("pusher:subscription_succeeded", function () {
      channel.bind(eventName, function (data) {
        callback(data);
      });
    });
  });
};
