export function listenToEvent(channelName, eventName, callback) {
    window.Echo 
        .channel(channelName)
        .listen(`.${eventName}`, callback);
}